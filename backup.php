<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());



$folders = imap_list($imap, $connectionString, "*");

// BOLT: Keep the connection open to reuse it with imap_reopen()


$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// BOLT: Reuse existing IMAP connection with imap_reopen to avoid handshake overhead
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		$imap = imap_open($folder, $username, $password, OP_READONLY, 10);
	}

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// BOLT: Bypassing imap_fetch_overview() as it adds a redundant round-trip.
	// We can iterate directly using message sequence numbers.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		// BOLT: Cast to string to ensure PHP 8+ compatibility as these can return false
		$message = (string)imap_fetchheader($imap, $msgno) . (string)imap_body($imap, $msgno);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');

}

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);

// BOLT: Close the reused connection at the end
imap_close($imap);