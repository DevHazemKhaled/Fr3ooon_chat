<?php
$__sys = realpath(__DIR__ . '/../system');
if ($__sys) { @chdir($__sys); }
// Try common CodyChat config includes (InfinityFree friendly)
$config_paths = [
    __DIR__ . '/../system/config.php',
    __DIR__ . '/../system/config_session.php',
    __DIR__ . '/../system/config_chat.php',
];
$loaded = false;
foreach ($config_paths as $cfg) {
    if (file_exists($cfg)) {
        require_once $cfg;
        $loaded = true;
        break;
    }
}
if (!$loaded) {
    header('Content-Type: application/json');
    echo json_encode(['code' => 0, 'error' => 'config_missing']);
    exit;
}

if (!function_exists('boomLogged') || !boomLogged()) {
    if (function_exists('boomError')) {
        boomError('error');
    } else {
        echo json_encode(['code' => 0]);
    }
    exit;
}

if (isset($_POST['private_delete'])) {
    $privateId = escape($_POST['private_delete']);
    $hunter = $data['user_id'];
    if (function_exists('clearPrivate')) {
        clearPrivate($privateId, $hunter);
    }
    echo function_exists('boomCode') ? boomCode(1) : json_encode(['code' => 1]);
    exit;
}

if (isset($_POST['del_private']) && isset($_POST['target'])) {
    $target = escape($_POST['target'], true);
    $mysqli->query("DELETE FROM boom_private WHERE (hunter = '{$data['user_id']}' AND target = '{$target}') OR (hunter = '{$target}' AND target = '{$data['user_id']}')");
    echo function_exists('boomCode') ? boomCode(1) : json_encode(['code' => 1]);
    exit;
}

if (isset($_POST['del_post'])) {
    $postId = escape($_POST['del_post'], true);
    $log = function_exists('logDetails') ? logDetails($postId) : null;
    if (empty($log)) {
        // fallback direct query if logDetails missing
        $q = $mysqli->query("SELECT * FROM boom_chat WHERE post_id = '{$postId}' LIMIT 1");
        if ($q && $q->num_rows > 0) {
            $log = $q->fetch_assoc();
            if (!isset($log['user_id']) && isset($log['post_user'])) {
                $log['user_id'] = $log['post_user'];
            }
            if (!isset($log['post_message']) && isset($log['post_message'])) {
                // keep
            }
        }
    }
    if (empty($log)) {
        if (function_exists('boomError')) {
            boomError('no_result');
        } else {
            echo json_encode(['code' => 0, 'error' => 'no_result']);
        }
        exit;
    }
    $success = false;
    $isOwner = (isset($log['user_id']) && $log['user_id'] == $data['user_id']) || (isset($log['post_user']) && $log['post_user'] == $data['user_id']);
    if ($isOwner) {
        if (function_exists('canDeleteSelfLog')) {
            if (canDeleteSelfLog($log)) {
                $success = executeDeleteLog($log, $postId);
            }
        } else {
            // allow self-delete when function missing (common in some nulled packs)
            $success = executeDeleteLog($log, $postId);
        }
    } else {
        if (function_exists('canDeleteContent') && canDeleteContent()) {
            $success = executeDeleteLog($log, $postId);
        } elseif (function_exists('boomAllow') && isset($setting['can_content']) && boomAllow($setting['can_content'])) {
            $success = executeDeleteLog($log, $postId);
        }
    }
    if ($success) {
        echo function_exists('boomCode') ? boomCode(1) : json_encode(['code' => 1]);
    } else {
        if (function_exists('boomError')) {
            boomError('error');
        } else {
            echo json_encode(['code' => 0, 'error' => 'error']);
        }
    }
    exit;
}

function executeDeleteLog($log, $postId) {
    global $mysqli, $data;
    $roomId = $data['user_roomid'];
    $room = function_exists('roomDetails') ? roomDetails($roomId) : null;
    if (empty($room)) {
        $rq = $mysqli->query("SELECT * FROM boom_rooms WHERE room_id = '{$roomId}' LIMIT 1");
        if ($rq && $rq->num_rows > 0) {
            $room = $rq->fetch_assoc();
        }
    }
    if (empty($room)) {
        return false;
    }
    $mysqli->query("DELETE FROM boom_chat WHERE post_id = '{$postId}' AND post_roomid = '{$roomId}'");
    $deleted1 = $mysqli->affected_rows;
    $mysqli->query("DELETE FROM boom_report WHERE report_post = '{$postId}' AND report_type = '1' AND report_room = '{$roomId}'");
    $deleted2 = $mysqli->affected_rows;
    if ($deleted1 + $deleted2 == 0) {
        return false;
    }
    if (function_exists('updateStaffNotify')) {
        updateStaffNotify();
    }
    $now = time();
    $rltime = isset($room['rltime']) ? $room['rltime'] : 0;
    $expired = true;
    if (function_exists('delExpired')) {
        $expired = delExpired($rltime);
    } else {
        // simple 30s window fallback
        $expired = (time() - (int)$rltime) > 30;
    }
    if (!$expired) {
        $mysqli->query("UPDATE boom_rooms SET rldelete = CONCAT(IFNULL(rldelete,''), ',{$postId}'), rltime = '{$now}' WHERE room_id = '{$roomId}'");
    } else {
        $mysqli->query("UPDATE boom_rooms SET rldelete = '{$postId}', rltime = '{$now}' WHERE room_id = '{$roomId}'");
    }
    if (function_exists('boomConsole')) {
        $reason = isset($log['post_message']) ? strip_tags($log['post_message']) : '';
        boomConsole("delete_log", [
            "target" => isset($log['user_id']) ? $log['user_id'] : (isset($log['post_user']) ? $log['post_user'] : 0),
            "room" => $roomId,
            "reason" => $reason
        ]);
    }
    $file = isset($log['file']) ? $log['file'] : '0';
    if ($file != '0' && $file != '') {
        if (function_exists('unlinkUpload')) {
            unlinkUpload('chat', $file);
        }
    }
    return true;
}

if (function_exists('boomError')) {
    boomError('error');
} else {
    echo json_encode(['code' => 0]);
}
exit;
?>
