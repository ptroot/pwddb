<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
    require_once "pwddb_lib.php";
} else {
    require_once "../pwddb_lib.php";
}

$conn = db_connect();

$id = $_POST['id'] ?? null;

$acct = get_account ($conn, $id);

echo "<h3>Deleting Account " . htmlspecialchars ($acct['name']) . "</h3>";

$logins = get_logins ($conn, $id);
foreach ($logins as $key => $login) {
	$passwds = get_passwords ($conn, $login['id']);
	foreach ($passwds as $key => $pwd) {
		$res = delete_password ($conn, $pwd['loginid'], $pwd['date']);
		if ($res === 0) {
			 echo "<br>Deleting passwd dated: " . htmlspecialchars ($pwd['date']);
		} else {
			echo "<br>Failed to delete password: " . htmlspecialchars ($res);
		}
	}

	echo "<br>Delete Login " . htmlspecialchars ($login['login']);
	$res = delete_login ($conn, $id);
	if ($res != 0) {
		echo "<br>Deletion failed: " . $res . "</br>";
	} else {
		echo "<br>Deletion succeeded</br>";
	}
}

$res = delete_account ($conn, $id);
if ($res === 0) {
	echo "<br>Deletion of " . htmlspecialchars ($acct['name']) . " succeeded";
} else {
	echo "<br>Deletion of " . htmlspecialchars ($acct['name']) . " failed: " . htmlspecialchars ($res);
}
	
db_disconnect ($conn);

?>
