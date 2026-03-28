<?php
if (file_exists("pwddb_lib.php")) {
	require_once "pwddb_lib.php";
} else {
	require_once "../pwddb_lib.php";
}

$conn = db_connect();

$tree = group_tree($conn);
?>
<?php foreach ($tree as $groupId => $group): ?>
	<li class="collapsed">
		<span class="group">
			<?= htmlspecialchars($group['name']) ?>
			<span class="note">(<?= htmlspecialchars($group['note']) ?>)</span>
		</span>
		<ul>
			<?php foreach ($group['children'] as $acct): ?>
				<li>
					<a href="#" class="tree-acct-link" data-id="<?= $acct['id'] ?>">
						<?= htmlspecialchars($acct['name']) ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</li>
<?php endforeach; ?>

