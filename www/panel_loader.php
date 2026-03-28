<?php

$allowed_pages = [
	"amc_group" => "views/amc_group.php", 
	"amc_account" => "views/amc_account.php"
];

if (isset($_GET['page']) && array_key_exists($_GET['page'], $allowed_pages)) {
	include $allowed_pages[$_GET['page']];
} else {
	echo "Invalid selection - " . $_GET['page'] . ".";
}
?>
