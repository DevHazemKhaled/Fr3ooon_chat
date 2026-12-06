<?php
// InfinityFree-friendly command handler (includes /clearcache, /clear, etc.)
$config_paths = [
    __DIR__ . '/../system/config_session.php',
    __DIR__ . '/../system/config.php',
    __DIR__ . '/../system/config_chat.php',
];
foreach ($config_paths as $cfg) {
    if (file_exists($cfg)) {
        require_once $cfg;
        break;
    }
}

if (!function_exists('boomLogged') || (function_exists('mainBlocked') && mainBlocked())) {
    if (function_exists('boomCode')) {
        echo boomCode(99);
    }
    die();
}

if (function_exists('session_write_close')) {
    @session_write_close();
}

if (!isset($_POST['content'])) {
    echo function_exists('boomCode') ? boomCode(99) : json_encode(['code' => 99]);
    die();
}

$max = isset($setting['max_main']) ? $setting['max_main'] : 500;
if (function_exists('isTooLong') && isTooLong($_POST['content'], $max)) {
    echo function_exists('boomCode') ? boomCode(99) : json_encode(['code' => 99]);
    die();
}

$content = function_exists('escape') ? escape($_POST['content']) : htmlspecialchars($_POST['content'], ENT_QUOTES);
if (function_exists('wordFilter')) {
    $content = wordFilter($content, 1);
}
if (function_exists('textFilter')) {
    $content = textFilter($content);
}
$command = explode(' ', trim($content));

if ((empty($content) && $content !== '0') || (function_exists('inRoom') && !inRoom())) {
    echo function_exists('boomError') ? boomError('error') : json_encode(['code' => 0]);
    die();
}

if (substr($command[0], 0, 1) !== '/') {
    echo function_exists('boomError') ? boomError('invalid_command') : json_encode(['code' => 0, 'error' => 'invalid_command']);
    die();
}

// /topic
if ($command[0] == '/topic' && function_exists('canTopic') && canTopic()) {
    $topic = function_exists('trimCommand') ? trimCommand($content, '/topic') : trim(substr($content, 6));
    if (function_exists('changeTopic')) {
        changeTopic($topic);
    }
    $room = function_exists('roomDetails') ? roomDetails($data['user_roomid']) : null;
    if (!empty($room) && function_exists('boomActionArgs') && function_exists('getTopic')) {
        echo boomActionArgs('appendTopic', array(getTopic($room)));
    } else {
        echo function_exists('boomError') ? boomError('error') : json_encode(['code' => 0]);
    }
    die();
}

// /console
if ($command[0] == '/console' && function_exists('isStaff') && isStaff($data)) {
    echo function_exists('boomAction') ? boomAction('getConsole') : json_encode(['code' => 1, 'action' => 'getConsole']);
    die();
}

// /monitor
if ($command[0] == '/monitor') {
    echo function_exists('boomAction') ? boomAction('getMonitor') : json_encode(['code' => 1, 'action' => 'getMonitor']);
    die();
}

// /clean (UI clear only)
if ($command[0] == '/clean') {
    echo function_exists('boomClear') ? boomClear('chat_logs_container') : json_encode(['code' => 1]);
    die();
}

// /clear room
if ($command[0] == '/clear' && function_exists('canClearRoom') && canClearRoom()) {
    if (function_exists('clearRoom')) {
        clearRoom($data['user_roomid']);
    }
    echo function_exists('boomCode') ? boomCode(99) : json_encode(['code' => 99]);
    die();
}

// /logout user
if ($command[0] == '/logout' && function_exists('boomAllow') && boomAllow(100)) {
    $u = function_exists('trimCommand') ? trimCommand($content, '/logout') : trim(substr($content, 7));
    $user = function_exists('userNameDetails') ? userNameDetails($u) : null;
    if (!empty($user) && function_exists('canEditUser') && canEditUser($user, 100)) {
        if (function_exists('updateUserSession')) {
            updateUserSession($user);
        }
        echo function_exists('boomSuccess') ? boomSuccess('action_complete') : json_encode(['code' => 1]);
        die();
    }
    echo function_exists('boomError') ? boomError('invalid_command') : json_encode(['code' => 0]);
    die();
}

// /clearcache  ★ main fix
if ($command[0] == '/clearcache' && function_exists('boomAllow') && boomAllow(100)) {
    if (function_exists('boomCacheUpdate')) {
        boomCacheUpdate();
    } else {
        // fallback: bump cache version files / redis if available
        if (function_exists('redisUpdateAll')) {
            @redisUpdateAll();
        }
        // touch a cache version file if exists
        $cv = __DIR__ . '/../system/cache_version.php';
        if (is_dir(dirname($cv))) {
            @file_put_contents($cv, '<?php $boom_cache = ' . time() . ';');
        }
        // also try updating setting if table exists
        if (isset($mysqli) && $mysqli) {
            @$mysqli->query("UPDATE boom_setting SET bbfv = '" . time() . "' WHERE id = 1");
        }
    }
    echo function_exists('boomSuccess') ? boomSuccess('action_complete') : json_encode(['code' => 1, 'msg' => 'action_complete']);
    die();
}

echo function_exists('boomError') ? boomError('invalid_command') : json_encode(['code' => 0, 'error' => 'invalid_command']);
die();
