<?php
$load_addons = 'gifts';
require('../../../system/config_addons.php');

if(isset($_POST['set_gifts_access']) && boomAllow($cody['can_manage_addons'])){
	$gifts_access = escape($_POST['set_gifts_access']);
	$mysqli->query("UPDATE boom_addons SET addons_access = '$gifts_access' WHERE addons = 'gifts'");
	echo 5;
	die();
}
else {
	die();
}
?>