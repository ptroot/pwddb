<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
	require_once "pwddb_lib.php";
} else {
	require_once "../pwddb_lib.php";
}

$conn = db_connect();

$groups = get_groups($conn);

if (!$groups) {
	echo "<h2>Groups not found</h2>";
	exit;
}
?>

<h3>Add Account</h3>
<form method="post" action="api/process_account.php" class=ajax-form>
<table style=\"width: 35%\" bgcolor=#E2E2E2>
<tr>
	<th>Group</th>
	<td>
		<select id='Group' name='Group' data-id='acct1' class='group-input'>
			<option value="" selected>Select Group</option>
			<?php while ($row = $groups->fetch_assoc()): ?>
				<option value="<?= htmlspecialchars($row['id']) ?>">
					<?= htmlspecialchars($row['name']) ?>
				</option>
			<?php endwhile; ?>
		</select>
	</td>
</tr>

<tr><th>Account Name</th><td><input type='text' name='aAcct' data-id='acct1' class='aacct-input'></td></tr>
<tr><th>URL</th><td><input type='text' name='Url' data-id='acct1' class='aurl-input'></td></tr>
<tr><th>Description</th><td><input type='text' name='note' data-id='acct1' class='anote-input'></td></tr>
<tr><th>Account Number</th><td><input type='text' name='acctnum' data-id='acct1' class='acctno-input'></td></tr>
<tr><th>Routing Number</th><td><input type='text' name='routingnum' data-id='acct1' class='arteno-input'></td></tr>
<tr><td></td><td><input type='reset' value='Clear'><input type='submit' class='add-account' data-id='acct1' class=''></td></tr>
</table>
</form>

<?php db_disconnect ($conn); ?>

