<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());



$folders = imap_list($imap, $connectionString, "*");

// We keep $imap open and reuse it with imap_reopen to avoid repeated authentication overhead.

$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	// Performance: Reuse the existing connection to switch folders instead of re-authenticating
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "Failed to open folder: " . imap_last_error() . "\n";
		continue;
	}

	fwrite($backupFile, '<folder path="'.$folder.'">');

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	if ($MC->Nmsgs > 0) {
		$result = imap_fetch_overview($imap, "1:{$MC->Nmsgs}", 0);

		foreach ($result as $overview) {

			fwrite($backupFile, '<message number="'.$overview->msgno.'">');

			echo '.';

			// Performance: Stream message parts directly to file to reduce memory overhead
			fwrite($backupFile, '<![CDATA[');
			fwrite($backupFile, (string)imap_fetchheader($imap, $overview->msgno));
			fwrite($backupFile, (string)imap_body($imap, $overview->msgno));
			fwrite($backupFile, ']]>');

			fwrite($backupFile, '</message>');

		}
	}

	echo "done\n";

	fwrite($backupFile, '</folder>');

}

imap_close($imap);

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);