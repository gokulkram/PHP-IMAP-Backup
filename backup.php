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

	// PERFORMANCE: Reusing the same IMAP connection with imap_reopen is significantly
	// faster than opening a new connection for each folder.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "failed to open folder " . imap_last_error() . "\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// PERFORMANCE: Instead of calling imap_fetch_overview (which is an extra round-trip),
	// we can iterate directly through the message sequence numbers.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		// PERFORMANCE: Each imap_fetchheader and imap_body call are separate round-trips.
		// For maximum performance one could use imap_fetchstructure and imap_fetchbody,
		// but here we maintain the existing logic while reducing connection overhead.
		$message = imap_fetchheader($imap, $msgno) . imap_body($imap, $msgno);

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