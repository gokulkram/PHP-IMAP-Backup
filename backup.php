<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');

// Performance Optimization: Keep the initial IMAP connection open to reuse it for all folders.
// Reusing connections with imap_reopen() is significantly faster than imap_open() + imap_close() per folder.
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

	// Performance Optimization: Use imap_reopen() to switch mailbox context on the existing connection.
	if (!$imap || !imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "Failed to open folder: $folderPath\n";
		continue;
	}

	$MC = imap_check($imap);
	echo "$MC->Nmsgs mails to backup: ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// Performance Optimization: Use a simple for-loop with message sequence numbers (1 to Nmsgs).
	// This avoids the overhead of imap_fetch_overview() which requires an extra network round-trip.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {
		fwrite($backupFile, '<message number="'.$msgno.'">');
		echo '.';

		// Fetch header and body sequentially.
		// Note: return values are cast to string for PHP 8+ type safety.
		$message = (string)imap_fetchheader($imap, $msgno) . (string)imap_body($imap, $msgno);

		fwrite($backupFile, '<![CDATA['.$message.']]>');
		fwrite($backupFile, '</message>');
	}

	echo "done\n";
	fwrite($backupFile, '</folder>');
}

// Close the reused IMAP connection once at the end.
if ($imap) {
	imap_close($imap);
}

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);
