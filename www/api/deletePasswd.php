<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
    require_once "pwddb_lib.php";
} else {
    require_once "../pwddb_lib.php";
}

$conn = db_connect();

$id = $_POST['id'] ?? null;
$date = $_POST['date'] ?? null;

echo "<h3>Deleting password</h3>";

$res = delete_password ($conn, $id, $date);
if ($res != 0) {
		echo "<br>Deletion failed: " . $res . "</br>";
} else {
		echo "<br>Deletion succeeded</br>";
}

db_disconnect ($conn);

?>
