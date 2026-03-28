<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
if (file_exists ("pwddb_lib.php")) {
	require_once "pwddb_lib.php";
} else {
	require_once "../pwddb_lib.php";
}

$conn = db_connect();

if (!isset($_GET['id'])) exit;

$acctId = (int)$_GET['id'];
$acct = get_account($conn, $acctId);

if (!$acct) {
	echo "<p>Account not found.</p>";
	exit;
}

$groups = get_groups ($conn);
?>

<h3>Account Details</h3>
<form method='post' action='api/updateAcct.php' class='ajax-form'>
<table class="account-details">
<?php
foreach ($acct as $field => $value) {
	$lowerKey = strtolower($field);
	if ($lowerKey ===  'id') {
		$acctId = $value;
		echo "<input type='hidden' name='" . htmlspecialchars ($field) . "' value='" . htmlspecialchars ($acctId) . "'>";
		continue;
	}

	echo "<tr>";
	if ($field === 'name') {
		echo "<th class='label'><strong>Name</strong></th>";
	} elseif ($field === 'url') {
		echo "<th class='label'><strong>URL</strong></th>";
	} elseif ($field === 'note') {
		echo "<th class='label'><strong>Description</strong></th>";
	} elseif ($field === 'groupid') {
		echo "<th class='label'><strong>Group</strong></th>";
	} else {
		echo "<th class='label'><strong>" . htmlspecialchars($field) . "</strong></th>";
	}
	echo "<td class='value'>";

	if ($lowerKey === 'url') {
		if ($value === null || trim($value) === '') {
			echo "<input type='text' name='" . htmlspecialchars ($field) . "'>";
		} else {
			echo "<div style='float: left;'>";
			echo "<input type='text' name='" . htmlspecialchars ($field) . "' value='" .  htmlspecialchars ($value) . "'>";
			echo "</div>";
			echo "<div style='float: right;'>";
			echo "<a href='" . htmlspecialchars($value) . "' target='_blank' class='btn-launch'>Launch</a></td>";
			echo "</div>";
		}
	} elseif ($lowerKey === 'groupid') {
		echo "<select id='Group' name='group' required>";
		foreach ($groups as $index => $group) {
			if ((int)$group['id'] === (int)$value) {
		       		echo "<option value='" .  htmlspecialchars($group['id']) . "' selected>" . htmlspecialchars($group['name']) . "</option>";
			} else {
		       		echo "<option value='" .  htmlspecialchars($group['id']) . "'>" . htmlspecialchars($group['name']) . "</option>";
			}
		}
	} else {
		if ($value === null || trim ($value) === '') {
			echo "<input type='text' name='" . htmlspecialchars ($field) . "'>";
		} else {
			echo "<input type='text' name='" . htmlspecialchars ($field) . "' value='" .  htmlspecialchars ($value) . "'>";
		}
	}

	echo "</td>";
	echo "</tr>";
}

echo "<tr><th></th></td><td align='right'><input class='update-acct' type='submit' value='Update'>";
echo "<button type='button' class='delete-acct' data-id='" . htmlspecialchars ($acctId) . "'>Delete</button>"; 
echo "<tr><th>Add Login</th></td><td align=right><button type='button' class='add-login' data-id='" . htmlspecialchars ($acctId) . "'>Add Login</button>"; 
echo "</td></tr>";
echo "</table>";
echo "</form>";

$logins = get_logins($conn, $acctId);
while ($row = $logins->fetch_assoc()) {
	echo "<br>";
	echo "<table class='logins'>";
 	echo "<input type=hidden name='loginid' value=" . htmlspecialchars($row['id']) . ">";
	echo "<tr><th>Login</th><td>" . htmlspecialchars($row['login']) . "</td>";
	echo "<td align='right'><button class='delete-login' data-id='" . htmlspecialchars ($row['id']) . 
			"'>Delete</button></td></tr>";

	echo "<br><tr><th>Change Date</th><td><strong>Hint</strong></td></tr>";
	$pwds = get_passwords($conn, $row['id']);

	while ($entry = $pwds->fetch_assoc()) {
		echo "<tr><th>" . htmlspecialchars($entry['date']) . "</th>";
		echo "<td>";
		echo "<span class='hint'
        	data-password='" . htmlspecialchars($entry['pwd'], ENT_QUOTES) . "'
        	style='cursor:pointer; color:blue; text-decoration:underline;'>
        	" . htmlspecialchars($entry['hint']) . " </span>";
		echo "</td><td align=right>";
		echo "<input type='hidden' name='date' value='" . htmlspecialchars($entry['date']) . 
				"' data-id='" . htmlspecialchars ($entry['loginid']) . "' class='passwd-date-input'>";
		echo "<button class='delete-passwd' data-id='" . htmlspecialchars ($entry['loginid']) . "'>Delete</button>";
		echo "</td></tr>";
	}

	$id = trim ($row['id']);
	echo "<tr><th></th><td></td><td align=right><button class='new-passwd' data-id='" . htmlspecialchars ($id)  . "'>New Passwd</a></td></tr>";
	echo "</table>";
}

db_disconnect($conn);
?>
