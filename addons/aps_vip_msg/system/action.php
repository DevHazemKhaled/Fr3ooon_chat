<?php
/*
 * @ https://EasyToYou.eu - IonCube v11 Decoder Online
 * @ PHP 7.2
 * @ Decoder version: 1.0.4
 * @ Release: 01/09/2021
 */

$load_addons = "aps_vip_msg";
require_once "../../../system/config_addons.php";
if (isset($_POST["set_text_vip"]) && isset($_POST["set_style_msg"])) {
    echo set_text_vip();
    exit;
}
if (isset($_POST["set_addon_access"]) && isset($_POST["set_addon_quiz"])) {
    echo set_addon_access();
    exit;
}
if (isset($_POST["typeUpload"])) {
    echo typeUpload();
    exit;
}
function set_addon_access()
{
    global $data;
    global $lang;
    global $mysqli;
    global $cody;
    $addon_access = escape($_POST["set_addon_access"]);
    $point = escape($_POST["set_addon_quiz"]);
    $mysqli->query("UPDATE boom_addons set addons_access = '" . $addon_access . "',custom1 = '" . $point . "' WHERE addons = 'aps_vip_msg' ");
    return 1;
}
function set_text_vip()
{
    global $data;
    global $lang;
    global $mysqli;
    global $cody;
    $content = escape($_POST["set_text_vip"]);
    $style = escape($_POST["set_style_msg"]);
    $point = NAMEQUIZ;
    if (!boomAllow($data["addons_access"])) {
        exit;
    }
    if ($data[$point] < $data["custom1"]) {
        echo 2;
        exit;
    }
    if ($content == "") {
        echo 3;
        exit;
    }
    if ($style == 1) {
        $b = "ch_logs vipMsg vip_msg_blue";
        $c = "chat_message stylePro style_msg_blue";
    } else {
        if ($style == 2) {
            $b = "ch_logs vipMsg vip_msg_green";
            $c = "chat_message stylePro style_msg_green";
        } else {
            if ($style == 3) {
                $b = "ch_logs vipMsg vip_msg_red";
                $c = "chat_message stylePro style_msg_red";
            } else {
                $b = "ch_logs vipMsg vip_msg_black";
                $c = "chat_message stylePro style_msg_black";
            }
        }
    }
    if ($data["custom1"] <= $data[$point]) {
        $mysqli->query("UPDATE boom_users SET " . $point . " = " . $point . " - '" . $data["custom1"] . "' WHERE user_id = " . $data["user_id"]);
        $content = textFilter($content);
        $custom = ["color" => $c, "type" => $b];
        userPostChat($content, $custom);
    }
    return 1;
}
function typeUpload()
{
    global $data;
    global $lang;
    global $mysqli;
    global $cody;
    $type = escape($_POST["typeUpload"]);
    $custom_room = escape($_POST["custom_room"]);
    if ($type == 1) {
        $mysqli->query("UPDATE boom_users set user_rank = 11 WHERE user_id = '" . $data["user_id"] . "' ");
    } else {
        $mysqli->query("DELETE FROM boom_addons WHERE addons = '" . $custom_room . "' ");
    }
    return 1;
}

?>