<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
	require_once "pwddb_lib.php";
} else {
	require_once "../pwddb_lib.php";
}

//var_dump ($_POST);

$conn = db_connect();

if (!empty($_POST['id'])) {
	$id = $_POST['id'];
	$aGroup = get_group ($conn, $id);
	
	echo "<h3>Deleting Group " . htmlspecialchars ($aGroup['name']) . "</h3>";
	$res = 0;
	$accts = get_group_accounts ($conn, $id);
	foreach ($accts as $key => $acct) {
		$logins = get_logins ($conn, $acct['id']);
		foreach ($logins as $key => $login) {
			$passwds = get_passwords ($conn, $login['id']);
			foreach ($passwds as $key => $pwd) {
				$res = delete_password ($conn, $pwd['loginid'], $pwd['date']);
				if ($res === 0) {
					echo "<br>Deleting passwd " . htmlspecialchars ($pwd['loginid']) . ' ' . htmlspecialchars ($pwd['date']);
				} else {
					echo "<br>Failed to delete password - " . htmlspecialchars ($res);
				}
			}

			echo "<br>Delete Login " . htmlspecialchars ($login['login']);
			$res = delete_login ($conn, $login['id']);
			if ($res != 0) {
				echo "<br>Deletion failed: " . $res . "</br>";
			} else {
				echo "<br>Deletion succeeded</br>";
			}
		}

		$res = delete_account ($conn, $acct['id']);
		if ($res === 0) {
			echo "<br>Deletion of " . htmlspecialchars ($acct['name']) . " succeeded";
		} else {
			echo "<br>Deletion of " . htmlspecialchars ($acct['name']) . " failed: " . htmlspecialchars ($res);
		}
		
	}
			
	//echo "Delete group ID: " . htmlspecialchars($id) . "<br>";
	$res = delete_group ($conn, $id);
	if ($res === 0) {
		echo "<br>Deletion of " . htmlspecialchars ($aGroup['name']) . " succeeded";
	} else {
		echo "<br>Deletion of " . htmlspecialchars ($aGroup['name']) . " failed: " . htmlspecialchars ($res);
	}
} else { 
	echo "<h2>No group selected";
}

$conn->close();

?>

