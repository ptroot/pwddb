<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
    require_once "pwddb_lib.php";
} else {
    require_once "../pwddb_lib.php";
}

$conn = db_connect();


$id = $_POST['id'] ?? null;
$pwd = $_POST['pwd'] ?? null;
$confirm = $_POST['confirm'] ?? null;
$hint = $_POST['hint'] ?? null;

//echo "<br>id =" . htmlspecialchars ($id);
//echo "<br>pwd =" . htmlspecialchars ($pwd);
//echo "<br>confirm =" . htmlspecialchars ($confirm);
//echo "<br>hint =" . htmlspecialchars ($hint);

echo "<h3>Adding password</h3>";

if (empty ($id)) {
		echo "<br>Error: Login not provided";
		return;
}
if (empty ($pwd) || empty ($confirm)) {
		echo "<br>Error: One or password fields are null";
		return;
}

if ($pwd !== $confirm) {
		echo "<br>Error: Passwords do not match";
		return;
}

if (empty ($hint)) $hint = 'none';

$res = add_password ($conn, $id, $pwd, $hint);
if ($res != 0) {
		echo "<br>Password addition failed: " . $res . "</br>";
} else {
		echo "<br>Password added</br>";
}

db_disconnect ($conn);

?>
