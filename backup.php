<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());



$folders = imap_list($imap, $connectionString, "*");

// Keep $imap connection open to reuse it with imap_reopen()

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Optimization: reuse existing IMAP connection with imap_reopen() to avoid repeated authentication overhead
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "failed to open folder\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Use a simple for loop instead of imap_fetch_overview() to reduce memory and network overhead
	for ($msg_no = 1; $msg_no <= $MC->Nmsgs; $msg_no++) {

		fwrite($backupFile, '<message number="'.$msg_no.'">');

		echo '.';

		$message = imap_fetchheader($imap, $msg_no) . imap_body($imap, $msg_no);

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