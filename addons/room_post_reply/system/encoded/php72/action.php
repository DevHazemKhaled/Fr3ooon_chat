<?php
$load_addons = "room_post_reply";
require('../../../system/config_addons.php');
if (isset($_POST["save_settings"]) && boomAllow($cody["can_manage_addons"])) {
    echo save_settings();
    exit;
}
if (isset($_POST["send_reply"]) && isset($_POST["target"]) && isset($_POST["content"]) && boomAllow($data["addons_access"])) {
    echo send_reply();
    exit;
}
function save_settings()
{
    global $data;
    global $mysqli;
    $set_access = escape($_POST["set_access"]);
    $mysqli->query("UPDATE boom_addons SET addons_access = '" . $set_access . "' WHERE addons = 'room_post_reply'");
    return 1;
}
function userPostChatReply($chat, $content, $custom = [])
{
    global $mysqli;
    global $data;
    $def = ["hunter" => $data["user_id"], "room" => $data["user_roomid"], "color" => escape(myTextColor($data)), "type" => "public__message", "rank" => 99, "snum" => "", "reply" => ""];
    $c = array_merge($def, $data, $custom);
    $mysqli->query("INSERT INTO `boom_chat` (post_date, user_id, post_message, post_reply, post_roomid, type, log_rank, snum, tcolor) VALUES ('" . time() . "', '" . $c["hunter"] . "', '" . $content . "', '" . $c["reply"] . "', '" . $c["room"] . "', '" . $c["type"] . "', '" . $c["rank"] . "', '" . $c["snum"] . "', '" . $c["color"] . "')");
    $last_id = $mysqli->insert_id;
    $sub_reply = "<div data=\"" . $last_id . "\" id=\"log_sub_reply\" class=\"sub_reply_logs panel_selected\">\r\n\t\t\t\t<div class=\"avtrig chat_avatar\">\r\n\t\t\t\t\t<img class=\"cavatar avav " . avGender($chat["user_sex"]) . " " . ownAvatar($chat["user_id"]) . "\" src=\"" . myAvatar($chat["user_tumb"]) . "\"/>\r\n\t\t\t\t</div>\r\n\t\t\t\t<div class=\"my_text\">\r\n\t\t\t\t\t<div class=\"btable\">\r\n\t\t\t\t\t\t\t<div class=\"cname\">" . chatRank($chat) . "<span class=\"username " . myColorFont($chat) . "\">" . $chat["user_name"] . "</span></div>\r\n\t\t\t\t\t</div>\r\n\t\t\t\t\t<div class=\"chat_message\"> " . $chat["post_message"] . "</div>\r\n\t\t\t\t</div>\r\n\t\t\t</div>";
    $content = $mysqli->real_escape_string($content . $sub_reply);
    $mysqli->query("UPDATE boom_chat SET post_message = '" . $content . "' WHERE post_id = '" . $last_id . "'");
    chatAction($data["user_roomid"]);
}
function send_reply()
{
    global $mysqli;
    global $data;
    global $lang;
    $has_reply = false;
    if (muted()) {
        return "";
    }
    if (checkFlood()) {
        return 100;
    }
    $content = escape($_POST["content"]);
    $content = textFilter($content);
    if (empty($content) || !inRoom()) {
        return 0;
    }
    if (isTooLong($content, $data["max_main"])) {
        return 0;
    }
    $target = (int) escape($_POST["target"]);
    $log = $mysqli->query("\r\n\t\tSELECT log.*, \r\n\t\tboom_users.user_name, boom_users.user_color, boom_users.user_font, boom_users.user_rank, boom_users.bccolor, boom_users.user_sex, boom_users.user_age, boom_users.user_tumb, boom_users.user_cover, boom_users.country, boom_users.user_bot\r\n\t\tFROM ( SELECT * FROM `boom_chat` WHERE `post_roomid` = " . $data["user_roomid"] . " AND post_id = '" . $target . "' LIMIT 1) AS log\r\n\t\tLEFT JOIN boom_users ON log.user_id = boom_users.user_id\r\n\t\tORDER BY `post_id` ASC\r\n\t\t");
    if (0 < $log->num_rows) {
        $chat = $log->fetch_assoc();
        $chat["post_message"] = str_replace("my_notice", "", $chat["post_message"]);
        if (!empty($chat["post_reply"])) {
            $chat["post_message"] = $chat["post_reply"];
        }
        userpostchatreply($chat, $content, $custom = ["hunter" => $data["user_id"], "color" => "", "reply" => $content, "type" => "public__message reply_logs"]);
    }
}

?>