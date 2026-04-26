<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());



$folders = imap_list($imap, $connectionString, "*");

// Keep $imap open to reuse connection for folder backup


$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Reuse the initial IMAP connection handle with imap_reopen() instead of repeatedly calling imap_open() and imap_close().
	// This reduces authentication overhead for each folder.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "Failed to reopen $folder: " . imap_last_error() . "\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	$result = imap_fetch_overview($imap,"1:{$MC->Nmsgs}",0);

	foreach ($result as $overview) {

		fwrite($backupFile, '<message number="'.$overview->msgno.'">');

		echo '.';

		// Explicitly cast to (string) for PHP 8+ type safety and consistency
		$message = (string)imap_fetchheader($imap, $overview->msgno) . (string)imap_body($imap, $overview->msgno);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');

}

// Close connection after all folders are processed
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);
