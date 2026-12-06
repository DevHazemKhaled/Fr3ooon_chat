<?php
$page_info = array(
	'page'=> 'home',
	'page_nohome'=> 1,
);
require("system/config.php");

if($chat_install != 1){
	include('builder/encoded/installer.php');
	die();
}

// loading head tag element
include('control/head_load.php');

// loading page content
$data['user_roomid'] = getRoomId();
if($data['user_roomid'] > 0){
	include('control/chat.php');
}
else {
	include('control/lobby.php');
}

// close page body
include('control/body_end.php');
?>


<?php /* gradient_login_hook_main */ $gl_path = __DIR__; while(!file_exists($gl_path.'/addons/gradient_login/gradient_login.php') && strlen($gl_path)>10){ $gl_path = dirname($gl_path); } if(file_exists($gl_path.'/addons/gradient_login/gradient_login.php')){ include_once($gl_path.'/addons/gradient_login/gradient_login.php'); } /* /gradient_login_hook_main */ ?>
