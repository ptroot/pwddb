<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
    require_once "pwddb_lib.php";
} else {
    require_once "../pwddb_lib.php";
}

$conn = db_connect();

$acct = $_POST['Account'] ?? null;
$login = $_POST['login'] ?? null;
$pwd = $_POST['pwd'] ?? null;
$confirm = $_POST['confirm'] ?? null;
$hint = $_POST['hint'] ?? null;

echo "<h3>Adding Login - " . htmlspecialchars ($login) . "</h3>";

if (empty ($acct)) {
		echo "<br>Error: Account must be provided";
		return;
}

if (empty ($login)) {
		echo "<br>Error: Login must be provided";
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

$res = add_login ($conn, $login, $acct, $pwd, $hint);
if ($res != 0) {
		echo "<br>Password addition failed: " . $res . "</br>";
} else {
		echo "<br>Password added succeeded</br>";
}

db_disconnect ($conn);

?>

