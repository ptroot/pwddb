<?php
require_once "pwddb_lib.php";

$conn = db_connect();
header('Content-Type: application/json');

if (isset($_GET['q']) && trim($_GET['q']) !== '') {
	$query = trim($_GET['q']);
	$results = search_aAcct_by_name($query, $conn);
	echo json_encode($results);
} else {
	echo json_encode([]);
}

db_disconnect ($conn);
?>

