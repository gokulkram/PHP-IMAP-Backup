<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');

// Initialize IMAP connection
$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());

// Get list of folders
$folders = imap_list($imap, $connectionString, "*");

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');
fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {
	$folderPath = str_replace($connectionString, "", $folder);
	echo $folderPath. ": ";

	// Optimization: Reuse the existing IMAP connection with imap_reopen
	// This avoids the overhead of creating a new connection for each folder.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "failed to open folder " . imap_last_error() . "\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Instead of imap_fetch_overview, which fetches metadata for all messages at once,
	// we iterate through message numbers directly. This saves memory and a redundant IMAP call
	// since we only need the message numbers to fetch headers and bodies.
	for ($msgNo = 1; $msgNo <= $MC->Nmsgs; $msgNo++) {

		fwrite($backupFile, '<message number="'.$msgNo.'">');

		echo '.';

		// Optimization: Streaming data directly to the file instead of concatenating large strings.
		// This reduces memory usage, especially for large emails.
		fwrite($backupFile, '<![CDATA[');
		fwrite($backupFile, (string)imap_fetchheader($imap, $msgNo));
		fwrite($backupFile, (string)imap_body($imap, $msgNo));
		fwrite($backupFile, ']]>');

		fwrite($backupFile, '</message>');
	}

	echo "done\n";

	fwrite($backupFile, '</folder>');
}

// Close the shared connection after processing all folders
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);
