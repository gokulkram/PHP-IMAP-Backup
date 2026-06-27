<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());


// Get the list of folders using the established connection
$folders = imap_list($imap, $connectionString, "*");

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'wb');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Optimization: Reuse the existing IMAP connection by reopening it with the new folder.
	// This avoids the overhead of establishing a new TCP/SSL connection for every folder.
	if (!$imap || !imap_reopen($imap, $folder, OP_READONLY, 10)) {
		// Fallback to imap_open if reopen fails or connection was lost
		$imap = imap_open($folder, $username, $password, OP_READONLY, 10);
	}

	if (!$imap) {
		echo "failed to open folder\n";
		continue;
	}

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// Optimization: Iterate through message numbers directly instead of calling imap_fetch_overview().
	// This eliminates one network round-trip per folder.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		// Fetch header and body sequentially.
		$message = (string)imap_fetchheader($imap, $msgno) . (string)imap_body($imap, $msgno);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');
}

// Close the connection once all folders are processed
if ($imap) {
	imap_close($imap);
}

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);