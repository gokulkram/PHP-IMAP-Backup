<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');

$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());

$folders = imap_list($imap, $connectionString, "*");

$backupFile = fopen('./backups/'.  date('Y-m-d_H-i-s') . '.xml', 'w+');

fwrite($backupFile, '<backup>');
fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {
	$folderPath = str_replace($connectionString, "", $folder);
	echo $folderPath. ": ";

	// Optimized: Reuse connection with imap_reopen instead of imap_open for each folder
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "Failed to open folder: $folder. Skipping.\n";
		continue;
	}

	$MC = imap_check($imap);
	echo "$MC->Nmsgs mails to backup: ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// Optimized: Use message numbers directly instead of fetching an overview
	for ($msgNo = 1; $msgNo <= $MC->Nmsgs; $msgNo++) {
		fwrite($backupFile, '<message number="'.$msgNo.'">');
		echo '.';

		// Optimized: Stream header and body directly to file to save memory
		fwrite($backupFile, '<![CDATA[');
		fwrite($backupFile, (string)imap_fetchheader($imap, $msgNo));
		fwrite($backupFile, (string)imap_body($imap, $msgNo));
		fwrite($backupFile, ']]>');

		fwrite($backupFile, '</message>');
	}

	echo "done\n";
	fwrite($backupFile, '</folder>');
}

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);

imap_close($imap);
