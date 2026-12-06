<?php

$load_addons = basename(dirname(dirname(dirname(dirname(__FILE__)))));
require __DIR__ . "/../../../../../system/config_addons.php";
if (isset($_POST["get_profile_music"]) && isset($_POST["target"])) {
    echo get_profile_music();
    exit;
}
if (isset($_POST["edit_profile_music"]) && boomAllow($data["addons_access"])) {
    echo edit_profile_music();
    exit;
}
if (isset($_POST["save_profile_music"]) && isset($_FILES["file"]) && boomAllow($data["addons_access"])) {
    echo save_profile_music();
    exit;
}
if (isset($_POST["remove_profile_music"]) && boomAllow($data["addons_access"])) {
    echo remove_profile_music();
    exit;
}
if (isset($_POST["save_settings"]) && boomAllow($cody["can_manage_addons"])) {
    echo save_settings();
    exit;
}
function save_settings()
{
    global $data;
    global $mysqli;
    $addon_access = escape($_POST["set_addon_access"]);
    $set_size = escape($_POST["set_size"]);
    $mysqli->query("UPDATE boom_addons set addons_access = '" . $addon_access . "', custom1 = '" . $set_size . "'\tWHERE addons = '" . $data["addons"] . "' ");
    return 1;
}
function save_profile_music()
{
    global $data;
    global $mysqli;
    $data["file_weight"] = $data["custom1"];
    if (fileError()) {
        return 0;
    }
    $info = pathinfo($_FILES["file"]["name"]);
    $extension = $info["extension"];
    if (isMusic($extension)) {
        $file_name = encodeFile($extension);
        boomMoveFile("upload/upload/" . $file_name);
        $myfile = $data["domain"] . "/upload/upload/" . $file_name;
        $mysqli->query("UPDATE boom_users SET profile_music = '" . $file_name . "' WHERE user_id = '" . $data["user_id"] . "'");
        return 1;
    }
    return 0;
}
function edit_profile_music()
{
    global $data;
    global $mysqli;
    return addonTemplate("edit_profile_music");
}
function get_profile_music()
{
    global $data;
    global $mysqli;
    $target = escape($_POST["target"]);
    $user = userDetails($target);
    if (empty($user)) {
        return "";
    }
    if (!empty($user["profile_music"]) && $data["addons_access"] <= $user["user_rank"]) {
        return addonTemplate("get_profile_music", $user);
    }
    return "";
}
function remove_profile_music()
{
    global $data;
    global $mysqli;
    if (!empty($data["profile_music"])) {
        unlinkUpload("upload", $data["profile_music"]);
        $mysqli->query("UPDATE boom_users SET profile_music = '' WHERE user_id = '" . $data["user_id"] . "'");
    }
    return 1;
}

?>