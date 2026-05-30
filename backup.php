<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


// Establish the initial IMAP connection
$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());

// Fetch the list of folders
$folders = imap_list($imap, $connectionString, "*");

// We keep the $imap connection open to reuse it for each folder

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');

fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {

	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Optimization: Use imap_reopen to reuse the existing connection instead of imap_open/imap_close.
	// This avoids repeated expensive connection handshakes and authentication.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "reopen failed, attempting fresh connect: " . imap_last_error() . "\n";
		// If reopen fails, the stream is closed, so we must re-establish the connection.
		$imap = imap_open($folder, $username, $password, OP_READONLY, 10);
		if (!$imap) {
			echo "fresh connect failed, skipping folder.\n";
			continue;
		}
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Instead of calling imap_fetch_overview to get message numbers,
	// we iterate directly from 1 to Nmsgs, which is more efficient as message numbers are sequential.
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

// Close the connection once after all folders have been processed
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);