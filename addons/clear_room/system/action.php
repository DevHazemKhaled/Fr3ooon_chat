<?php
$load_addons = "clear_room";
require('../../../system/config_addons.php');
function saveclear_room()
{
    global $mysqli;
    $s = (int) escape($_POST["set_clear_room_access"], true);
    $l = (int) escape($_POST["clear_roomDedar"], true);
    $mysqli->query("UPDATE boom_addons SET addons_access = $s, custom1 = $l WHERE addons = 'clear_room'");
    redisUpdateAddons('clear_room');
    return boomSuccess('saved');
}
if (isset($_POST["set_clear_room_access"], $_POST["clear_roomDedar"]) && canManageAddons()) {
    echo saveclear_room();
    die;
}
