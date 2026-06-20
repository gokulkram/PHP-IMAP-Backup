<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());


// Optimization: Keep the initial IMAP connection open to reuse it for folder processing via imap_reopen.
$folders = imap_list($imap, $connectionString, "*");


$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// Optimization: Reuse the existing IMAP connection with imap_reopen to avoid the overhead of full re-authentication.
	if (!$imap || !imap_reopen($imap, $folder, OP_READONLY, 10)) {
		// Fallback to imap_open if reopen fails or connection is lost.
		$imap = imap_open($folder, $username, $password, OP_READONLY, 10);
	}

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Skip imap_fetch_overview and loop directly through message numbers.
	// Message numbers are sequential (1 to N), so fetching the overview is a redundant server round-trip.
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

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);

// Close the reused IMAP connection at the end of the script.
if ($imap) {
	imap_close($imap);
}