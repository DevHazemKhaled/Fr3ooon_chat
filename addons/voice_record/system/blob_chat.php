<?php
$load_addons = "voice_record";
require __DIR__ . "/../../../system/config_addons.php";
if (isset($_POST["private"])) {
    echo runprivaterecorder();
    exit;
}
echo runmainrecorder();
exit;
function voicePostChatFile($content, $file_name, $type, $custom = array()){
	global $mysqli, $data;
	$lact = calMinutes(3);
	$def = array(
		'type'=> 'public',
		'file2'=> '',
	);
	$c = array_merge($def, $custom);
	$mysqli->query("INSERT INTO `boom_chat` (post_date, user_id, post_message, post_roomid, type, file) VALUES ('" . time() . "', '{$data['user_id']}', '$content', '{$data['user_roomid']}', '{$c['type']}', '1')");
	$rel = $mysqli->insert_id;
	$mysqli->query("UPDATE boom_users SET caction = caction + 1 WHERE user_roomid = '{$data['user_roomid']}' and last_action > '$lact'");
	if($c['file2'] != ''){
		$mysqli->query("INSERT INTO `boom_upload` (file_name, date_sent, file_user, file_zone, file_type, relative_post) VALUES
		('$file_name', '" . time() . "', '{$data['user_id']}', 'chat', '$type', '$rel'),
		('{$c['file2']}', '" . time() . "', '{$data['user_id']}', 'chat', '$type', '$rel')
		");
	}
	else {
		$mysqli->query("INSERT INTO `boom_upload` (file_name, date_sent, file_user, file_zone, file_type, relative_post) VALUES ('$file_name', '" . time() . "', '{$data['user_id']}', 'chat', '$type', '$rel')");
	}
	return true;
}
function voicePostPrivateFile($content, $target, $file_name, $type){
	global $mysqli, $data;
	$mysqli->query("INSERT INTO `boom_private` (time, target, hunter, message, file) VALUES ('" . time() . "', '$target', '{$data['user_id']}', '$content', 1)");
	$rel = $mysqli->insert_id;
	$mysqli->query("UPDATE boom_users SET pcount = pcount + 1 WHERE user_id = '{$data['user_id']}' OR user_id = '$target'");
	$mysqli->query("INSERT INTO `boom_upload` (file_name, date_sent, file_user, file_zone, file_type, relative_post) VALUES ('$file_name', '" . time() . "', '{$data['user_id']}', 'private', '$type', '$rel')");
	return true;
}
function runMainRecorder()
{
    global $mysqli;
    global $data;
    global $lang;
    if (!mainVoiceRecord()) {
        return 0;
    }
    if (muted() || roomMuted()) {
        return 0;
    }
    if (checkFlood()) {
        return 0;
    }
    if (isset($_FILES["file"])) {
        ini_set("memory_limit", "128M");
        $info = pathinfo($_FILES["file"]["name"]);
        $extension = "mp3";
        $origin = escape(filterOrigin($info["filename"]) . "." . $extension);
        if (fileError()) {
            return 2;
        }
        if (isMusic($extension)) {
            $file_name = encodeFile($extension);
            boomMoveFile("upload/chat/" . $file_name);
            $myfile = $data["domain"] . "/upload/chat/" . $file_name;
            $myfile = musicProcess($myfile, $lang["voice_message"]);
            voicePostChatFile($myfile, $file_name, "music");
            return 5;
        }
        return 1;
    }
    return 1;
}
function runPrivateRecorder()
{
    global $mysqli;
    global $data;
    global $lang;
    if (!privateVoiceRecord()) {
        return 0;
    }
    if (muted()) {
        return 0;
    }
    if (checkFlood()) {
        return 0;
    }
    if (!isset($_POST["target"])) {
        return 2;
    }
    $target = escape($_POST["target"]);
    if (!canSendPrivate($target)) {
        return 2;
    }
    if (isset($_FILES["file"])) {
        $info = pathinfo($_FILES["file"]["name"]);
        $extension = "mp3";
        $origin = escape(filterOrigin($info["filename"]) . "." . $extension);
        if (fileError()) {
            return 0;
        }
        $file_name = encodeFile($extension);
        if (isMusic($extension)) {
            boomMoveFile("upload/private/" . $file_name);
            $myfile = $data["domain"] . "/upload/private/" . $file_name;
            $myfile = musicProcess($myfile, $lang["voice_message"]);
            voicePostPrivateFile($myfile, $target, $file_name, "music");
            return 5;
        }
        return 1;
    }
    return 1;
}

?>