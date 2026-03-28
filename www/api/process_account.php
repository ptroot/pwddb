<?php
ini_set('display_errors', 1);
if (file_exists ("pwddb_lib.php")) {
	require_once "pwddb_lib.php";
} else {
	require_once "../pwddb_lib.php";
}

$conn = db_connect();

$Group = $_POST['Group'];
$Account = $_POST['aAcct'];
$URL = $_POST['Url'];
$Desc = $_POST['note'];
$AcctNum = $_POST['acctnum'];
$RtrNum = $_POST['routingnum'];

echo "<h3>Account Addition</h3>";

if ("$Group" === "" || "$Account" === "") {
	echo "<br>The Group and Account name are manditory.";
	exit;
}

$id = add_account ($conn, $Account, $URL, $Desc, $Group);

if ($id) {
	//echo "<br>Account id is " . htmlspecialchars($id) . "\n";
	echo "<h4>New account created successfully</h4>";

	if ("$AcctNum" !== "" || "$RtrNum" !== "") {
		$res = add_account_num ($conn, $id, $AcctNum, $RtrNum);
		if ($res === 0) {
			echo "<h4>Account and/or routing number record added.</h4>";
		} else {
			echo "<h4>Account and routing number insertion failed: " .
				htmlspecialchars ($res);
		}
	}
} else {
	echo "<br>Error: Account addition failed: <br>" . $conn->error;
	exit;
}

?>

