<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');

// Performance Optimization: Establish initial connection once and reuse it.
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

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// Performance Optimization: Reuse the existing IMAP connection with imap_reopen.
	// This avoids the overhead of a full TCP/TLS handshake for every folder.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "failed to open folder: " . imap_last_error() . "\n";
		continue;
	}

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Performance Optimization: Avoid imap_fetch_overview if we only need message numbers.
	// Iterating directly from 1 to Nmsgs is faster and more memory efficient.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		// Performance Optimization: Stream headers and body directly to the output file.
		// Concatenating large strings in memory increases peak memory usage.
		fwrite($backupFile, '<![CDATA[');
		fwrite($backupFile, (string)imap_fetchheader($imap, $msgno));
		fwrite($backupFile, (string)imap_body($imap, $msgno));
		fwrite($backupFile, ']]>');

		fwrite($backupFile, '</message>');
	}

	echo "done\n";

	fwrite($backupFile, '</folder>');
}

// Close the connection once after all folder processing is complete.
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);
