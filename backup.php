<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());


// Fetch folder list while the connection is open
$folders = imap_list($imap, $connectionString, "*");

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {

	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// OPTIMIZATION: Reuse the existing IMAP connection with imap_reopen() instead of imap_open().
	// This avoids the overhead of establishing a new connection/handshake for every folder.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "Failed to reopen $folder: " . imap_last_error() . "\n";
		continue;
	}

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// OPTIMIZATION: Instead of calling imap_fetch_overview() to get message numbers,
	// we use a direct loop from 1 to N. This avoids an extra server round-trip for the overview.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		// Fetch header and body sequentially using the same connection
		$message = (string)imap_fetchheader($imap, $msgno) . (string)imap_body($imap, $msgno);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');
}

// Close connection after all folders are processed
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);