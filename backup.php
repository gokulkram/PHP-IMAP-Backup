<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());



$folders = imap_list($imap, $connectionString, "*");

if (!is_dir('./backups/')) {
	mkdir('./backups/');
}

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Reuse the initial IMAP connection handle across all folders instead of calling imap_open() and imap_close() repeatedly.
	if (imap_reopen($imap, $folder, OP_READONLY, 10)) {
		fwrite($backupFile, '<folder path="'.$folder.'">');

		$MC = imap_check($imap);

		echo "$MC->Nmsgs mails to backup: ";

		// Using a simple for loop instead of imap_fetch_overview() to reduce memory and CPU overhead, as we only need the message numbers.
		for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

			fwrite($backupFile, '<message number="'.$msgno.'">');

			echo '.';

			fwrite($backupFile, '<![CDATA[');

			// Stream header and body separately to save memory by avoiding large string concatenations.
			fwrite($backupFile, (string)imap_fetchheader($imap, $msgno));
			fwrite($backupFile, (string)imap_body($imap, $msgno));

			fwrite($backupFile, ']]>');

			fwrite($backupFile, '</message>');

		}

		echo "done\n";

		fwrite($backupFile, '</folder>');
	} else {
		echo "failed to open folder\n";
	}

}

imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);