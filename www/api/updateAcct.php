<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
    require_once "pwddb_lib.php";
} else {
    require_once "../pwddb_lib.php";
}

$conn = db_connect();

$acctId = $_POST['id'] ?? null;
$name = $_POST['name'] ?? null;
$url = $_POST['url'] ?? null;
$note = $_POST['note'] ?? null;
$groupId = $_POST['group'] ?? null;
$action = $_POST['action'] ?? null;		// probably won't use - not implemented

echo "<h3>Update to " . htmlspecialchars ($name) . "</h3>";

if (trim($name) === '') {
	echo "<br>Cannot have an empty account name";
	exit;
}

$res = mod_account ($conn, $acctId, $name, $url, $note, $groupId);
if ($res != 0) {
		echo "<br>Update failed: " . $res . "</br>";
} else {
		echo "<br>Update of <strong>" . htmlspecialchars ($name) . "</strong> succeeded</br>";
}

$acct = get_account ($conn, $acctId); 
echo "<table class='account-details'>";
foreach ($acct as $field => $value) {
	$lowerKey = strtolower ($field);
	if ($lowerKey === 'id') continue;

	echo "<tr>";
	if ($field === 'name') {
		echo "<th class='label'><strong>Name</strong></th><td>" . htmlspecialchars ($value);
	} elseif ($lowerKey === 'url') {
		echo "<th class='label'><strong>URL</strong></th><td>" . htmlspecialchars ($value);
	} elseif ($lowerKey === 'note') {
		echo "<th class='label'><strong>Description</strong></th><td>" . htmlspecialchars ($value);
	} elseif ($lowerKey === 'groupid') {
		echo "<th class='label'><strong>Group</strong></th>";
		echo "<td class='value'>";
		$group = get_group ($conn, $groupId);
		echo htmlspecialchars ($group ['name']);
	}

	echo "</td>";
	echo "</tr>";
}
echo "</table>";

db_disconnect ($conn);
?>

