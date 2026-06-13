<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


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

	// Optimization: Reuse the existing IMAP connection instead of opening a new one for each folder.
	// This reduces the overhead of establishing a new connection and authenticating for every mailbox.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "failed to reopen $folder\n";
		fwrite($backupFile, '</folder>');
		continue;
	}

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Replace imap_fetch_overview() with a direct message sequence number loop.
	// This avoids an unnecessary round-trip to the server to fetch metadata that we already know or don't need.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		$message = (string)imap_fetchheader($imap, $msgno) . (string)imap_body($imap, $msgno);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');

}

// Close the reused connection after all folders are processed
imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);