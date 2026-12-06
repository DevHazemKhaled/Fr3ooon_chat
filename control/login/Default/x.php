<?php
/* ============================================================
   🏆 إدارة أساطير شات الفراعنة - نسخة قسمين
   الملف: x.php
   🔥 يستخدم boom_ مباشرة بدون الاعتماد على BOOM_PREFIX
   ============================================================ */

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

/* ============================================================
   📂 تحميل database.php - بحث متعدد
   ============================================================ */
$found_db = false;
$search_paths = [
    __DIR__ . '/system/database.php',
    __DIR__ . '/../system/database.php',
    __DIR__ . '/../../system/database.php',
    __DIR__ . '/../../../system/database.php',
    __DIR__ . '/../../../../system/database.php',
    __DIR__ . '/../../../../../system/database.php',
    $_SERVER['DOCUMENT_ROOT'] . '/system/database.php',
    $_SERVER['DOCUMENT_ROOT'] . '/../system/database.php',
];

foreach($search_paths as $p) {
    if(file_exists($p)) {
        require_once($p);
        $found_db = true;
        break;
    }
}

if(!$found_db) {
    http_response_code(500);
    die('<div style="padding:20px; background:#2a0a0a; color:#ff6b6b; border:2px solid #ff0000; font-family:monospace; direction:rtl; margin:20px; border-radius:10px; line-height:1.8;">
        ⚠️ <b>لم يتم العثور على database.php</b><br><br>
        المسارات المفحوصة:<br>
        <ul style="text-align:left; direction:ltr;">' 
        . implode('', array_map(function($p){ return '<li>' . htmlspecialchars($p) . '</li>'; }, $search_paths)) 
        . '</ul>
    </div>');
}

/* ============================================================
   🔧 تعريفات آمنة
   ============================================================ */
if(!defined('BOOM_DOMAIN')) {
    define('BOOM_DOMAIN', 'https://el-fara3na.cc.cd/');
}

/* ============================================================
   🔥 اسم الجدول - ثابت مباشرة
   ============================================================ */
define('X_USERS_TABLE', 'boom_users');

/* ============================================================
   📂 ملفات العمل
   ============================================================ */
$hero_json_path = __DIR__ . '/hero.json';

/* ============================================================
   🔐 كلمة المرور
   ============================================================ */
$ADMIN_PASSWORD = 'x.php';

/* ============================================================
   🛡️ الجلسة
   ============================================================ */
if(session_status() === PHP_SESSION_NONE) {
    @session_start();
}

/* تسجيل الخروج */
if(isset($_GET['logout'])) {
    unset($_SESSION['x_auth']);
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

/* تسجيل الدخول */
$login_error = '';
if(isset($_POST['pass'])) {
    if($_POST['pass'] === $ADMIN_PASSWORD) {
        $_SESSION['x_auth'] = true;
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    } else {
        $login_error = 'كلمة المرور غير صحيحة';
    }
}

$is_authed = isset($_SESSION['x_auth']) && $_SESSION['x_auth'] === true;

/* ============================================================
   📖 قراءة hero.json
   ============================================================ */
$current_heroes = [];
if(file_exists($hero_json_path)) {
    $raw = @file_get_contents($hero_json_path);
    if($raw !== false && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if(is_array($decoded)) $current_heroes = $decoded;
    }
}

/* ============================================================
   💾 معالجة العمليات (حفظ / حذف / إضافة)
   ============================================================ */
$save_msg = '';
$save_type = 'success';

if($is_authed && $_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ➕ إضافة عضو يدوياً */
    if(isset($_POST['action']) && $_POST['action'] === 'add_manual') {
        $new_name = trim(strip_tags($_POST['new_name'] ?? ''));
        $new_img  = trim($_POST['new_image'] ?? '');
        $new_rank = trim(strip_tags($_POST['new_rank'] ?? ''));
        $new_desc = trim(strip_tags($_POST['new_desc'] ?? ''));

        if($new_name === '') {
            $save_msg = '❌ اسم العضو مطلوب';
            $save_type = 'error';
        } else {
            if($new_img === '') {
                $new_img = BOOM_DOMAIN . 'avatar/default_images/avatar/default_avatar.png';
            }
            $current_heroes[] = [
                'user_id'     => 0,
                'name'        => $new_name,
                'image'       => $new_img,
                'rank'        => $new_rank,
                'description' => $new_desc,
                'enabled'     => true
            ];
            $json = json_encode($current_heroes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
            if($json !== false && @file_put_contents($hero_json_path, $json) !== false) {
                $save_msg = '✅ تمت إضافة "' . htmlspecialchars($new_name) . '" بنجاح';
            } else {
                $save_msg = '❌ فشل حفظ الملف! تحقق من صلاحيات hero.json';
                $save_type = 'error';
            }
        }
    }

    /* 🗑️ حذف أسطورة */
    if(isset($_POST['action']) && $_POST['action'] === 'delete') {
        $idx = intval($_POST['delete_index'] ?? -1);
        if(isset($current_heroes[$idx])) {
            $removed = $current_heroes[$idx]['name'] ?? 'بدون اسم';
            array_splice($current_heroes, $idx, 1);
            $current_heroes = array_values($current_heroes);
            $json = json_encode($current_heroes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
            if($json !== false && @file_put_contents($hero_json_path, $json) !== false) {
                $save_msg = '🗑️ تم حذف "' . htmlspecialchars($removed) . '"';
            } else {
                $save_msg = '❌ فشل الحذف';
                $save_type = 'error';
            }
        }
    }

    /* ✏️ تعديل أسطورة */
    if(isset($_POST['action']) && $_POST['action'] === 'edit') {
        $idx = intval($_POST['edit_index'] ?? -1);
        if(isset($current_heroes[$idx])) {
            $current_heroes[$idx]['name']        = trim(strip_tags($_POST['edit_name'] ?? ''));
            $current_heroes[$idx]['image']       = trim($_POST['edit_image'] ?? '');
            $current_heroes[$idx]['rank']        = trim(strip_tags($_POST['edit_rank'] ?? ''));
            $current_heroes[$idx]['description'] = trim(strip_tags($_POST['edit_desc'] ?? ''));
            
            if($current_heroes[$idx]['image'] === '') {
                $current_heroes[$idx]['image'] = BOOM_DOMAIN . 'avatar/default_images/avatar/default_avatar.png';
            }
            
            $json = json_encode($current_heroes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
            if($json !== false && @file_put_contents($hero_json_path, $json) !== false) {
                $save_msg = '✏️ تم تعديل "' . htmlspecialchars($current_heroes[$idx]['name']) . '"';
            } else {
                $save_msg = '❌ فشل التعديل';
                $save_type = 'error';
            }
        }
    }

    /* 💾 حفظ المختارين من قاعدة البيانات */
    if(isset($_POST['action']) && $_POST['action'] === 'save_from_db') {
        $selected = isset($_POST['selected']) && is_array($_POST['selected']) ? $_POST['selected'] : [];
        
        foreach($selected as $uid_str => $data) {
            $uid = intval($uid_str);
            if($uid <= 0) continue;
            if(!is_array($data)) continue;
            
            $name = trim(strip_tags($data['name'] ?? ''));
            if($name === '') continue;
            
            $new_hero = [
                'user_id'     => $uid,
                'name'        => $name,
                'image'       => trim($data['image'] ?? ''),
                'rank'        => trim(strip_tags($data['rank'] ?? '')),
                'description' => trim(strip_tags($data['description'] ?? '')),
                'enabled'     => true
            ];
            
            $found_idx = -1;
            foreach($current_heroes as $k => $h) {
                if(isset($h['user_id']) && intval($h['user_id']) === $uid) {
                    $found_idx = $k;
                    break;
                }
            }
            
            if($found_idx >= 0) {
                $current_heroes[$found_idx] = $new_hero;
            } else {
                $current_heroes[] = $new_hero;
            }
        }
        
        $json = json_encode($current_heroes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        if($json !== false && @file_put_contents($hero_json_path, $json) !== false) {
            $save_msg = '💾 تم حفظ ' . count($selected) . ' أسطورة من قاعدة البيانات';
        } else {
            $save_msg = '❌ فشل الحفظ';
            $save_type = 'error';
        }
    }

    /* إعادة القراءة بعد العمليات */
    if(file_exists($hero_json_path)) {
        $raw = @file_get_contents($hero_json_path);
        if($raw !== false) {
            $decoded = json_decode($raw, true);
            if(is_array($decoded)) $current_heroes = $decoded;
        }
    }
}

/* ============================================================
   🗄️ الاتصال بقاعدة البيانات
   🔥 يستخدم boom_ مباشرة — لا يعتمد على BOOM_PREFIX
   ============================================================ */
$members = [];
$db_error = '';
$db_info = '';

if($is_authed) {
    if(!class_exists('mysqli')) {
        $db_error = 'إضافة mysqli غير مفعّلة على السيرفر';
    } elseif(!defined('BOOM_DHOST') || !defined('BOOM_DUSER') || !defined('BOOM_DNAME')) {
        $db_error = 'إعدادات قاعدة البيانات غير كاملة في database.php';
    } else {
        $conn = @new mysqli(BOOM_DHOST, BOOM_DUSER, BOOM_DPASS, BOOM_DNAME);
        
        if($conn->connect_errno) {
            $db_error = 'فشل الاتصال: ' . $conn->connect_error;
        } else {
            @$conn->set_charset("utf8mb4");
            
            /* 🔥 اسم الجدول ثابت مباشرة */
            $table = X_USERS_TABLE;
            
            $check = $conn->query("SHOW TABLES LIKE '$table'");
            if(!$check || $check->num_rows === 0) {
                $db_error = "⚠️ الجدول <b>$table</b> غير موجود في قاعدة البيانات";
            } else {
                $db_info = "✅ متصل بقاعدة البيانات | الجدول: <code>$table</code>";
                
                $search = isset($_GET['s']) ? trim($_GET['s']) : '';
                $rank_filter = isset($_GET['rank']) ? intval($_GET['rank']) : -1;
                
                $conditions = [];
                if($search !== '') {
                    $search_safe = $conn->real_escape_string($search);
                    $conditions[] = "user_name LIKE '%$search_safe%'";
                }
                if($rank_filter >= 0) {
                    $conditions[] = "user_rank = $rank_filter";
                }
                
                $where = count($conditions) > 0 ? "WHERE " . implode(' AND ', $conditions) : "";
                $limit = 100;
                
                $sql = "SELECT user_id, user_name, user_rank, user_tumb 
                        FROM `$table` 
                        $where 
                        ORDER BY user_rank DESC, user_id DESC 
                        LIMIT $limit";
                
                $result = $conn->query($sql);
                if($result) {
                    while($row = $result->fetch_assoc()) {
                        $members[] = $row;
                    }
                    $result->free();
                } else {
                    $db_error = 'خطأ في الاستعلام: ' . $conn->error;
                }
            }
            $conn->close();
        }
    }
}

/* ============================================================
   🖼️ دوال مساعدة
   ============================================================ */
function avatarUrl($thumb) {
    if(empty($thumb)) return BOOM_DOMAIN . 'avatar/default_images/avatar/default_avatar.png';
    if(strpos($thumb, 'default') !== false) return BOOM_DOMAIN . 'avatar/default_images/avatar/' . $thumb;
    return BOOM_DOMAIN . 'avatar/' . $thumb;
}

function rankName($rank) {
    $ranks = [
        0=>'زائر', 1=>'عضو', 20=>'عضو مشارك', 21=>'عضو نشيط',
        30=>'عضو فضي', 40=>'عضو ذهبي', 50=>'عضو ماسي', 60=>'عضو ملكي',
        66=>'Premuim', 69=>'بوت',
        71=>'Support 90', 72=>'Support 91', 73=>'Support 92', 74=>'Support 93', 75=>'Support 94',
        77=>'Moderator', 78=>'Director', 80=>'Admin', 81=>'Super Admin',
        83=>'Owner', 85=>'Owner VIP', 90=>'صاحب الموقع',
        95=>'Fr3on', 99=>'Developer spider', 100=>'Developer', 999=>'لا أحد'
    ];
    return isset($ranks[$rank]) ? $ranks[$rank] : 'رتبة ' . $rank;
}

$heroes_by_uid = [];
foreach($current_heroes as $h) {
    if(isset($h['user_id']) && $h['user_id'] > 0) {
        $heroes_by_uid[intval($h['user_id'])] = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🏆 إدارة أساطير شات الفراعنة</title>
<style>
:root {
    --gold: #d4af37;
    --gold-light: #f5d76e;
    --gold-dark: #a67c00;
    --black: #0a0a0a;
    --black-2: #141414;
    --black-3: #1e1e1e;
    --black-4: #262626;
    --text-soft: #f0e6d2;
}
* { box-sizing: border-box; }
body {
    margin: 0; padding: 0;
    font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
    background: linear-gradient(135deg, var(--black) 0%, var(--black-3) 100%);
    color: var(--text-soft);
    min-height: 100vh;
    direction: rtl;
}
.container { max-width: 1600px; margin: 0 auto; padding: 15px; }

.header {
    display: flex; align-items: center; justify-content: space-between;
    background: linear-gradient(135deg, var(--black-2) 0%, var(--black) 100%);
    border: 2px solid var(--gold); border-radius: 15px;
    padding: 18px 25px; margin-bottom: 20px;
    box-shadow: 0 0 25px rgba(212, 175, 55, 0.35);
    flex-wrap: wrap; gap: 15px;
}
.header h1 { margin: 0; color: var(--gold); font-size: 22px; text-shadow: 0 0 15px rgba(212, 175, 55, 0.6); }
.header .subtitle { color: var(--text-soft); font-size: 12px; opacity: 0.7; margin-top: 4px; }

.btn {
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
    color: var(--black); padding: 9px 18px; border: none; border-radius: 8px;
    font-weight: bold; cursor: pointer; text-decoration: none;
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 13px; transition: all 0.3s ease;
    box-shadow: 0 3px 10px rgba(212, 175, 55, 0.4);
    font-family: inherit;
}
.btn:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(212, 175, 55, 0.7); }
.btn-outline { background: transparent; color: var(--gold); border: 2px solid var(--gold); box-shadow: none; }
.btn-outline:hover { background: rgba(212, 175, 55, 0.15); }
.btn-danger { background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); color: white; box-shadow: 0 3px 10px rgba(239,68,68,0.4); }
.btn-success { background: linear-gradient(135deg, #22c55e 0%, #15803d 100%); color: white; box-shadow: 0 3px 10px rgba(34,197,94,0.4); }
.btn-sm { padding: 6px 12px; font-size: 12px; }

.login_screen {
    max-width: 400px; margin: 100px auto;
    background: linear-gradient(135deg, var(--black-2) 0%, var(--black) 100%);
    border: 2px solid var(--gold); border-radius: 20px;
    padding: 40px; box-shadow: 0 0 30px rgba(212, 175, 55, 0.4); text-align: center;
}
.login_screen h2 { color: var(--gold); margin-top: 0; font-size: 24px; }
.login_screen input[type="password"] {
    width: 100%; padding: 12px 15px; background: var(--black-4);
    border: 1px solid var(--gold-dark); border-radius: 8px;
    color: var(--gold-light); font-size: 15px; margin: 15px 0;
    direction: ltr; text-align: center; font-family: inherit;
}
.login_screen input[type="password"]:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 8px rgba(212, 175, 55, 0.5); }

.success_msg, .error_msg {
    padding: 12px 18px; border-radius: 8px; margin-bottom: 15px;
    font-size: 14px; line-height: 1.7;
}
.success_msg { background: rgba(74, 222, 128, 0.15); color: #86efac; border: 1px solid #166534; }
.error_msg { background: rgba(239, 68, 68, 0.15); color: #fca5a5; border: 1px solid #7f1d1d; }
.info_msg { background: rgba(212, 175, 55, 0.12); color: var(--gold-light); border: 1px solid var(--gold-dark); padding: 10px 15px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; }

.main_layout {
    display: grid;
    grid-template-columns: 380px 1fr;
    gap: 20px;
    align-items: start;
}

@media (max-width: 1024px) {
    .main_layout { grid-template-columns: 1fr; }
}

.side_panel {
    background: linear-gradient(135deg, var(--black-2) 0%, var(--black) 100%);
    border: 2px solid var(--gold);
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
    position: sticky;
    top: 20px;
}
.side_panel h2 {
    color: var(--gold);
    margin: 0 0 15px 0;
    font-size: 18px;
    border-bottom: 1px solid rgba(212, 175, 55, 0.3);
    padding-bottom: 10px;
}
.side_panel .form-group { margin-bottom: 12px; }
.side_panel label {
    display: block;
    color: var(--gold-light);
    font-size: 12px;
    margin-bottom: 5px;
    font-weight: bold;
}
.side_panel input, .side_panel textarea {
    width: 100%;
    padding: 9px 12px;
    background: var(--black-4);
    border: 1px solid rgba(212, 175, 55, 0.3);
    border-radius: 6px;
    color: var(--text-soft);
    font-size: 13px;
    font-family: inherit;
    box-sizing: border-box;
}
.side_panel input:focus, .side_panel textarea:focus {
    outline: none;
    border-color: var(--gold);
    box-shadow: 0 0 6px rgba(212, 175, 55, 0.4);
}
.side_panel textarea { resize: vertical; min-height: 60px; }
.side_panel .btn { width: 100%; justify-content: center; padding: 11px; font-size: 14px; }

.main_panel {
    background: linear-gradient(135deg, var(--black-2) 0%, var(--black) 100%);
    border: 2px solid rgba(212, 175, 55, 0.4);
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
}
.main_panel h2 {
    color: var(--gold);
    margin: 0 0 15px 0;
    font-size: 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.main_panel h2 .count {
    background: var(--gold);
    color: var(--black);
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 13px;
}

.heroes_grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 15px;
}

.hero_card {
    background: linear-gradient(135deg, rgba(212,175,55,0.1) 0%, rgba(212,175,55,0.02) 100%);
    border: 2px solid rgba(212, 175, 55, 0.4);
    border-radius: 12px;
    padding: 15px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.hero_card:hover {
    border-color: var(--gold);
    box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
    transform: translateY(-3px);
}

.hero_card .hero_top {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}
.hero_card .hero_img {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--gold);
    box-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
    flex-shrink: 0;
}
.hero_card .hero_info { flex-grow: 1; min-width: 0; }
.hero_card .hero_name {
    color: var(--gold);
    font-weight: bold;
    font-size: 15px;
    margin: 0 0 4px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.hero_card .hero_rank {
    display: inline-block;
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
    color: var(--black);
    padding: 2px 10px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: bold;
}
.hero_card .hero_desc {
    color: var(--text-soft);
    font-size: 12px;
    line-height: 1.5;
    opacity: 0.8;
    margin: 10px 0 0 0;
    min-height: 34px;
}
.hero_card .hero_uid {
    position: absolute;
    top: 8px;
    left: 8px;
    background: rgba(0,0,0,0.5);
    color: var(--gold-light);
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 4px;
    opacity: 0.7;
}

.hero_actions {
    display: flex;
    gap: 6px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid rgba(212, 175, 55, 0.2);
}
.hero_actions .btn { flex: 1; justify-content: center; }

.edit_form { display: none; flex-direction: column; gap: 8px; }
.edit_form.active { display: flex; }
.edit_form input, .edit_form textarea {
    width: 100%; padding: 7px 10px;
    background: var(--black-4);
    border: 1px solid rgba(212, 175, 55, 0.3);
    border-radius: 6px;
    color: var(--text-soft);
    font-size: 12px;
    font-family: inherit;
    box-sizing: border-box;
}
.edit_form input:focus, .edit_form textarea:focus {
    outline: none; border-color: var(--gold);
}

.db_section {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 2px dashed rgba(212, 175, 55, 0.3);
}
.db_section h3 {
    color: var(--gold);
    font-size: 16px;
    margin: 0 0 12px 0;
}

.search_bar {
    display: flex; gap: 8px; margin-bottom: 15px; flex-wrap: wrap;
    background: var(--black-4); padding: 10px; border-radius: 8px;
}
.search_bar input, .search_bar select {
    padding: 8px 12px;
    background: var(--black);
    border: 1px solid var(--gold-dark);
    border-radius: 6px;
    color: var(--gold-light);
    font-size: 12px;
    font-family: inherit;
}
.search_bar input { flex-grow: 1; min-width: 150px; }

.db_grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 10px;
    max-height: 400px;
    overflow-y: auto;
    padding: 5px;
    border: 1px solid rgba(212, 175, 55, 0.2);
    border-radius: 8px;
    background: rgba(0,0,0,0.2);
}

.db_member {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 10px;
    background: linear-gradient(135deg, var(--black-3) 0%, var(--black-2) 100%);
    border: 1px solid rgba(212, 175, 55, 0.2);
    border-radius: 8px;
    transition: all 0.2s ease;
    cursor: pointer;
}
.db_member:hover { border-color: var(--gold); }
.db_member.selected { border-color: var(--gold); background: linear-gradient(135deg, rgba(212,175,55,0.15) 0%, rgba(212,175,55,0.05) 100%); }
.db_member.already_hero { opacity: 0.5; cursor: not-allowed; }

.db_member input[type="checkbox"] {
    width: 16px; height: 16px;
    cursor: pointer;
    accent-color: var(--gold);
}

.db_member img {
    width: 32px; height: 32px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid rgba(212, 175, 55, 0.5);
    flex-shrink: 0;
}
.db_member .db_info { flex-grow: 1; min-width: 0; }
.db_member .db_name {
    color: var(--gold-light);
    font-size: 12px;
    font-weight: bold;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.db_member .db_rank {
    color: var(--text-soft);
    font-size: 10px;
    opacity: 0.7;
}

.empty_state {
    text-align: center;
    padding: 40px 20px;
    color: var(--text-soft);
    opacity: 0.5;
    font-size: 14px;
}

::-webkit-scrollbar { width: 8px; height: 8px; }
::-webkit-scrollbar-track { background: var(--black); }
::-webkit-scrollbar-thumb { background: var(--gold-dark); border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: var(--gold); }

@media (max-width: 768px) {
    .heroes_grid { grid-template-columns: 1fr; }
    .db_grid { grid-template-columns: 1fr; }
    .header h1 { font-size: 18px; }
}
</style>
</head>
<body>

<div class="container">

<?php if(!$is_authed): ?>
    <div class="login_screen">
        <h2>🏆 إدارة الأساطير</h2>
        <p style="color: var(--text-soft); opacity: 0.7; margin-bottom: 20px;">أدخل كلمة المرور</p>
        <?php if(!empty($login_error)): ?>
        <div class="error_msg">❌ <?php echo htmlspecialchars($login_error); ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="password" name="pass" placeholder="••••••••" autofocus required/>
            <button type="submit" class="btn" style="width: 100%; justify-content: center;">🔓 دخول</button>
        </form>
    </div>

<?php else: ?>
    <div class="header">
        <div>
            <h1>🏆 إدارة أساطير شات الفراعنة</h1>
            <div class="subtitle">أضف، عدّل، احذف — بكل سهولة</div>
        </div>
        <div>
            <a href="?logout=1" class="btn btn-outline">🚪 خروج</a>
        </div>
    </div>

    <?php if($save_msg): ?>
    <div class="<?php echo $save_type === 'error' ? 'error_msg' : 'success_msg'; ?>">
        <?php echo $save_msg; ?>
    </div>
    <?php endif; ?>

    <?php if($db_info): ?>
    <div class="info_msg"><?php echo $db_info; ?></div>
    <?php endif; ?>

    <?php if($db_error): ?>
    <div class="error_msg">⚠️ <?php echo $db_error; ?></div>
    <?php endif; ?>

    <div class="main_layout">

        <aside class="side_panel">
            <h2>➕ إضافة أسطورة يدوياً</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_manual"/>
                
                <div class="form-group">
                    <label>👤 اسم العضو *</label>
                    <input type="text" name="new_name" placeholder="مثال: الملك رمسيس" required/>
                </div>
                
                <div class="form-group">
                    <label>🖼️ رابط الصورة</label>
                    <input type="text" name="new_image" placeholder="https://..." dir="ltr"/>
                </div>
                
                <div class="form-group">
                    <label>🏷️ اللقب / الرتبة</label>
                    <input type="text" name="new_rank" placeholder="مثال: المؤسس، الملك"/>
                </div>
                
                <div class="form-group">
                    <label>💬 العبارة / الوصف</label>
                    <textarea name="new_desc" placeholder="اكتب عبارة قصيرة..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-success">💾 إضافة الأسطورة</button>
            </form>
        </aside>

        <main class="main_panel">
            <h2>
                🏆 الأساطير الحالية
                <span class="count"><?php echo count($current_heroes); ?></span>
            </h2>

            <?php if(empty($current_heroes)): ?>
                <div class="empty_state">
                    😴 لا توجد أساطير بعد<br>
                    <small>أضف من القسم الأيمن أو من قاعدة البيانات</small>
                </div>
            <?php else: ?>
                <div class="heroes_grid">
                    <?php foreach($current_heroes as $i => $hero): 
                        $name = isset($hero['name']) ? $hero['name'] : 'بدون اسم';
                        $img  = isset($hero['image']) ? $hero['image'] : '';
                        $rank = isset($hero['rank']) ? $hero['rank'] : '';
                        $desc = isset($hero['description']) ? $hero['description'] : '';
                        $uid  = isset($hero['user_id']) ? intval($hero['user_id']) : 0;
                        
                        if($img === '') {
                            $img = BOOM_DOMAIN . 'avatar/default_images/avatar/default_avatar.png';
                        }
                    ?>
                    <div class="hero_card">
                        <?php if($uid > 0): ?>
                        <span class="hero_uid">ID: <?php echo $uid; ?></span>
                        <?php endif; ?>
                        
                        <div class="view_mode" id="view_<?php echo $i; ?>">
                            <div class="hero_top">
                                <img class="hero_img" 
                                     src="<?php echo htmlspecialchars($img); ?>" 
                                     alt="<?php echo htmlspecialchars($name); ?>"
                                     onerror="this.src='<?php echo BOOM_DOMAIN; ?>avatar/default_images/avatar/default_avatar.png';"/>
                                <div class="hero_info">
                                    <p class="hero_name"><?php echo htmlspecialchars($name); ?></p>
                                    <?php if($rank): ?>
                                    <span class="hero_rank"><?php echo htmlspecialchars($rank); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if($desc): ?>
                            <p class="hero_desc"><?php echo htmlspecialchars($desc); ?></p>
                            <?php endif; ?>
                            
                            <div class="hero_actions">
                                <button type="button" class="btn btn-sm" onclick="toggleEdit(<?php echo $i; ?>)">
                                    ✏️ تعديل
                                </button>
                                <form method="POST" style="flex:1;" onsubmit="return confirm('هل تريد حذف هذه الأسطورة؟');">
                                    <input type="hidden" name="action" value="delete"/>
                                    <input type="hidden" name="delete_index" value="<?php echo $i; ?>"/>
                                    <button type="submit" class="btn btn-sm btn-danger" style="width:100%;">🗑️ حذف</button>
                                </form>
                            </div>
                        </div>

                        <form method="POST" class="edit_form" id="edit_<?php echo $i; ?>">
                            <input type="hidden" name="action" value="edit"/>
                            <input type="hidden" name="edit_index" value="<?php echo $i; ?>"/>
                            
                            <label style="font-size:11px; color:var(--gold-light);">👤 الاسم</label>
                            <input type="text" name="edit_name" value="<?php echo htmlspecialchars($name); ?>" required/>
                            
                            <label style="font-size:11px; color:var(--gold-light);">🖼️ رابط الصورة</label>
                            <input type="text" name="edit_image" value="<?php echo htmlspecialchars($img); ?>" dir="ltr"/>
                            
                            <label style="font-size:11px; color:var(--gold-light);">🏷️ اللقب</label>
                            <input type="text" name="edit_rank" value="<?php echo htmlspecialchars($rank); ?>"/>
                            
                            <label style="font-size:11px; color:var(--gold-light);">💬 الوصف</label>
                            <textarea name="edit_desc" rows="2"><?php echo htmlspecialchars($desc); ?></textarea>
                            
                            <div class="hero_actions">
                                <button type="submit" class="btn btn-sm btn-success">💾 حفظ</button>
                                <button type="button" class="btn btn-sm btn-outline" onclick="toggleEdit(<?php echo $i; ?>)">✖️ إلغاء</button>
                            </div>
                        </form>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if($is_authed && !$db_error): ?>
            <div class="db_section">
                <h3>🗄️ أعضاء المنتدى (<?php echo count($members); ?>)</h3>
                
                <form method="GET" class="search_bar">
                    <input type="text" name="s" placeholder="🔍 ابحث بالاسم..." value="<?php echo htmlspecialchars($_GET['s'] ?? ''); ?>"/>
                    <select name="rank">
                        <option value="-1">كل الرتب</option>
                        <?php 
                        $rank_opts = [0,1,20,21,30,40,50,60,66,69,71,72,73,74,75,77,78,80,81,83,85,90,95,99,100,999];
                        $current_rank = isset($_GET['rank']) ? intval($_GET['rank']) : -1;
                        foreach($rank_opts as $r):
                        ?>
                        <option value="<?php echo $r; ?>" <?php echo $current_rank === $r ? 'selected' : ''; ?>>
                            <?php echo $r . ' - ' . rankName($r); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm">🔍 بحث</button>
                    <a href="?" class="btn btn-sm btn-outline">↻</a>
                </form>

                <?php if(empty($members)): ?>
                    <div class="empty_state">لا يوجد أعضاء مطابقون</div>
                <?php else: ?>
                <form method="POST">
                    <input type="hidden" name="action" value="save_from_db"/>
                    
                    <div class="db_grid">
                        <?php foreach($members as $m): 
                            $uid = intval($m['user_id']);
                            $is_hero = isset($heroes_by_uid[$uid]);
                        ?>
                        <div class="db_member <?php echo $is_hero ? 'already_hero' : ''; ?>" 
                             onclick="if(!<?php echo $is_hero ? 'true' : 'false'; ?>) toggleDbMember(this, <?php echo $uid; ?>, '<?php echo htmlspecialchars(addslashes($m['user_name'])); ?>', '<?php echo htmlspecialchars(addslashes(avatarUrl($m['user_tumb']))); ?>');">
                            
                            <input type="checkbox" 
                                   class="db_check"
                                   data-uid="<?php echo $uid; ?>"
                                   <?php echo $is_hero ? 'disabled' : ''; ?>
                                   onclick="event.stopPropagation(); toggleDbMember(this.parentNode, <?php echo $uid; ?>, '<?php echo htmlspecialchars(addslashes($m['user_name'])); ?>', '<?php echo htmlspecialchars(addslashes(avatarUrl($m['user_tumb']))); ?>');"/>
                            
                            <img src="<?php echo htmlspecialchars(avatarUrl($m['user_tumb'])); ?>" 
                                 onerror="this.src='<?php echo BOOM_DOMAIN; ?>avatar/default_images/avatar/default_avatar.png';"/>
                            
                            <div class="db_info">
                                <p class="db_name"><?php echo htmlspecialchars($m['user_name']); ?><?php if($is_hero) echo ' ✅'; ?></p>
                                <p class="db_rank"><?php echo htmlspecialchars(rankName($m['user_rank'])); ?></p>
                            </div>
                            
                            <div class="db_fields" style="display:none;"></div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div style="margin-top: 15px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <div style="color: var(--gold); font-size: 13px;">
                            ⭐ <strong id="db_count">0</strong> عضو محدد
                        </div>
                        <button type="submit" class="btn btn-success" id="db_save_btn" disabled>
                            💾 حفظ المحددين كأساطير
                        </button>
                    </div>
                </form>
                <?php endif; ?>
            </div>
            <?php endif; ?>

        </main>
    </div>

<?php endif; ?>

</div>

<script>
function toggleEdit(i) {
    const view = document.getElementById('view_' + i);
    const edit = document.getElementById('edit_' + i);
    if(edit.classList.contains('active')) {
        edit.classList.remove('active');
        view.style.display = 'block';
    } else {
        edit.classList.add('active');
        view.style.display = 'none';
    }
}

function toggleDbMember(el, uid, name, image) {
    if(el.classList.contains('already_hero')) return;
    
    const check = el.querySelector('.db_check');
    const fields = el.querySelector('.db_fields');
    
    if(el.classList.contains('selected')) {
        el.classList.remove('selected');
        check.checked = false;
        fields.innerHTML = '';
    } else {
        el.classList.add('selected');
        check.checked = true;
        
        fields.innerHTML = `
            <input type="hidden" name="selected[${uid}][name]" value="${name.replace(/"/g, '&quot;')}"/>
            <input type="hidden" name="selected[${uid}][image]" value="${image.replace(/"/g, '&quot;')}"/>
            <input type="text" name="selected[${uid}][rank]" placeholder="اللقب..." 
                   style="width:100%; padding:4px 8px; margin-top:4px; background:#262626; border:1px solid rgba(212,175,55,0.3); border-radius:4px; color:#f0e6d2; font-size:11px; font-family:inherit;"
                   onclick="event.stopPropagation();"/>
            <input type="text" name="selected[${uid}][description]" placeholder="الوصف..." 
                   style="width:100%; padding:4px 8px; margin-top:4px; background:#262626; border:1px solid rgba(212,175,55,0.3); border-radius:4px; color:#f0e6d2; font-size:11px; font-family:inherit;"
                   onclick="event.stopPropagation();"/>
        `;
    }
    
    updateDbCount();
}

function updateDbCount() {
    const count = document.querySelectorAll('.db_member.selected').length;
    document.getElementById('db_count').textContent = count;
    document.getElementById('db_save_btn').disabled = count === 0;
}
</script>

</body>
</html>