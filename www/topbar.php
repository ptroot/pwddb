<!DOCTYPE html>
<html>
<head>
    <title>Accounts</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="dropdown.css">
</head>
<script src="js/account_tree.js"> </script>
<script src="js/add_delete.js"> </script>
<body>

<h2>Accounts</h2>
<div> 
	<div class="dropdown">
		<button id="Selector" class='dropbtn'>Add/Delete</button>
		<div id="myDropdown" class="dropdown-content">
			<a href="#" data-page='amc_group'>Add/Delete Group</a>
			<a href="#" data-page='amc_account'>Add Account</a>
		</div>
		<button id="toggleButton" class='dropbtn'>Expand All</button>
	</div>
	<input type="text" id="searchInput" placeholder="Search accounts..." class="dropbtn" />
</div>

