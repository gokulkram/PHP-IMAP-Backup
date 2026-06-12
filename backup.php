<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());



$folders = imap_list($imap, $connectionString, "*");

// Keep $imap open to reuse connection with imap_reopen


$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// Optimization: Reuse the existing IMAP connection to avoid handshake overhead
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		$imap = imap_open($folder, $username, $password, OP_READONLY, 10);
	}
	$mailbox = $imap;

	$MC = imap_check($mailbox);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Skip imap_fetch_overview and use message numbers directly to reduce server round-trips
	for ($i = 1; $i <= $MC->Nmsgs; $i++) {

		fwrite($backupFile, '<message number="'.$i.'">');

		echo '.';

		$message = (string)imap_fetchheader($mailbox, $i) . (string)imap_body($mailbox, $i);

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