<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');

$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());

$folders = imap_list($imap, $connectionString, "*");

if (!is_dir('./backups')) {
	mkdir('./backups', 0755, true);
}

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');
fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {
	// Performance: Reuse the existing IMAP connection instead of opening a new one for each folder
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "Could not open folder: " . $folder . "\n";
		continue;
	}

	$folderPath = str_replace($connectionString, "", $folder);
	echo $folderPath. ": ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);
	echo "$MC->Nmsgs mails to backup: ";

	// Performance: Use a simple loop for message numbers instead of imap_fetch_overview()
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {
		fwrite($backupFile, '<message number="'.$msgno.'">');
		echo '.';

		fwrite($backupFile, '<![CDATA[');
		// Performance: Stream header and body separately to avoid large string concatenation in memory
		fwrite($backupFile, (string)imap_fetchheader($imap, $msgno));
		fwrite($backupFile, (string)imap_body($imap, $msgno));
		fwrite($backupFile, ']]>');

		fwrite($backupFile, '</message>');
	}

	echo "done\n";
	fwrite($backupFile, '</folder>');
}

// Close the IMAP connection once at the end
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);
