<?php
$load_addons = 'rank_editor';
require(__DIR__ . '/../../../system/config_addons.php');

header('Content-Type: application/json');

if (!boomAllow(100)) {
    die(json_encode(['status' => 'error', 'message' => 'Permission denied.']));
}

$action = $_POST['action'] ?? '';

// رفع صورة
if ($action === 'upload_icon') {
    if (!isset($_FILES['icon_file'])) {
        die(json_encode(['status' => 'error', 'message' => 'لم يتم استلام أي صورة']));
    }
    echo json_encode(uploadRankIcon($_FILES['icon_file']));
    die();
}

// تعديل رتبة
if ($action === 'update_rank') {
    $old_rank  = (int)($_POST['old_rank'] ?? 0);
    $new_rank  = (int)($_POST['new_rank'] ?? $old_rank);
    $new_icon  = trim($_POST['rank_icon'] ?? '');
    $new_title = trim($_POST['rank_title'] ?? '');

    if ($old_rank <= 0 || $new_rank <= 0 || empty($new_icon) || empty($new_title)) {
        die(json_encode(['status' => 'error', 'message' => 'بيانات ناقصة']));
    }

    $result = updateRankData($old_rank, $new_rank, $new_icon, $new_title);
    if (is_array($result)) {
        echo json_encode($result);
    } else if ($result) {
        echo json_encode(['status' => 'ok', 'message' => $lang['rank_editor_saved']]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $lang['rank_editor_error']]);
    }
    die();
}

// إضافة رتبة جديدة
if ($action === 'add_rank') {
    $rank  = (int)($_POST['rank'] ?? 0);
    $icon  = trim($_POST['rank_icon'] ?? '');
    $title = trim($_POST['rank_title'] ?? '');

    if ($rank <= 0 || empty($icon) || empty($title)) {
        die(json_encode(['status' => 'error', 'message' => 'بيانات ناقصة']));
    }

    echo json_encode(addNewRank($rank, $icon, $title));
    die();
}

// حذف رتبة
if ($action === 'delete_rank') {
    $rank = (int)($_POST['rank'] ?? 0);
    echo json_encode(deleteRank($rank));
    die();
}

// ترتيب
if ($action === 'move_rank') {
    $rank      = (int)($_POST['rank'] ?? 0);
    $direction = $_POST['direction'] ?? 'up';

    $all  = getAllRanksData();
    $keys = array_keys($all);
    $index = array_search($rank, $keys);

    if ($index === false) {
        die(json_encode(['status' => 'error', 'message' => 'الرتبة غير موجودة']));
    }

    $swap_with_index = ($direction === 'up') ? $index - 1 : $index + 1;
    if (!isset($keys[$swap_with_index])) {
        die(json_encode(['status' => 'ok', 'message' => 'لا يمكن التحريك أكثر']));
    }

    if (swapRanksOrder($rank, $keys[$swap_with_index])) {
        echo json_encode(['status' => 'ok', 'message' => $lang['rank_editor_order_updated']]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $lang['rank_editor_error']]);
    }
    die();
}

echo json_encode(['status' => 'error', 'message' => 'طلب غير معروف']);
?>