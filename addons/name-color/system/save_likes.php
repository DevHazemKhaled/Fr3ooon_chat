<?php
require('../../../system/config_session.php');
if (!boomAllow(1)) { die(); }
global $mysqli, $data;
$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : $data['user_id'];
$custom_likes  = isset($_POST['custom_likes']) ? (int)$_POST['custom_likes'] : 0;
$mysqli->query("UPDATE boom_users SET custom_likes = '$custom_likes' WHERE user_id = '$target_id'");
echo 1;
?>