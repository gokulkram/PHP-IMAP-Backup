<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');

// Performance: Use a single IMAP connection for all operations to reduce overhead.
$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());

$folders = imap_list($imap, $connectionString, "*");

// Performance: Keep the connection open for folder processing.

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');

fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {

	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Performance: Use imap_reopen to switch mailboxes on the existing connection, which is faster than imap_open.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		// Fallback to imap_open if reopen fails
		$imap = imap_open($folder, $username, $password, OP_READONLY, 10);
		if (!$imap) {
			echo "Failed to open folder $folder, skipping...\n";
			continue;
		}
	}

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// Performance: Use a simple for loop instead of imap_fetch_overview to avoid unnecessary metadata fetching.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		$message = (string)imap_fetchheader($imap, $msgno) . (string)imap_body($imap, $msgno);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');
}

// Performance: Close the shared IMAP connection once all folders are processed.
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);
