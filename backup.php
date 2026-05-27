<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');

// Performance Optimization: Keeping the initial IMAP connection open to reuse it with imap_reopen
// This avoids the overhead of establishing a new connection for each folder.
$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());

$folders = imap_list($imap, $connectionString, "*");

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');

fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {

	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Performance Optimization: Using imap_reopen instead of imap_open to switch mailboxes
	// This is significantly faster as it reuses the existing authenticated connection.
	if (imap_reopen($imap, $folder, OP_READONLY, 10)) {

		fwrite($backupFile, '<folder path="'.$folder.'">');

		$MC = imap_check($imap);

		echo "$MC->Nmsgs mails to backup: ";

		// Performance Optimization: Replacing imap_fetch_overview with a simple for loop
		// This reduces memory usage and processing time by avoiding the overhead of fetching all headers at once.
		for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

			fwrite($backupFile, '<message number="'.$msgno.'">');

			echo '.';

			// Fetching header and body in one go for each message
			$message = (string)imap_fetchheader($imap, $msgno) . (string)imap_body($imap, $msgno);

			fwrite($backupFile, '<![CDATA['.$message.']]>');

			fwrite($backupFile, '</message>');
		}

		echo "done\n";

		fwrite($backupFile, '</folder>');
	} else {
		echo "failed to open folder\n";
	}
}

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);

// Closing the reused connection at the very end
imap_close($imap);
