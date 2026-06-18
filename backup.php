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

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// Optimization: Use imap_reopen to switch mailboxes on the same connection,
	// which is significantly faster than opening a new connection.
	if (!@imap_reopen($imap, $folder, OP_READONLY, 10)) {
		$imap = imap_open($folder, $username, $password, OP_READONLY, 10)
			or die("can't re-connect: " . imap_last_error());
	}
	$mailbox = $imap;

	$MC = imap_check($mailbox);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Skip imap_fetch_overview() and iterate directly by message number.
	// This avoids an extra round-trip to the server to fetch overview data we already know.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		$message = (string)imap_fetchheader($mailbox, $msgno) . (string)imap_body($mailbox, $msgno);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');

}

// Close the IMAP connection after all folders are processed
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);