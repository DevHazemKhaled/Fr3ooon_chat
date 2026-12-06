<?php

$load_addons = basename(dirname(dirname(dirname(dirname(__FILE__)))));
require __DIR__ . "/../../../../../system/config_addons.php";
if (isset($_POST["save"]) && boomAllow($cody["can_manage_addons"])) {
    echo save_settings();
    exit;
}
if (isset($_POST["roll"]) && boomAllow($data["addons_access"])) {
    echo roll_the_dice();
    exit;
}
function save_settings()
{
    global $mysqli;
    global $data;
    $access = escape($_POST["access"]);
    $win_number = escape($_POST["win_number"]);
    $system = escape($_POST["system"]);
    $score_win = escape($_POST["score_win"]);
    $score_lose = escape($_POST["score_lose"]);
    $exp_win = escape($_POST["exp_win"]);
    $exp_lose = escape($_POST["exp_lose"]);
    $set_theme = escape($_POST["set_theme"]);
    $set_size = escape($_POST["set_size"]);
    $set_room = escape($_POST["set_room"]);
    $mysqli->query("UPDATE boom_addons SET \r\n\taddons_access = '" . $access . "',\r\n\tcustom1 = '" . $win_number . "',\r\n\tcustom2 = '" . $system . "',\r\n\tcustom3 = '" . $score_win . "',\r\n\tcustom4 = '" . $score_lose . "',\r\n\tcustom5 = '" . $exp_win . "',\r\n\tcustom6 = '" . $exp_lose . "',\r\n\tcustom8 = '" . $set_theme . "',\r\n\tcustom9 = '" . $set_size . "',\r\n\tcustom10 = '" . $set_room . "'\r\n\tWHERE addons = '" . $data["addons"] . "'");
    return 1;
}
function get_dice($dice)
{
    global $mysqli;
    global $data;
    global $load_addons;
    $route = $data["domain"] . "/addons/" . $load_addons . "/files/skin/" . $data["custom8"] . "/";
    if (sourceExist("addons/" . $load_addons . "/files/skin/" . $data["custom8"] . "/" . $dice . ".png")) {
        return $route . $dice . ".png";
    }
    if (sourceExist("addons/" . $load_addons . "/files/skin/" . $data["custom8"] . "/" . $dice . ".svg")) {
        return $route . $dice . ".svg";
    }
    if (sourceExist("addons/" . $load_addons . "/files/skin/" . $data["custom8"] . "/" . $dice . ".jpg")) {
        return $route . $dice . ".jpg";
    }
    if (sourceExist("addons/" . $load_addons . "/files/skin/" . $data["custom8"] . "/" . $dice . ".gif")) {
        return $route . $dice . ".gif";
    }
    return $route . $dice . ".png";
}
function dice_win()
{
    global $mysqli;
    global $data;
    $dice = "";
    if ($data["custom2"] == 1) {
        $dice = $data["quiz_score"] + $data["custom3"];
    }
    if ($data["custom2"] == 2) {
        $dice = $data["coins"] + $data["custom5"];
    }
    return $dice;
}
function dice_lost()
{
    global $mysqli;
    global $data;
    $dice = "";
    if ($data["custom2"] == 1) {
        $dice = $data["quiz_score"] - $data["custom4"];
    }
    if ($data["custom2"] == 2) {
        $dice = $data["coins"] - $data["custom6"];
    }
    return $dice;
}
function roll_the_dice()
{
    global $mysqli;
    global $lang;
    global $data;
    if (checkFlood()) {
        return boomCode(2, ["dice" => 1, "data" => ""]);
    }
    $response = "";
    $content = "";
    $winner = "";
    $is_winner = false;
    $audio = "";
    $dices = rand(1, 6);
    while ($dices == $data["custom7"]) {
        $dices = rand(1, 6);
    }
    $mysqli->query("UPDATE boom_addons SET custom7 = '" . $dices . "' WHERE addons = '" . $data["addons"] . "'");
    if ($data["custom1"] == 0) {
        $winner_number = rand(1, 6);
    } else {
        $winner_number = $data["custom1"];
    }
    if ($winner_number == $dices) {
        $audio = 1;
        $winner = "<i class=\"fa fa-2x fa-trophy\"></i>";
        $is_winner = true;
    }
    if (isset($_POST["target"]) && !empty($_POST["target"])) {
        if (muted()) {
            return boomCode(2, ["dice" => 1, "data" => "U are muted"]);
        }
        $target = (int) escape($_POST["target"]);
        $content = "<img src=\"" . get_dice($dices) . "\" width=\"" . $data["custom9"] . "\" height=\"" . $data["custom9"] . "\">";
        $response = postPrivate($data["user_id"], $target, $content, 1);
        return boomCode(1, ["dice" => $dices, "data" => $response]);
    }
    if (muted() || roomMuted()) {
        return boomCode(2, ["dice" => 1, "data" => "U are muted"]);
    }
    if ($data["custom10"] != 0 && $data["user_roomid"] != $data["custom10"] && !boomAllow(8)) {
        return boomCode(2, ["dice" => $dices, "data" => "Invalid room"]);
    }
    if ($data["custom2"] != 0) {
        if ($data["custom2"] == 1) {
            if ($data["quiz_score"] < $data["custom4"]) {
                return boomCode(2, ["dice" => $dices, "data" => ""]);
            }
            if ($is_winner) {
                $win = dice_win();
                $mysqli->query("UPDATE boom_users SET quiz_score = '" . $win . "' WHERE user_id = '" . $data["user_id"] . "'");
                $winner = "<i class=\"fa fa-2x fa-trophy\"></i> + " . $data["custom3"] . "\$ ";
            } else {
                $lose = dice_lost();
                $mysqli->query("UPDATE boom_users SET quiz_score = '" . $lose . "' WHERE user_id = '" . $data["user_id"] . "'");
                $winner = " - " . $data["custom4"] . "\$ ";
            }
        }
        if ($data["custom2"] == 2) {
            if ($data["coins"] < $data["custom6"]) {
                return boomCode(2, ["dice" => $dices, "data" => ""]);
            }
            if ($is_winner) {
                $win = dice_win();
                $mysqli->query("UPDATE boom_users SET coins = '" . $win . "' WHERE user_id ='" . $data["user_id"] . "'");
                $winner = "<i class=\"fa fa-2x fa-trophy\"></i> + " . $data["custom5"] . "\$ ";
            } else {
                $lose = dice_lost();
                $mysqli->query("UPDATE boom_users SET coins = '" . $lose . "' WHERE user_id ='" . $data["user_id"] . "'");
                $winner = " - " . $data["custom6"] . "\$ ";
            }
        }
    }
    $content =  '<div onclick="roll_the_dice();" style="display: flex;align-items: center;"><img src="' . get_dice($dices) . '" width="' . $addons["custom9"] . '" height="' . $data["custom9"] . '" > ' . ''.$winner.'<b  style="padding: 8px;margin: 5px;background: #00000000 linear-gradient(to right bottom, #5d65c5, #123291) repeat scroll 0% 0%;border-radius: 12px;color: white;">'.$lang["rolled_the_dice"].'</b></div>';
	userPostChat($content);
    return boomCode(1, ["dice" => $dices, "audio" => $audio, "data" => $response]);
}

?>