<?php
$load_addons = 'user_sex';
require_once('../../../system/config_addons.php');
if(boomAllow(11)){

if(isset($_POST['set_addon_access'], $_POST['set_mode'])){
	$addon_access = escape($_POST['set_addon_access']);
	$mode = escape($_POST['set_mode']);
	$mysqli->query("UPDATE boom_addons set addons_access = '$addon_access',custom1 = '$mode' WHERE addons = '$load_addons' ");
	echo 5;
}

}
?>