<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());


// ⚡ OPTIMIZATION: List folders once and keep the connection open for reuse
$folders = imap_list($imap, $connectionString, "*");

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');
fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {
	$folderPath = str_replace($connectionString, "", $folder);
	echo $folderPath. ": ";

	// ⚡ OPTIMIZATION: Reuse IMAP connection with imap_reopen to avoid overhead of new handshakes
	if (!$imap || !imap_reopen($imap, $folder, OP_READONLY, 10)) {
		$imap = imap_open($folder, $username, $password, OP_READONLY, 10);
	}

	if (!$imap) {
		echo "failed (could not open folder)\n";
		continue;
	}

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// ⚡ OPTIMIZATION: Iterate through message numbers directly instead of fetching an overview first
	for ($msgNo = 1; $msgNo <= $MC->Nmsgs; $msgNo++) {

		fwrite($backupFile, '<message number="'.$msgNo.'">');

		echo '.';

		// ⚡ OPTIMIZATION: Fetch header and body sequentially using the same connection
		$message = (string)imap_fetchheader($imap, $msgNo) . (string)imap_body($imap, $msgNo);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');
}

if ($imap) {
	imap_close($imap);
}

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);