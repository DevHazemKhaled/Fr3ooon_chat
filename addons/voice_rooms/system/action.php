<?php
ob_start(); 
error_reporting(0);
ini_set('display_errors', 0);
$load_addons = 'voice_rooms';
require('../../../system/config_addons.php');

if(isset($_POST['vr_status']) || isset($_POST['vr_room_settings'])){
    if(!canManageAddons()){ die(); }
    global $mysqli;

    if(isset($_POST['vr_status'])){
        $status = escape($_POST['vr_status']);
        $mute   = escape(isset($_POST['vr_mute']) ? $_POST['vr_mute'] : 90);
        $kick   = escape(isset($_POST['vr_kick']) ? $_POST['vr_kick'] : 90);
        $ban    = escape(isset($_POST['vr_ban']) ? $_POST['vr_ban'] : 90);
        $req    = escape(isset($_POST['vr_request']) ? $_POST['vr_request'] : 1);
        $direct = escape(isset($_POST['vr_direct']) ? $_POST['vr_direct'] : 90);
        $rooms  = escape(isset($_POST['vr_rooms']) ? $_POST['vr_rooms'] : 'all');
        
        $custom5_val = $ban . ',' . $req . ',' . $direct;
        $mysqli->query("UPDATE boom_addons SET custom1='$status', custom2='$mute', custom3='$kick', custom4='$rooms', custom5='$custom5_val' WHERE addons='$load_addons'");
    }

    if(isset($_POST['vr_room_settings'])){
        vr_settings_table();
        $rows=json_decode($_POST['vr_room_settings'],true);
        if(!is_array($rows)){ ob_clean(); echo 0; die(); }
        foreach($rows as $row){
            $rid=(int)($row['room_id']??0);
            if($rid<1) continue;
            $enabled=((int)($row['enabled']??0)===1)?1:0;
            $appid=escape(trim((string)($row['app_id']??'')));
            $cert=escape(trim((string)($row['app_cert']??'')));
            $mysqli->query("INSERT INTO boom_voice_rooms_settings (room_id,enabled,app_id,app_cert) VALUES ('$rid','$enabled','$appid','$cert') ON DUPLICATE KEY UPDATE enabled='$enabled',app_id='$appid',app_cert='$cert'");
        }
    }
    ob_clean();
    echo 1;
    die();
}

if(!isset($mysqli) || empty($data)) { die(); }

function vr_json($code, $data = array(), $msg = ''){
    ob_clean(); 
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array('code'=>(int)$code,'data'=>$data,'message'=>$msg), JSON_UNESCAPED_UNICODE);
    die();
}

function vr_table(){
    global $mysqli;
    $mysqli->query("CREATE TABLE IF NOT EXISTS boom_voice_rooms_mic (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        room_id INT NOT NULL,
        slot TINYINT UNSIGNED NOT NULL,
        user_id INT NOT NULL,
        last_seen INT NOT NULL DEFAULT 0,
        muted TINYINT(1) NOT NULL DEFAULT 0,
        PRIMARY KEY (id), UNIQUE KEY room_slot (room_id, slot), KEY room_user (room_id, user_id), KEY last_seen (last_seen)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function vr_settings_table(){
    global $mysqli;
    $mysqli->query("CREATE TABLE IF NOT EXISTS boom_voice_rooms_settings (
        room_id INT NOT NULL,
        enabled TINYINT(1) NOT NULL DEFAULT 1,
        app_id VARCHAR(255) NOT NULL DEFAULT '',
        app_cert VARCHAR(255) NOT NULL DEFAULT '',
        PRIMARY KEY (room_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function vr_requests_table(){
    global $mysqli;
    $mysqli->query("CREATE TABLE IF NOT EXISTS boom_voice_rooms_requests_v53 (
        request_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        room_id INT NOT NULL,
        slot TINYINT UNSIGNED NOT NULL,
        user_id INT NOT NULL,
        status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
        created_at INT NOT NULL DEFAULT 0,
        decided_at INT NOT NULL DEFAULT 0,
        decided_by INT NOT NULL DEFAULT 0,
        PRIMARY KEY (request_id), KEY room_status (room_id,status), KEY room_user_status (room_id,user_id,status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function vr_permissions_table(){
    global $mysqli;
    $mysqli->query("CREATE TABLE IF NOT EXISTS boom_voice_rooms_permissions (
        room_id INT NOT NULL,
        user_id INT NOT NULL,
        allowed TINYINT(1) NOT NULL DEFAULT 1,
        granted_by INT NOT NULL DEFAULT 0,
        created_at INT NOT NULL DEFAULT 0,
        PRIMARY KEY (room_id,user_id), KEY room_id (room_id), KEY user_id (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function vr_manage(){
    global $data;
    return isset($data['user_rank']) && (int)$data['user_rank'] >= 90;
}
function vr_can_mute(){
    global $data, $settings;
    $req = (isset($settings['custom2']) && is_numeric($settings['custom2'])) ? (int)$settings['custom2'] : 90;
    return isset($data['user_rank']) && (int)$data['user_rank'] >= $req;
}
function vr_can_kick(){
    global $data, $settings;
    $req = (isset($settings['custom3']) && is_numeric($settings['custom3'])) ? (int)$settings['custom3'] : 90;
    return isset($data['user_rank']) && (int)$data['user_rank'] >= $req;
}
function vr_can_ban(){
    global $data, $settings;
    $c5 = isset($settings['custom5']) ? explode(',', $settings['custom5']) : array(90, 1, 90);
    $req = isset($c5[0]) && is_numeric($c5[0]) ? (int)$c5[0] : 90;
    return isset($data['user_rank']) && (int)$data['user_rank'] >= $req;
}
function vr_can_request(){
    global $data, $settings;
    $c5 = isset($settings['custom5']) ? explode(',', $settings['custom5']) : array(90, 1, 90);
    $req = isset($c5[1]) && is_numeric($c5[1]) ? (int)$c5[1] : 1;
    return isset($data['user_rank']) && (int)$data['user_rank'] >= $req;
}
function vr_can_direct(){
    global $data, $settings;
    $c5 = isset($settings['custom5']) ? explode(',', $settings['custom5']) : array(90, 1, 90);
    $req = isset($c5[2]) && is_numeric($c5[2]) ? (int)$c5[2] : 90;
    return isset($data['user_rank']) && (int)$data['user_rank'] >= $req;
}

// دالة حماية الهرم الإداري
function vr_can_action_against($target_uid){
    global $mysqli, $data;
    $my_rank = (int)$data['user_rank'];
    
    // المالك (رتبة 100 أو أعلى) يمكنه التحكم بالجميع
    if($my_rank >= 100) return true;
    
    $target_uid = (int)$target_uid;
    if($target_uid < 1) return true;
    
    $q = $mysqli->query("SELECT user_rank FROM boom_users WHERE user_id='$target_uid' LIMIT 1");
    if($q && $q->num_rows){
        $target_rank = (int)$q->fetch_assoc()['user_rank'];
        // لا يمكنك اتخاذ إجراء ضد شخص رتبته أكبر أو تساوي رتبتك
        if($target_rank >= $my_rank){
            return false;
        }
    }
    return true;
}

function vr_room_users($room){
    global $mysqli;
    $out=array(); $room=(int)$room;
    $q=$mysqli->query("SELECT u.user_id,u.user_name,u.user_tumb,COALESCE(p.allowed,0) AS allowed
        FROM boom_users u LEFT JOIN boom_voice_rooms_permissions p ON p.room_id='$room' AND p.user_id=u.user_id
        WHERE u.user_roomid='$room' ORDER BY u.user_name ASC LIMIT 200");
    if($q){ while($r=$q->fetch_assoc()){
        $out[]=array('user_id'=>(int)$r['user_id'],'user_name'=>$r['user_name'],'user_avatar'=>function_exists('myAvatar')?myAvatar($r['user_tumb']):'','allowed'=>(int)$r['allowed']);
    }}
    return $out;
}

function vr_room_settings($room){
    global $mysqli;
    $room=(int)$room;
    $q=$mysqli->query("SELECT enabled,app_id,app_cert FROM boom_voice_rooms_settings WHERE room_id='$room' LIMIT 1");
    if($q && $q->num_rows){ return $q->fetch_assoc(); }
    return array('enabled'=>1,'app_id'=>'','app_cert'=>'');
}

function vr_clean($room){
    global $mysqli; $old=time()-30;
    $mysqli->query("DELETE FROM boom_voice_rooms_mic WHERE room_id='".(int)$room."' AND last_seen < '$old'");
}

function vr_state($room){
    global $mysqli; vr_clean($room); $result=array();
    for($i=1;$i<=5;$i++) $result[$i]=array('slot'=>$i,'user_id'=>0,'user_name'=>'','user_avatar'=>'','muted'=>0,'mine'=>false);
    $q=$mysqli->query("SELECT m.slot,m.user_id,m.muted,u.user_name,u.user_tumb FROM boom_voice_rooms_mic m LEFT JOIN boom_users u ON u.user_id=m.user_id WHERE m.room_id='".(int)$room."' ORDER BY m.slot ASC");
    if($q){ while($r=$q->fetch_assoc()){ $slot=(int)$r['slot']; if($slot>=1&&$slot<=5){ $result[$slot]=array('slot'=>$slot,'user_id'=>(int)$r['user_id'],'user_name'=>$r['user_name']?:'عضو','user_avatar'=>function_exists('myAvatar')?myAvatar($r['user_tumb']):'','muted'=>(int)$r['muted'],'mine'=>((int)$r['user_id']===(int)$GLOBALS['data']['user_id'])); } } }
    return array_values($result);
}

vr_table();
vr_settings_table();
vr_permissions_table();
vr_requests_table();
$mysqli->query("CREATE TABLE IF NOT EXISTS boom_voice_rooms_controls (control_id INT UNSIGNED NOT NULL AUTO_INCREMENT, room_id INT NOT NULL, user_id INT NOT NULL, action VARCHAR(32) NOT NULL, created_at INT NOT NULL, PRIMARY KEY(control_id), KEY vr_ctrl_user (room_id,user_id,created_at), KEY vr_ctrl_created (created_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$room=isset($data['user_roomid'])?(int)$data['user_roomid']:0;
$settings=addonsDetails('voice_rooms');
$act=isset($_POST['vr_action'])?trim($_POST['vr_action']):'state';

if(empty($settings)||(string)@$settings['custom1']!=='1') vr_json(0,array(),'disabled');

if(vr_manage() && in_array($act,array('pending_count','pending_requests','approve_request','reject_request'),true)){
} else {
    $room_cfg=vr_room_settings($room);
    if($room<1) vr_json(0,array(),'no_room');
    if((int)@$room_cfg['enabled']!==1) vr_json(0,array(),'room_disabled');
}

if($act==='state') vr_json(1,vr_state($room));

if($act==='request_mic'){
    $slot=(int)($_POST['slot']??0);
    if($slot<1||$slot>5) vr_json(0,array(),'bad_slot');
    $uid=(int)$data['user_id'];
    
    $ban_check = $mysqli->query("SELECT allowed FROM boom_voice_rooms_permissions WHERE room_id='$room' AND user_id='$uid' LIMIT 1");
    if($ban_check && $ban_check->num_rows){
        $bc = $ban_check->fetch_assoc();
        if((int)$bc['allowed'] === 0) vr_json(0,array(),'banned_from_mic');
    }

    if(!vr_can_request()){ vr_json(0,array(),'rank_too_low'); }
    if(vr_manage()) { vr_json(0,array(),'admin_direct'); }

    $busy=$mysqli->query("SELECT user_id FROM boom_voice_rooms_mic WHERE room_id='$room' AND slot='$slot' LIMIT 1");
    if($busy&&$busy->num_rows) vr_json(0,array(),'occupied');
    $pending=$mysqli->query("SELECT request_id,slot FROM boom_voice_rooms_requests_v53 WHERE room_id='$room' AND user_id='$uid' AND status='pending' LIMIT 1");
    if($pending&&$pending->num_rows){ $pr=$pending->fetch_assoc(); vr_json(2,array('request_id'=>(int)$pr['request_id'],'slot'=>(int)$pr['slot']),'pending'); }
    
    $now=time();
    $ins=$mysqli->query("INSERT INTO boom_voice_rooms_requests_v53 (room_id,slot,user_id,status,created_at) VALUES ('$room','$slot','$uid','pending','$now')");
    if(!$ins){ vr_json(0,array(),'request_save_failed'); }
    $rid=(int)$mysqli->insert_id;
    if($rid<1){ vr_json(0,array(),'request_save_failed'); }

    if($rid > 0){
        $targets=array();
        $sq=$mysqli->query("SELECT user_id FROM boom_users WHERE user_rank >= 90 AND user_id <> '$uid'");
        if($sq){ while($su=$sq->fetch_assoc()){ $targets[]=(int)$su['user_id']; } }
        $text='🎙️ طلب صعود للمايك رقم '.$slot.' — '.$data['user_name'].' يطلب السماح بالصعود';
        foreach(array_unique($targets) as $sid){
            $hunter=(int)$uid;
            $notify_type='custom';
            $notify_date=$now;
            $source='voice_rooms';
            $sourceid=$rid;
            $rank=0; $delay=0; $reason='';
            $custom=escape($text);
            $custom2=escape((string)$slot);
            $icon='call';
            $class='vr_mic_request';
            $nd=escape((string)$rid);
            $sql="INSERT INTO boom_notification (notifier, notified, notify_type, notify_date, notify_source, notify_id, notify_rank, notify_delay, notify_reason, notify_custom, notify_custom2, notify_icon, notify_class, notify_data, notify_view) VALUES ('$hunter','$sid','$notify_type','$notify_date','$source','$sourceid', '$rank','$delay','$reason','$custom','$custom2','$icon','$class','$nd',0)";
            $mysqli->query($sql);
            $mysqli->query("UPDATE boom_users SET naction = naction + 1 WHERE user_id='$sid'");
            if(function_exists('redisUpdateNotify')){ redisUpdateNotify($sid); }
        }
    }
    vr_json(1,array('request_id'=>$rid,'slot'=>$slot),'requested');
}

if($act==='pending_count'){
    if(!vr_manage()) vr_json(0,array('count'=>0),'denied');
    $count=0;
    $q=$mysqli->query("SELECT COUNT(*) AS total FROM boom_voice_rooms_requests_v53 WHERE status='pending'");
    if($q){ $row=$q->fetch_assoc(); $count=(int)$row['total']; }
    vr_json(1,array('count'=>$count),'pending_count');
}
if($act==='pending_requests'){
    if(!vr_manage()) vr_json(0,array(),'denied');
    $list=array();
    $q=$mysqli->query("SELECT r.request_id,r.room_id,r.slot,r.user_id,r.created_at,u.user_name,u.user_tumb FROM boom_voice_rooms_requests_v53 r INNER JOIN boom_users u ON u.user_id=r.user_id WHERE r.status='pending' ORDER BY r.created_at ASC LIMIT 50");
    if($q){ while($r=$q->fetch_assoc()){
        $list[]=array('request_id'=>(int)$r['request_id'],'room_id'=>(int)$r['room_id'],'slot'=>(int)$r['slot'],'user_id'=>(int)$r['user_id'],'user_name'=>$r['user_name'],'user_avatar'=>function_exists('myAvatar')?myAvatar($r['user_tumb']):'','created_at'=>(int)$r['created_at']);
    }}
    vr_json(1,$list);
}
if($act==='approve_request'){
    if(!vr_manage()) vr_json(0,array(),'denied');
    $rid=(int)($_POST['request_id']??0); if($rid<1) vr_json(0,array(),'bad_request');
    $q=$mysqli->query("SELECT r.request_id,r.room_id,r.slot,r.user_id FROM boom_voice_rooms_requests_v53 r INNER JOIN boom_users u ON u.user_id=r.user_id WHERE r.request_id='$rid' AND r.status='pending' LIMIT 1");
    if(!$q||!$q->num_rows) vr_json(0,array(),'request_not_found');
    $r=$q->fetch_assoc(); $target_room=(int)$r['room_id']; $slot=(int)$r['slot']; $uid=(int)$r['user_id'];
    $uq=$mysqli->query("SELECT user_id FROM boom_users WHERE user_id='$uid' AND user_roomid='$target_room' LIMIT 1");
    if(!$uq||!$uq->num_rows){ $mysqli->query("UPDATE boom_voice_rooms_requests_v53 SET status='rejected',decided_at='".time()."',decided_by='".(int)$data['user_id']."' WHERE request_id='$rid' AND status='pending'"); vr_json(0,array(),'user_not_in_room'); }
    vr_clean($target_room);
    $busy=$mysqli->query("SELECT user_id FROM boom_voice_rooms_mic WHERE room_id='$target_room' AND slot='$slot' LIMIT 1");
    if($busy&&$busy->num_rows){ vr_json(0,array(),'occupied'); }
    $mysqli->query("DELETE FROM boom_voice_rooms_mic WHERE room_id='$target_room' AND user_id='$uid'");
    $ok=$mysqli->query("INSERT INTO boom_voice_rooms_mic (room_id,slot,user_id,last_seen,muted) VALUES ('$target_room','$slot','$uid','".time()."',0)");
    if(!$ok) vr_json(0,array(),'db_error');
    $mysqli->query("UPDATE boom_voice_rooms_requests_v53 SET status='approved',decided_at='".time()."',decided_by='".(int)$data['user_id']."' WHERE request_id='$rid' AND status='pending'");
    vr_json(1,array('slot'=>$slot,'user_id'=>$uid,'room_id'=>$target_room,'state'=>vr_state($target_room)),'approved');
}
if($act==='reject_request'){
    if(!vr_manage()) vr_json(0,array(),'denied');
    $rid=(int)($_POST['request_id']??0); if($rid<1) vr_json(0,array(),'bad_request');
    $mysqli->query("UPDATE boom_voice_rooms_requests_v53 SET status='rejected',decided_at='".time()."',decided_by='".(int)$data['user_id']."' WHERE request_id='$rid' AND status='pending'");
    if($mysqli->affected_rows<1) vr_json(0,array(),'request_not_found');
    vr_json(1,array('request_id'=>$rid),'rejected');
}
if($act==='request_status'){
    $uid=(int)$data['user_id'];
    $since=max(0,(int)($_POST['since']??0));
    $q=$mysqli->query("SELECT request_id,slot,status,decided_at FROM boom_voice_rooms_requests_v53 WHERE room_id='$room' AND user_id='$uid' AND status IN ('approved','rejected') AND decided_at >= '$since' ORDER BY decided_at DESC,request_id DESC LIMIT 1");
    if(!$q||!$q->num_rows) vr_json(0,array(),'none');
    $r=$q->fetch_assoc();
    if($r['status']==='approved') vr_json(1,array('request_id'=>(int)$r['request_id'],'slot'=>(int)$r['slot']),'approved');
    vr_json(2,array('request_id'=>(int)$r['request_id'],'slot'=>(int)$r['slot']),'rejected');
}

if($act==='heartbeat'){ $mysqli->query("UPDATE boom_voice_rooms_mic SET last_seen='".time()."' WHERE room_id='$room' AND user_id='".(int)$data['user_id']."'"); vr_json(1,vr_state($room)); }
if($act==='leave'){ $mysqli->query("DELETE FROM boom_voice_rooms_mic WHERE room_id='$room' AND user_id='".(int)$data['user_id']."'"); $mysqli->query("DELETE FROM boom_voice_rooms_requests_v53 WHERE room_id='$room' AND user_id='".(int)$data['user_id']."' AND status='pending'"); vr_json(1,vr_state($room)); }
if($act==='mic_control'){
    $uid=(int)$data['user_id'];
    $since=max(0,(int)($_POST['since']??0));
    $q=$mysqli->query("SELECT control_id,action,created_at FROM boom_voice_rooms_controls WHERE room_id='$room' AND user_id='$uid' AND created_at >= '$since' ORDER BY control_id DESC LIMIT 1");
    if(!$q||!$q->num_rows) vr_json(0,array(),'none');
    $r=$q->fetch_assoc();
    vr_json(1,array('control_id'=>(int)$r['control_id'],'action'=>$r['action'],'created_at'=>(int)$r['created_at']),'control');
}

if($act==='mute_slot'){
    if(!vr_can_mute()) vr_json(0,array(),'denied');
    $slot=(int)($_POST['slot']??0); if($slot<1||$slot>5) vr_json(0,array(),'bad_slot');
    $q=$mysqli->query("SELECT user_id,muted FROM boom_voice_rooms_mic WHERE room_id='$room' AND slot='$slot' LIMIT 1");
    if(!$q||!$q->num_rows) vr_json(0,array(),'empty_slot');
    $r=$q->fetch_assoc(); $target=(int)$r['user_id'];
    
    // التحقق من الهرم الإداري
    if(!vr_can_action_against($target)) vr_json(0,array(),'rank_protect');
    
    $newMuted=((int)$r['muted']===1)?0:1;
    $mysqli->query("UPDATE boom_voice_rooms_mic SET muted='$newMuted', last_seen='".time()."' WHERE room_id='$room' AND slot='$slot'");
    $now=time(); $ctrl=$newMuted?'mute_mic':'unmute_mic';
    $mysqli->query("INSERT INTO boom_voice_rooms_controls (room_id,user_id,action,created_at) VALUES ('$room','$target','$ctrl','$now')");
    vr_json(1,vr_state($room),$newMuted?'muted':'unmuted');
}

if($act==='kick_slot'){
    if(!vr_can_kick()) vr_json(0,array(),'denied');
    $slot=(int)($_POST['slot']??0); if($slot<1||$slot>5) vr_json(0,array(),'bad_slot');
    $q=$mysqli->query("SELECT user_id FROM boom_voice_rooms_mic WHERE room_id='$room' AND slot='$slot' LIMIT 1");
    if($q&&$q->num_rows){
        $target=(int)$q->fetch_assoc()['user_id'];
        
        // التحقق من الهرم الإداري
        if(!vr_can_action_against($target)) vr_json(0,array(),'rank_protect');
        
        $mysqli->query("DELETE FROM boom_voice_rooms_mic WHERE room_id='$room' AND slot='$slot'");
        $now=time();
        $mysqli->query("INSERT INTO boom_voice_rooms_controls (room_id,user_id,action,created_at) VALUES ('$room','$target','kick_mic','$now')");
    }
    vr_json(1,vr_state($room),'kicked');
}

if($act==='ban_mic'){
    if(!vr_can_ban()) vr_json(0,array(),'denied');
    $target = (int)($_POST['user_id']??0);
    $slot = (int)($_POST['slot']??0);
    if($target<1) vr_json(0,array(),'bad_user');
    
    // التحقق من الهرم الإداري
    if(!vr_can_action_against($target)) vr_json(0,array(),'rank_protect');
    
    $by = (int)$data['user_id'];
    $now = time();
    
    if($slot > 0){
        $mysqli->query("DELETE FROM boom_voice_rooms_mic WHERE room_id='$room' AND slot='$slot'");
        $mysqli->query("INSERT INTO boom_voice_rooms_controls (room_id,user_id,action,created_at) VALUES ('$room','$target','kick_mic','$now')");
    } else {
        $mysqli->query("DELETE FROM boom_voice_rooms_mic WHERE room_id='$room' AND user_id='$target'");
    }
    
    $mysqli->query("INSERT INTO boom_voice_rooms_permissions (room_id,user_id,allowed,granted_by,created_at) VALUES ('$room','$target',0,'$by','$now') ON DUPLICATE KEY UPDATE allowed=0, granted_by='$by', created_at='$now'");
    $mysqli->query("DELETE FROM boom_voice_rooms_requests_v53 WHERE room_id='$room' AND user_id='$target'");
    
    vr_json(1,vr_state($room),'banned');
}

if($act==='join_channel'){
    $appid=trim((string)@$room_cfg['app_id']); $cert=trim((string)@$room_cfg['app_cert']); if($appid===''||$cert==='') vr_json(0,array(),'missing_agora_settings');
    require_once('../../../system/agora/src/RtcTokenBuilder.php'); $channel='cody_voice_room_'.$room; $expire=time()+3600; $uid=(int)$data['user_id'];
    $token=RtcTokenBuilder::buildTokenWithUid($appid,$cert,$channel,$uid,RtcTokenBuilder::RolePublisher,$expire); if(empty($token)) vr_json(0,array(),'token_error');
    vr_json(1,array('appid'=>$appid,'channel'=>$channel,'token'=>$token,'uid'=>$uid,'state'=>vr_state($room)));
}

if($act==='join_slot'){
    $slot=(int)($_POST['slot']??0); if($slot<1||$slot>5) vr_json(0,array(),'bad_slot'); vr_clean($room); $uid=(int)$data['user_id'];
    
    $ban_check = $mysqli->query("SELECT allowed FROM boom_voice_rooms_permissions WHERE room_id='$room' AND user_id='$uid' LIMIT 1");
    if($ban_check && $ban_check->num_rows){
        $bc = $ban_check->fetch_assoc();
        if((int)$bc['allowed'] === 0) vr_json(0,array(),'banned_from_mic');
    }

    if(!vr_can_direct()) vr_json(0,array(),'not_allowed');
    $mine=$mysqli->query("SELECT slot FROM boom_voice_rooms_mic WHERE room_id='$room' AND user_id='$uid' LIMIT 1");
    if($mine&&$mine->num_rows>0){ $m=$mine->fetch_assoc(); if((int)$m['slot']!==$slot) vr_json(2,array('slot'=>(int)$m['slot'],'state'=>vr_state($room)),'already_on_mic'); $mysqli->query("UPDATE boom_voice_rooms_mic SET last_seen='".time()."' WHERE room_id='$room' AND user_id='$uid'"); }
    else { $ok=$mysqli->query("INSERT INTO boom_voice_rooms_mic (room_id,slot,user_id,last_seen,muted) VALUES ('$room','$slot','$uid','".time()."',0)"); if(!$ok){ $exists=$mysqli->query("SELECT user_id FROM boom_voice_rooms_mic WHERE room_id='$room' AND slot='$slot' LIMIT 1"); if($exists&&$exists->num_rows>0) vr_json(2,array('state'=>vr_state($room)),'occupied'); vr_json(0,array(),'db_error'); } }
    $appid=trim((string)@$room_cfg['app_id']); $cert=trim((string)@$room_cfg['app_cert']);
    if($appid===''||$cert===''){ $mysqli->query("DELETE FROM boom_voice_rooms_mic WHERE room_id='$room' AND user_id='$uid'"); vr_json(0,array(),'missing_agora_settings'); }
    require_once('../../../system/agora/src/RtcTokenBuilder.php'); $channel='cody_voice_room_'.$room; $token=RtcTokenBuilder::buildTokenWithUid($appid,$cert,$channel,$uid,RtcTokenBuilder::RolePublisher,time()+3600);
    if(empty($token)){ $mysqli->query("DELETE FROM boom_voice_rooms_mic WHERE room_id='$room' AND user_id='$uid'"); vr_json(0,array(),'token_error'); }
    vr_json(1,array('slot'=>$slot,'appid'=>$appid,'channel'=>$channel,'token'=>$token,'uid'=>$uid,'state'=>vr_state($room)));
}
if($act==='mute_state'){
    $uid=(int)$data['user_id'];
    $muted=(isset($_POST['muted'])&&(int)$_POST['muted']===1)?1:0;
    if(!$muted){
        $cq=$mysqli->query("SELECT action FROM boom_voice_rooms_controls WHERE room_id='$room' AND user_id='$uid' ORDER BY control_id DESC LIMIT 1");
        if($cq && $cq->num_rows){
            $last=$cq->fetch_assoc();
            if(isset($last['action']) && $last['action']==='mute_mic'){
                vr_json(2,vr_state($room),'admin_muted');
            }
        }
    }
    $mysqli->query("UPDATE boom_voice_rooms_mic SET muted='$muted', last_seen='".time()."' WHERE room_id='$room' AND user_id='$uid'");
    vr_json(1,vr_state($room));
}
if($act==='banned_list'){
    if(!vr_manage() && !vr_can_ban()) vr_json(0,array(),'denied');
    $list=array();
    $q=$mysqli->query("SELECT p.user_id, u.user_name, u.user_tumb FROM boom_voice_rooms_permissions p INNER JOIN boom_users u ON u.user_id=p.user_id WHERE p.room_id='$room' AND p.allowed=0 ORDER BY p.created_at DESC LIMIT 100");
    if($q){ while($r=$q->fetch_assoc()){
        $list[]=array('user_id'=>(int)$r['user_id'],'user_name'=>$r['user_name'],'user_avatar'=>function_exists('myAvatar')?myAvatar($r['user_tumb']):'');
    }}
    vr_json(1,$list);
}
if($act==='unban_mic'){
    if(!vr_can_ban()) vr_json(0,array(),'denied');
    $target=(int)($_POST['user_id']??0); if($target<1) vr_json(0,array(),'bad_user');
    
    // التحقق من الهرم الإداري (اختياري لفك الحظر، لكن يُفضل)
    if(!vr_can_action_against($target)) vr_json(0,array(),'rank_protect');

    $mysqli->query("DELETE FROM boom_voice_rooms_permissions WHERE room_id='$room' AND user_id='$target' AND allowed=0");
    vr_json(1,array(),'unbanned');
}
vr_json(0,array(),'unknown');
?>
