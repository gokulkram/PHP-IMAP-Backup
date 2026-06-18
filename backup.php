<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());



$folders = imap_list($imap, $connectionString, "*");

// Keep the IMAP connection open for reuse across folders


$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// Optimize by reusing the existing IMAP connection instead of opening a new one
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		// Fallback to imap_open if reopen fails
		$imap = imap_open($folder, $username, $password, OP_READONLY, 10)
			or die("can't connect to $folder: " . imap_last_error());
	}

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimize by skipping imap_fetch_overview and looping directly through message numbers
	// This reduces the number of round-trips to the IMAP server.
	for ($msgNo = 1; $msgNo <= $MC->Nmsgs; $msgNo++) {

		fwrite($backupFile, '<message number="'.$msgNo.'">');

		echo '.';

		// Explicitly cast to string for PHP 8+ type safety
		$message = (string)imap_fetchheader($imap, $msgNo) . (string)imap_body($imap, $msgNo);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');

}

// Properly close the reused IMAP connection
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);