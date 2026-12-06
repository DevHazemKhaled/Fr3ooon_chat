<?php

// Sound Effects v.1.0
// Custom plugin by JOOJ
// for Cody chat 3+

$load_addons = 'sound_effects';
require('../../../system/config_addons.php');


// config
if(isset($_POST['status']) && isset($_POST['addons_access']) && isset($_POST['time']) && boomAllow(10)){
	$status = $_POST['status'];
	$addons_access = $_POST['addons_access'];
	$time = $_POST['time'];
	saveSettings($status, $addons_access, $time);
	die();
}


// sound effects
if(isset($_POST['content'])){
	$content = $_POST['content'];
	sendSound($content);
}

?>