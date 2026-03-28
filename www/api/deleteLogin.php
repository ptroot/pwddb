<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
    require_once "pwddb_lib.php";
} else {
    require_once "../pwddb_lib.php";
}

$conn = db_connect();

$id = $_POST['id'] ?? null;

$result = get_login ($conn, $id);
$login = $result['label'];

echo "<h3>Deleting Login " . htmlspecialchars ($login) . "</h3>";

$passwds = get_passwords ($conn, $login['id']);
foreach ($logins as $key => $login) {
	$res = delete_password ($conn, $pwd['loginid'], $pwd['date']);
	if ($res === 0) {
		 echo "<br>Deleting passwd " . htmlspecialchars ($pwd['loginid']) . ' ' . htmlspecialchars ($pwd['date']);
	} else {
		echo "<br>Failed to delete password - " . htmlspecialchars ($res);
	}
}

$res = delete_login ($conn, $id);
if ($res !== 0) {
		echo "<br>Deletion failed: " . $res . "</br>";
} else {
		echo "<br>Deletion succeeded</br>";
}

db_disconnect ($conn);

?>
