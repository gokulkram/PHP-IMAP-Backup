<?php

if (!file_exists('config.php')) {
	die('Please add a config.php - perhaps rename the sample-config.php');
}

require_once('config.php');


$imap = imap_open($connectionString, $username, $password, OP_READONLY, 10)
or die("can't connect: " . imap_last_error());



$folders = imap_list($imap, $connectionString, "*");

// Optimization: Keep the initial connection open to reuse it for folders.
// This avoids the overhead of establishing a new connection for each mailbox.
// imap_close($imap);


$backupFile = fopen('./backups/'. date('Y-m-d_H-i-s'). '.xml', 'w+');

fwrite($backupFile, '<backup>');


fwrite($backupFile, '<folders>');

echo "Backing up:\n";

foreach ($folders as $folder) {


	$folderPath = str_replace($connectionString, "", $folder);

	echo $folderPath. ": ";

	fwrite($backupFile, '<folder path="'.$folder.'">');

	// Optimization: Use imap_reopen instead of imap_open to switch mailboxes.
	// This is significantly faster than closing and opening a new connection.
	if (!imap_reopen($imap, $folder, OP_READONLY, 10)) {
		echo "failed to open folder $folder\n";
		continue;
	}

	$MC = imap_check($imap);

	echo "$MC->Nmsgs mails to backup: ";

	// Optimization: Avoid imap_fetch_overview call which fetches unnecessary metadata.
	// Since we only need the message number, a simple for loop is more efficient.
	for ($msgno = 1; $msgno <= $MC->Nmsgs; $msgno++) {

		fwrite($backupFile, '<message number="'.$msgno.'">');

		echo '.';

		$message = (string)imap_fetchheader($imap, $msgno) . (string)imap_body($imap, $msgno);

		fwrite($backupFile, '<![CDATA['.$message.']]>');

		fwrite($backupFile, '</message>');

	}

	echo "done\n";

	fwrite($backupFile, '</folder>');

	// imap_close($mailbox); // No longer needed as we reuse $imap

}

fwrite($backupFile, '</folders>');
fwrite($backupFile, '</backup>');
fclose($backupFile);

// Close the shared IMAP connection at the end
imap_close($imap);
