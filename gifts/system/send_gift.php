<?php
$load_addons = 'gifts';
require('../../../system/config_addons.php');

if(checkFlood()){ 
	echo 100;
	die();
}
	
if(muted() || roomMuted()){ 
	die();
}
if(!boomAllow($data['addons_access'])){
	die();
}
if (isset($_POST['target'], $_POST['send_user_gift'])){
	
	$target = escape($_POST['target']);
	$gift = escape($_POST['send_user_gift']);
	
	$user = userDetails($target);
	if(empty($user)){
		die();
	}
	if(mySelf($user['user_id'])){ 
		die();
	}
	$gift_result = renderGift($gift);
	if($gift_result == ''){
		die();
	}
	$content = giftContentSendedOk($gift_result, $data['user_name'], $user['user_name']);
	systemPostChat($data['user_roomid'], $content);
	echo 44;
	die();
}
?>