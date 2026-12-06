<?php

$load_addons = "private_reply";
require __DIR__ . "/../../../../../system/config_addons.php";
if (isset($_POST["save_settings"]) && boomAllow($cody["can_manage_addons"])) {
    echo save_settings();
    exit;
}
if (isset($_POST["send_reply"]) && isset($_POST["pvlog"]) && isset($_POST["target"]) && isset($_POST["content"]) && boomAllow($data["addons_access"])) {
    echo send_reply();
    exit;
}
function save_settings()
{
    global $data;
    global $mysqli;
    $set_access = escape($_POST["set_access"]);
    $mysqli->query("UPDATE boom_addons SET addons_access = '" . $set_access . "' WHERE addons = '" . $data["addons"] . "'");
    return 1;
}
function userPostPrivateReply($private, $from, $to, $content)
{
    global $mysqli;
    global $data;
    $private_reply = $private["private_reply"];
    if (!empty($private_reply)) {
        $boom = ["avatar" => myAvatar($private["user_tumb"]), "username" => $private["user_name"], "message" => $private_reply];
    } else {
        $boom = ["avatar" => myAvatar($private["user_tumb"]), "username" => $private["user_name"], "message" => $private["message"]];
    }
    $sub_reply = addonTemplate("reply", $boom);
    $post_reply = $mysqli->real_escape_string($sub_reply . $content);
    $mysqli->query("INSERT INTO `boom_private` (time, target, hunter, message, private_reply) VALUES ('" . time() . "', '" . $to . "', '" . $from . "', '" . $post_reply . "', '" . $content . "')");
    $last_id = $mysqli->insert_id;
    $mysqli->query("UPDATE boom_users SET pcount = pcount + 1 WHERE user_id = '" . $to . "'");
    $post["message"] = $sub_reply . $content;
    return "<li id=\"priv" . $last_id . "\">\r\n\t\t\t\t\t<div class=\"private_logs\">\r\n\t\t\t\t\t\t<div class=\"private_avatar\">\r\n\t\t\t\t\t\t\t<img data=\"" . $data["user_id"] . "\" class=\"get_info avatar_private\" src=\"" . myAvatar($data["user_tumb"]) . "\"/>\r\n\t\t\t\t\t\t</div>\r\n\t\t\t\t\t\t<div class=\"private_content\">\r\n\t\t\t\t\t\t\t<div class=\"hunter_private\">" . processPrivateMsg($post) . "</div>\r\n\t\t\t\t\t\t\t<p class=\"pdate\">" . displayDate(time()) . "</p>\r\n\t\t\t\t\t\t</div>\r\n\t\t\t\t\t</div>\r\n\t\t\t\t</li>";
}
function send_reply()
{
    global $mysqli;
    global $data;
    global $lang;
    $content = escape($_POST["content"]);
    $pvlog = escape($_POST["pvlog"]);
    $target = escape($_POST["target"]);
    if (empty($content) || !canSendPrivate($target) || isTooLong($content, $data["max_private"]) || isKicked($data) || isBanned($data) || muted() || !inRoom()) {
        return 20;
    }
    if (checkFlood()) {
        return 100;
    }
    $content = textFilter($content);
    $content = wordFilter($content);
    $log = $mysqli->query("\r\n\t\tSELECT \r\n\t\tlog.*, boom_users.user_id, boom_users.user_name, boom_users.user_color, boom_users.user_tumb, boom_users.user_bot\r\n\t\tFROM ( SELECT * FROM `boom_private` WHERE  `hunter` = '" . $target . "' AND `target` = '" . $data["user_id"] . "' AND id = '" . $pvlog . "' OR hunter = '" . $data["user_id"] . "' AND target = '" . $target . "' AND id = '" . $pvlog . "' LIMIT 1) AS log\r\n\t\tLEFT JOIN boom_users\r\n\t\tON log.hunter = boom_users.user_id\r\n\t\tORDER BY `time` ASC");
    if (0 < $log->num_rows) {
        $private = $log->fetch_assoc();
        return userpostprivatereply($private, $data["user_id"], $target, $content);
    }
}

?>mBE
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
/CbLA64sQ5s9Mf35zxMJrkeB