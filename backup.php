<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');

// Performance Optimization: Use a single connection and reopen it for different folders
// to avoid the overhead of multiple full connection handshakes.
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

	// Performance Optimization: Use imap_reopen instead of imap_open to reuse the existing connection.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "failed to open folder: " . imap_last_error() . "\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Performance Optimization: Removed imap_fetch_overview call.
	// We only need the message numbers, which are sequential from 1 to $MC->Nmsgs.
	// This reduces memory usage and unnecessary network round-trips.

	for ($i = 1; $i <= $MC->Nmsgs; $i++) {
		fwrite($backupFile, '<message number="'.$i.'">');
		echo '.';

		// Performance Optimization: Stream data directly to the file handle
		// to minimize peak memory usage, especially for large attachments.
		fwrite($backupFile, '<![CDATA[');
		fwrite($backupFile, (string)imap_fetchheader($imap, $i));
		fwrite($backupFile, (string)imap_body($imap, $i));
		fwrite($backupFile, ']]>');

		fwrite($backupFile, '</message>');
	}

	echo "done\n";
	fwrite($backupFile, '</folder>');
}

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);

imap_close($imap);
