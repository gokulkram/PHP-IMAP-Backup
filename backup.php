<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());

// List all folders using the initial connection
$folders = imap_list($imap, $connectionString, "*");

// Open backup file in binary mode for cross-platform consistency
$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'wb');

fwrite($backupFile, '<backup>');
fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {
	$folderPath = str_replace($connectionString, "", $folder);
	echo $folderPath. ": ";

	/**
	 * OPTIMIZATION: Reuse the existing IMAP connection with imap_reopen()
	 * instead of closing and opening a new connection for each folder.
	 * This significantly reduces network overhead and handshake time.
	 */
	if (!$imap || !imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "failed to open folder: " . imap_last_error() . "\n";
		continue;
	}

	$MC = imap_check($imap);
	echo "$MC->Nmsgs mails to backup: ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	/**
	 * OPTIMIZATION: Iterate directly through message numbers.
	 * This avoids the extra server round-trip required by imap_fetch_overview().
	 */
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {
		fwrite($backupFile, '<message number="'.$msgno.'">');
		echo '.';

		// Explicitly cast to string for PHP 8+ type safety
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

// Close the connection at the very end
imap_close($imap);