<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());

// Get the list of all folders
$folders = imap_list($imap, $connectionString, "*");

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');
fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {
	$folderPath = str_replace($connectionString, "", $folder);
	echo $folderPath. ": ";

	// ⚡ OPTIMIZATION: Reuse the existing IMAP connection with imap_reopen()
	// This avoids the overhead of re-authenticating for every single folder.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "failed: " . imap_last_error() . "\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// ⚡ OPTIMIZATION: Use a simple loop for message numbers instead of imap_fetch_overview()
	// This saves one IMAP call per folder when only message numbers are needed.
	for ($i = 1; $i <= $MC->Nmsgs; $i++) {
		fwrite($backupFile, '<message number="'.$i.'">');

		echo '.';

		// ⚡ OPTIMIZATION: Stream message parts directly to the file
		// This reduces memory usage by avoiding concatenation of large message strings.
		fwrite($backupFile, '<![CDATA[');
		fwrite($backupFile, (string)imap_fetchheader($imap, $i));
		fwrite($backupFile, (string)imap_body($imap, $i));
		fwrite($backupFile, ']]>');

		fwrite($backupFile, '</message>');
	}

	echo "done\n";

	fwrite($backupFile, '</folder>');
}

// Close the connection after all folders have been processed
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);
