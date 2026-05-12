<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');

// Open initial connection
$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());

$folders = imap_list($imap, $connectionString, "*");

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');
fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {
	$folderPath = str_replace($connectionString, "", $folder);
	echo $folderPath. ": ";

	// ⚡ Optimization: Reuse the existing IMAP connection with imap_reopen()
	// instead of opening/closing a new connection for every folder.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "Failed to open folder: " . imap_last_error() . "\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// ⚡ Optimization: Use a simple for loop to iterate through message numbers.
	// This avoids the overhead of imap_fetch_overview() which fetches unnecessary metadata.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {
		fwrite($backupFile, '<message number="'.$msgno.'">');
		echo '.';

		// ⚡ Optimization: Stream header and body directly to the file.
		// This reduces peak memory usage by avoiding large string concatenations.
		fwrite($backupFile, '<![CDATA[');
		fwrite($backupFile, (string)imap_fetchheader($imap, $msgno));
		fwrite($backupFile, (string)imap_body($imap, $msgno));
		fwrite($backupFile, ']]>');

		fwrite($backupFile, '</message>');
	}

	echo "done\n";
	fwrite($backupFile, '</folder>');
}

// Close the connection once all folders are processed
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);
