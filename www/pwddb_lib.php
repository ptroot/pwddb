<?php
// ===============================
// Database Configuration
// ===============================

function decrypt($data, $key) {
	$cipher = "AES-256-CBC";
	$data = base64_decode($data);
	$ivLength = openssl_cipher_iv_length($cipher);
	$iv = substr($data, 0, $ivLength);
	$encrypted = substr($data, $ivLength);
	return openssl_decrypt($encrypted, $cipher, $key, 0, $iv);
}


// open and close the connection to the databaase
function db_connect() {
	include "vars.php";
	// This needs work
	$password = decrypt ($enc,'<set salt>');

	$conn = new mysqli($host, $username, $password, $database);

	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
	}

	return $conn;
}

function db_disconnect($conn) {
	$conn->close();
}

// ===============================
// Search aAcct table by name
// ===============================
function search_aAcct_by_name($searchString, $conn) {

	$stmt = $conn->prepare("SELECT * FROM aAcct WHERE name LIKE ?");
	$searchParam = "%" . $searchString . "%";
	$stmt->bind_param("s", $searchParam);

	$stmt->execute();
	$result = $stmt->get_result();

	$rows = [];

	while ($row = $result->fetch_assoc()) {
		$rows[] = $row;
	}

	$stmt->close();
	return $rows;
}

function group_tree($conn) {

	$sql = "SELECT
			g.id	AS group_id,
			g.name	AS group_name,
			g.note	AS group_note,
			a.id	AS acct_id,
			a.name	AS acct_name
		FROM aGroup g
		LEFT JOIN aAcct a ON a.groupid = g.id
		ORDER BY g.name, a.name
	";

	$result = $conn->query($sql);
	$tree = [];

	while ($row = $result->fetch_assoc()) {
		$gid = $row['group_id'];

		if (!isset($tree[$gid])) {
			$tree[$gid] = [
				'name' => $row['group_name'],
				'note' => $row['group_note'],
				'children' => []
			];
		}

		if ($row['acct_id']) {
			$tree[$gid]['children'][] = [
				'id' => $row['acct_id'],
				'name' => $row['acct_name']
			];
		}
	}

	return $tree;
}

function get_groups($conn) {
	$sql = "SELECT id, name, note FROM aGroup ORDER BY name";
	$result = $conn->query($sql);

	return $result;
}

function get_group ($conn, $id) {
	$stmt = $conn->prepare ("SELECT name FROM aGroup WHERE id = ?");
	$stmt->bind_param ("i", $id);
	$stmt->execute();
	$result = $stmt->get_result();
	$row = $result->fetch_assoc();
	return $row;
}

function add_group($conn, $name, $note) {
	$stmt = $conn->prepare ("INSERT INTO aGroup (name, note) VALUES (?,?)");
	$stmt->bind_param ("ss", $name, $note);
	if ($stmt->execute()) {
		return 0;
	} else {
		return $stmt->error;
	}
}

function mod_group ($conn, $groupId, $name, $note) {
	$stmt = $conn->prepare ("UPDATE aGroup SET name=?, note=? WHERE id=?");
	$stmt->bind_param ("ssi", $name, $note, $groupId);
	if ($stmt->execute ()) {
		return 0;
	} else {
		return $stmt->error;
	}
}

function delete_group ($conn, $id) {
	$stmt = $conn->prepare ("DELETE FROM aGroup WHERE id = ?");
	$stmt->bind_param ('i', $id);
	if (!$stmt->execute()) {
		return $stmt->error;
	}
	$stmt->close();

	return 0;
}

function get_accounts($conn) {
	$sql = "SELECT id, name FROM aAcct ORDER BY name";
	$result = $conn->query($sql);
	
	return $result;
}

function get_all_logins($conn) {
	$sql = "SELECT id, name FROM aAcct ORDER BY name";
	$result = $conn->query($sql);

	return $result;
}

function get_account($conn, $id) {
	$stmt = $conn->prepare("SELECT * FROM aAcct WHERE id = ?");
	$stmt->bind_param("i", $id);
	$stmt->execute();

	$result = $stmt->get_result();
	$row = $result->fetch_assoc();

	$stmt->close();

	return $row;
}

function add_account ($conn, $Account, $url, $note, $Group) {
	$stmt = $conn->prepare("INSERT INTO aAcct (name, url, note, groupid) VALUES (?, ?, ?, ?)");

	$stmt->bind_param("sssi", $Account, $URL, $Desc, $Group);

	if ($stmt->execute()) {
		$stmt->close();
		$id = $conn->insert_id;
		return $id;
	}
	
}

function add_account_num ($conn, $id, $AcctNum, $RtrNum) {
	$stmt = $conn->prepare( "INSERT INTO aAcctNum (acctid, acctnum, routingnum) VALUES (?, ?, ?)");

	$stmt->bind_param("iss", $id, $AcctNum, $RtrNum);
	if ($stmt->execute()) {
		return 0;
	} else {
		return $stmt->error;
	}
}

function mod_account ($conn, $id, $name, $url, $note, $groupId) {
	$stmt = $conn->prepare ("UPDATE aAcct SET name=?, url=?, note=?, groupid=? WHERE id=?");
	$stmt->bind_param ("sssii", $name, $url, $note, $groupId, $id);
	if ($stmt->execute ()) {
		return 0;
	} else {
		return $stmt->error;
	}
}

function delete_account ($conn, $id) {
	$stmt = $conn->prepare ("DELETE FROM aAcct WHERE id = ?");
	$stmt->bind_param ('i', $id);
	if (!$stmt->execute()) {
		return $stmt->error;
	}
	$stmt->close();

	return 0;
}

function get_group_accounts($conn, $groupId) {
	$stmt = $conn->prepare("SELECT * FROM aAcct WHERE groupid = ?");
	$stmt->bind_param("i", $groupId);
	$stmt->execute();

	$result = $stmt->get_result();

	$rows = [];

	while ($row = $result->fetch_assoc()) {
		$rows[] = $row;
	}

	$stmt->close();

	return $rows;
}

function get_logins ($conn, $id) {
	$stmt = $conn->prepare ("SELECT * FROM login where acctid = ?");
	$stmt->bind_param("i", $id);
	$stmt->execute();

	$logins = $stmt->get_result();

	$stmt->close();

	return $logins;
}

function get_login ($conn, $id) {
	$stmt = $conn->prepare ("SELECT * FROM login where id = ?");
	$stmt->bind_param("i", $id);
	$stmt->execute();

	$result = $stmt->get_result();
	$login = $result->fetch_assoc();

	$stmt->close();

	return $login;
}

function delete_login ($conn, $id) {
	$stmt = $conn->prepare ("DELETE FROM login WHERE id=?");
	$stmt->bind_param ("i", $id);
	if (!$stmt->execute()) {
		return $stmt->error;
	}
	$stmt->close();

	return 0;
}

function add_login ($conn, $login, $acct, $pwd, $hint) {
	$stmt1 = $conn->prepare ("INSERT INTO login (login, acctid) VALUES (?,?)");
	$stmt1->bind_param ("si", $login, $acct);
	if (!$stmt1->execute()) {
			echo "<br> failure : " . $stmt1->error;
			return $stmt1->error;
	}
	$stmt1->close();

	$id = $conn->insert_id;

	echo "<br>Login added successfully";

	$ret = add_password ($conn, $id, $pwd, $hint);
	if ($ret !== 0) {
		return $ret;
	}

	return 0;
}

function get_passwords($conn, $id) {
	$sql = "SELECT h.loginid, h.date, h.hint, p.pwd
		FROM hint h
		LEFT JOIN passwd p 
			ON h.loginid = p.loginid 
			AND  h.date = p.date
		WHERE h.loginid = ?
		ORDER BY h.date
	";

	$stmt = $conn->prepare ($sql);
	$stmt->bind_param("i", $id);
	$stmt->execute();

	$passwds = $stmt->get_result();

	$stmt->close();

	return $passwds;
}

function delete_password ($conn, $id, $date) {
	$stmt = $conn->prepare ("DELETE FROM hint WHERE loginid=? and date=?");
	$stmt->bind_param ("is", $id, $date);
	if (!$stmt->execute()) {
		return $stmt->error;
	}
	$stmt->close();

	$stmt2 = $conn->prepare ("DELETE FROM passwd WHERE loginid=? and date=?");
	$stmt2->bind_param ("is", $id, $date);
	if (!$stmt2->execute ()) {
 		return $stmt2->error;
	}

	$stmt2->close();
	return 0;
}

function add_password ($conn, $id, $pwd, $hint) {
	$d = new DateTime();
	$date = $d->format('Y-m-d H:i:s');

	$stmt = $conn->prepare ("INSERT INTO passwd (loginid, pwd, date) VALUES (?,?,?)");
	$stmt->bind_param ("iss", $id, $pwd, $date);
	if (!$stmt->execute()) {
		return $stmt->error;
	}

	$stmt->close();
	$stmt2 = $conn->prepare ("INSERT INTO hint (loginid, hint, date) VALUES (?,?,?)");
	$stmt2->bind_param ("iss", $id, $hint, $date);
	if (!$stmt2->execute ()) {
 		return $stmt2->error;
	}

	$stmt2->close();
	return 0;
}

?>

