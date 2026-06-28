<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());

$folders = imap_list($imap, $connectionString, "*");

// Performance optimization: Reuse the IMAP connection instead of reopening for each folder.
// Opening in binary mode for consistent line endings and PHP 8 compatibility.
$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'wb');

fwrite($backupFile, '<backup>');
fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {
	$folderPath = str_replace($connectionString, "", $folder);
	echo $folderPath. ": ";

	// Reuse the connection with imap_reopen for better performance.
	if (!$imap || !imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "failed to open folder\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);
	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Fetch messages directly by sequence number to avoid redundant overhead from imap_fetch_overview.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {
		fwrite($backupFile, '<message number="'.$msgno.'">');
		echo '.';

		// Explicit cast to string for PHP 8+ type safety and to handle potential false returns.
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

// Close the connection once at the end.
imap_close($imap);