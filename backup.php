<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());



$folders = imap_list($imap, $connectionString, "*");

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'wb');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {

	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Re-use the existing IMAP connection to reduce overhead
	// If the connection was closed or failed, fallback to imap_open
	if (!$imap || !imap_reopen($imap, $folder, OP_READONLY, 10)) {
		$imap = imap_open($folder, $username, $password, OP_READONLY, 10);
		if (!$imap) {
			echo "failed to open mailbox\n";
			continue;
		}
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Loop through messages directly by sequence number to avoid redundant imap_fetch_overview call
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		// Fetch header and body sequentially using the same connection
		$message = (string)imap_fetchheader($imap, $msgno) . (string)imap_body($imap, $msgno);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');
}

imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);