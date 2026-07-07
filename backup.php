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

	// Performance: Reuse the existing IMAP connection instead of opening/closing for each folder.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "Failed to reopen $folder: " . imap_last_error() . "\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Performance: Direct loop through message numbers avoids the overhead of imap_fetch_overview()
	// when we only need the sequence number.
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

imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);