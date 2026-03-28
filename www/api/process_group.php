<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
	require_once "pwddb_lib.php";
} else {
	require_once "../pwddb_lib.php";
}

$conn = db_connect();

$name = $_POST['name'] ?? null;
$note = $_POST['note'] ?? null;
$groupId = $_POST['id'] ?? null;
$action = $_POST['action'] ?? null; 

if ($action === null) {
	echo "<h3>Addition of " . htmlspecialchars($name) . "</h3>";

	$res = add_group ($conn, $name, $note);
	if ($res !== 0) {
		echo "<br>Insert failed: " . $res . "</br>";
	} else {
		echo "<br>Insert of <strong>" . htmlspecialchars($name) . "</strong> succeeded</br>";
	}
}

if ($action === 'update') {
	if (!empty($name)) {
		echo "<h3>Update to " . htmlspecialchars($name) . "</h3>";

		$res = mod_group ($conn, $groupId, $name, $note);
		if ($res !== 0) {
			echo "<br>Update failed: " . $res . "</br>";
		} else {
			echo "<br>Update of <strong>" . htmlspecialchars($name) . "</strong> succeeded</br>";
		}
	} else { 
		echo "No group selected";
	}
}

if ($action === 'delete') {
	if (!empty($groupId)) {
		echo "<h3>Deletion of " . htmlspecialchars($name) . "</h3>";

		$accounts = get_group_accounts ($conn, $groupId); 
		$cacct = count($accounts);
		if ($cacct !== 0) {
			echo "<h4>The following accounts will be deleted with group:</h4>";
		}
		//var_dump($accounts);

		echo "<table class='amc-table'>";
		foreach ($accounts as $index => $row) {
			$acctId = (int)$row['id'];
			echo "<tr><th>Account</th><td>";
			echo "<a href='#' class='modify-account' data-id='" . htmlspecialchars ($acctId) . "'>" .
				htmlspecialchars ($row['name']) . "</a>";
			echo "</td></tr>";


			$logins = get_logins ($conn, $acctId);
			foreach ($logins as $index2 => $row2) {
				echo "<tr><th></th><td></td><td>" . htmlspecialchars ($row2['login']) . "</td></tr>";
			}
		}

		if ($cacct === 0) {
			echo "<tr><th>Delete Group</th><th></th><th><button class='confirm-group-delete' data-id='" . htmlspecialchars($groupId) . "'>Confirm</button></th></tr>";
		} else {
			echo "<tr><th>Delete All</th><th></th><th><button class='confirm-group-delete' data-id='" . htmlspecialchars($groupId) . "'>Confirm</button></th></tr>";
		}

		echo "</table>";
		if ($cacct !== 0) {
			//echo "Accounts can be moved to other groups using the modify button.";
			echo "Click on account to move to another group.";
		}
	} else { 
		echo "No group selected";
	}
}

db_disconnect ($conn);

?>

