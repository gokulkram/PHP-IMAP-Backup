<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());



$folders = imap_list($imap, $connectionString, "*");

// Keep the connection open to reuse it with imap_reopen()


$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Optimization: Reuse the existing IMAP connection with imap_reopen() instead of creating a new one for each folder.
	// This reduces the overhead of establishing a new connection/session.
	if (!@imap_reopen($imap, $folder, OP_READONLY, 10)) {
		// Fallback to imap_open if reopen fails
		$imap = imap_open($folder, $username, $password, OP_READONLY, 10);
		if (!$imap) {
			echo "Failed to open folder $folder. Skipping...\n";
			continue;
		}
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Replace imap_fetch_overview with a simple loop as we only need the message numbers.
	// This saves one round-trip to the server per folder.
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

imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);