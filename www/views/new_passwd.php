<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
	require_once "pwddb_lib.php";
} else {
	require_once "../pwddb_lib.php";
}

$conn = db_connect();

$id = $_POST['id'] ?? null ;

$login = get_login($conn, $id);

if (!$login) {
	echo "<h2>Login not found</h2>";
	exit;
}

?>

<h3>Add Password</h3>
<form method="post" action="api/newPasswd.php" class="ajax-form">
	<table class="amc-table">
		<tr><th>Login</th>
		<?php
		echo "<td><input type='hidden' name='id' value=" . htmlspecialchars($login['id']) . 
			"></th>" .  htmlspecialchars ($login['login']) . "</td></tr>";
		?>

		<tr><th>New password</th><td><input type='password' name='pwd'></td></tr>
		<tr><th>Confirm password</th><td><input type='password' name='confirm'></td></tr>
		<tr><th>Hint</th><td><input type='text' name='hint'></td></tr>
		<tr><td></td><td><input type='reset' value='Clear'>
			<input type='submit'></td></tr>
	</table>
</form>

<?php
db_disconnect ($conn);
 ?>
