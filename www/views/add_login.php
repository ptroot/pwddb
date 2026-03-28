<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
	require_once "pwddb_lib.php";
} else {
	require_once "../pwddb_lib.php";
}

$conn = db_connect();

var_dump ($_POST);
$id = $_POST['id'] ?? null;

$accounts = get_accounts($conn);

if (!$accounts) {
	echo "<h2>Account not found</h2>";
	exit;
}
?>

<h3>Add Login</h3>
<form method="post" action="api/process_login.php" class='ajax-form'>
<table style=\"width: 35%\" bgcolor=#E2E2E2>
<tr>
	<th>Account</th>
	<td>
		<select id='Account' name='Account' class='group-input' data-id='login1'>
			<option value="">Select Account</option>
			<?php while ($row = $accounts->fetch_assoc()): ?>
				<?php if ($row['id'] === $id): ?>
					<option value="<?= htmlspecialchars($row['id']) ?>" selected>
						<?= htmlspecialchars($row['name']) ?>
				<?php else: ?>
					<option value="<?= htmlspecialchars($row['id']) ?>">
						<?= htmlspecialchars($row['name']) ?>
				<?php endif ?>
				</option>
			<?php endwhile; ?>
		</select>
	</td>
</tr>

<tr><th>Login</th><td><input type='text' name='login' data-id='login1' class='login-input'></td></tr>
<tr><th>New Password</th><td><input type='password' name='pwd' data-id='login1' class='pwd-input'></td></tr>
<tr><th>Confirm Password</th><td><input type='password' name='confirm' data-id='login1' class='conf-input'></td></tr>
<tr><th>Hint</th><td><input type='text' name='hint' data-id='login1' class='hint-input'></td></tr>
<tr><td></td><td><input type='reset' value='Clear'><input type='submit' data-id='login1' class='proc-login'></td></tr>
</table>
</form>


<?php db_disconnect ($conn); ?>


