<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());



$folders = imap_list($imap, $connectionString, "*");

// Optimization: Keep the initial connection open to reuse it across all folders

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Optimization: Use imap_reopen to switch folders without closing and re-opening the connection
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "Failed to open folder $folder: " . imap_last_error() . "\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Iterate directly from 1 to the number of messages.
	// This avoids a redundant imap_fetch_overview() call.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		// Type cast to (string) for PHP 8+ compatibility as imap_fetchheader/imap_body can return false
		$message = (string)imap_fetchheader($imap, $msgno) . (string)imap_body($imap, $msgno);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');

}

// Close the connection once all folders are processed
imap_close($imap);

fwrite($backupFile, '</backup>');
fclose($backupFile);
