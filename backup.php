<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');

$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());

$folders = imap_list($imap, $connectionString, "*");

// Optimization: Keep the connection open for reuse
// imap_close($imap); // Removed

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'wb');

fwrite($backupFile, '<backup>');
fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {
	$folderPath = str_replace($connectionString, "", $folder);
	echo $folderPath. ": ";

	// Optimization: Reuse connection with imap_reopen instead of imap_open/imap_close
	if (!$imap || !imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "failed to open folder\n";
		continue;
	}

	$MC = imap_check($imap);
	echo "$MC->Nmsgs mails to backup: ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// Optimization: Replace imap_fetch_overview with a direct loop as message numbers are sequential
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {
		fwrite($backupFile, '<message number="'.$msgno.'">');
		echo '.';

		fwrite($backupFile, '<![CDATA[');
		// Optimization: Stream header and body directly to file to reduce memory overhead and avoid string concatenation
		fwrite($backupFile, (string)imap_fetchheader($imap, $msgno));
		fwrite($backupFile, (string)imap_body($imap, $msgno));
		fwrite($backupFile, ']]>');

		fwrite($backupFile, '</message>');
	}

	echo "done\n";
	fwrite($backupFile, '</folder>');
}

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);

// Optimization: Close connection at the very end
imap_close($imap);
