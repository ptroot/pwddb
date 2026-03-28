<?php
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

<h3>Add Group</h3>
<form method="post" action="api/process_group.php" class="ajax-form">
	<table class="amc-table">
		<tr><th>Group  Name</th><td><input type='text' name='name'></td></tr>
		<tr><th>Description</th><td><input type='text' name='note'></td></tr>
		<tr><td></td><td><input type='reset' value='Clear'><input type='submit'></td></tr>
	</table>
</form>

<h4>Modify/Delete Groups</h4>
<table class='amc-table'>
	<tr>
		<th>Box Name</th>
		<th>Actions</th>
	</tr>

<?php foreach ($groups as $groupId => $group): ?>
	<tr><td>
		<input type='txt' name='name' value='<?= htmlspecialchars($group['name']) ?>' 
			data-id='<?= htmlspecialchars($group['id']) ?>' class='group-name-input'>
		<input type='txt' name='note' value='<?= htmlspecialchars($group['note']) ?>' 
			data-id='<?= htmlspecialchars($group['id']) ?>' class='group-note-input'>
	   </td>
	  <td>
	    <button class='update-group' data-id='<?= htmlspecialchars($group['id']) ?>'>Update</button>
	    <button class='delete-group' data-id='<?= htmlspecialchars($group['id']) ?>'>Delete</button>
          </td>
	</tr>
<?php endforeach; ?>

<?php
db_disconnect ($conn);
 ?>
