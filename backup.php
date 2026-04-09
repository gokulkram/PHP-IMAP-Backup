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


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Reuse existing IMAP connection for efficiency
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "Failed to open $folder\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Iterate through message numbers directly to avoid imap_fetch_overview overhead
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		// Optimization: Stream content directly to file to reduce peak memory usage
		fwrite($backupFile, '<![CDATA[');
		fwrite($backupFile, (string)imap_fetchheader($imap, $msgno));
		fwrite($backupFile, (string)imap_body($imap, $msgno));
		fwrite($backupFile, ']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');

}

imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);