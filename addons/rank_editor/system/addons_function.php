<?php

function getRankingFilePath() {
    return dirname(__DIR__, 3) . '/system/function_sranking.php';
}

function getRankIconsDir() {
    return dirname(__DIR__, 3) . '/default_images/rank/';
}

function getRankIconsUrl() {
    return 'default_images/rank/';
}

function readRankingFile() {
    $path = getRankingFilePath();
    return file_exists($path) ? file_get_contents($path) : false;
}

/**
 * نسخة احتياطية واحدة ثابتة
 */
function writeRankingFile($content) {
    $path = getRankingFilePath();
    if (!file_exists($path)) return false;

    $backup = $path . '.bak';
    copy($path, $backup);

    return file_put_contents($path, $content) !== false;
}

function parseRankList($content) {
    if (preg_match('/function\s+rankList\s*\(\s*\)\s*\{\s*return\s+array\s*\(([^)]*)\);/s', $content, $m)) {
        $items = array_map('trim', explode(',', $m[1]));
        return array_values(array_filter($items, fn($v) => $v !== ''));
    }
    return [];
}

function parseRankIcons($content) {
    $icons = [];
    if (preg_match('/function\s+rankIcon\s*\(\s*\$rank\s*\)\s*\{(.*?)\n\}/s', $content, $m)) {
        if (preg_match_all('/case\s+([0-9]+)\s*:\s*return\s+\'([^\']*)\'\s*;/s', $m[1], $cases, PREG_SET_ORDER)) {
            foreach ($cases as $c) $icons[(int)$c[1]] = $c[2];
        }
    }
    return $icons;
}

function parseRankTitles($content) {
    $titles = [];
    if (preg_match('/function\s+rankTitle\s*\(\s*\$rank\s*\)\s*\{(.*?)\n\}/s', $content, $m)) {
        if (preg_match_all('/case\s+([0-9]+)\s*:\s*return\s+\$lang\[\'([^\']*)\'\]\s*;/s', $m[1], $cases, PREG_SET_ORDER)) {
            foreach ($cases as $c) {
                $titles[(int)$c[1]] = ['value' => $c[2], 'type' => 'lang'];
            }
        }
    }
    return $titles;
}

function getAllRanksData() {
    $content = readRankingFile();
    if ($content === false) return [];

    $list   = parseRankList($content);
    $icons  = parseRankIcons($content);
    $titles = parseRankTitles($content);

    global $lang;

    $result = [];
    foreach ($list as $rank) {
        $rank_int = (int)$rank;
        $title_info = $titles[$rank_int] ?? ['value' => 'user', 'type' => 'lang'];
        $title_key = $title_info['value'];

        $display_title = $title_key;
        if ($title_info['type'] === 'lang' && isset($lang[$title_key])) {
            $display_title = $lang[$title_key];
        }

        $result[$rank_int] = [
            'rank'          => $rank_int,
            'icon'          => $icons[$rank_int] ?? 'user.svg',
            'title_key'     => $title_key,
            'title_display' => $display_title,
        ];
    }
    return $result;
}

/**
 * تعديل بيانات رتبة (أيقونة + عنوان + رقم)
 * لو الرقم اتغير، بيتحدث في قاعدة البيانات كذلك
 */
function updateRankData($old_rank, $new_rank, $new_icon, $new_title) {
    global $mysqli;

    $content = readRankingFile();
    if ($content === false) return false;

    $old_rank = (int)$old_rank;
    $new_rank = (int)$new_rank;
    $new_icon = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $new_icon);
    $new_title = str_replace(["\\", "'"], ["", "\\'"], trim($new_title));

    // لو الرقم اتغير، نتأكد إنه مش مستخدم
    if ($old_rank !== $new_rank) {
        $existing = parseRankList($content);
        $existing_ints = array_map('intval', $existing);
        if (in_array($new_rank, $existing_ints, true)) {
            return ['status' => 'error', 'message' => 'رقم الرتبة مستخدم بالفعل في رتبة أخرى'];
        }
    }

    // 1) تعديل رقم الرتبة في rankList
    if ($old_rank !== $new_rank) {
        $content = preg_replace_callback(
            '/(function\s+rankList\s*\(\s*\)\s*\{\s*return\s+array\s*\()([^)]*)(\)\s*;)/s',
            function($m) use ($old_rank, $new_rank) {
                $items = array_map('trim', explode(',', $m[2]));
                foreach ($items as $i => $v) {
                    if ((int)$v === $old_rank) $items[$i] = (string)$new_rank;
                }
                return $m[1] . implode(',', $items) . $m[3];
            },
            $content, 1
        );

        // 2) تعديل رقم الرتبة في rankIcon
        $content = preg_replace(
            '/(function\s+rankIcon\s*\(\s*\$rank\s*\)\s*\{.*?)case\s+' . $old_rank . '\s*:/s',
            '$1case ' . $new_rank . ':',
            $content, 1
        );

        // 3) تعديل رقم الرتبة في rankTitle
        $content = preg_replace(
            '/(function\s+rankTitle\s*\(\s*\$rank\s*\)\s*\{.*?)case\s+' . $old_rank . '\s*:/s',
            '$1case ' . $new_rank . ':',
            $content, 1
        );

        // 4) تحديث الأعضاء في قاعدة البيانات
        if ($mysqli) {
            $mysqli->query("UPDATE boom_users SET user_rank = '$new_rank' WHERE user_rank = '$old_rank'");
        }
    }

    // تعديل الأيقونة (بالرقم الجديد)
    $content = preg_replace_callback(
        '/(function\s+rankIcon\s*\(\s*\$rank\s*\)\s*\{.*?case\s+' . $new_rank . '\s*:\s*return\s+\')[^\']*(\'\s*;)/s',
        fn($m) => $m[1] . $new_icon . $m[2],
        $content, 1
    );

    // تعديل العنوان (نص مباشر)
    $content = preg_replace_callback(
        '/(function\s+rankTitle\s*\(\s*\$rank\s*\)\s*\{.*?case\s+' . $new_rank . '\s*:\s*return\s+)(\$lang\[\'[^\']*\'\]|\'[^\']*\')/s',
        fn($m) => $m[1] . "'" . $new_title . "'",
        $content, 1
    );

    return writeRankingFile($content);
}

/**
 * إضافة رتبة جديدة
 */
function addNewRank($rank, $icon, $title) {
    global $mysqli;

    $content = readRankingFile();
    if ($content === false) return ['status' => 'error', 'message' => 'لم نتمكن من قراءة الملف'];

    $rank  = (int)$rank;
    $icon  = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $icon);
    $title = str_replace(["\\", "'"], ["", "\\'"], trim($title));

    if ($rank <= 0 || empty($icon) || empty($title)) {
        return ['status' => 'error', 'message' => 'بيانات ناقصة'];
    }

    // تأكد إن الرقم غير مستخدم
    $existing = parseRankList($content);
    if (in_array((string)$rank, $existing, true)) {
        return ['status' => 'error', 'message' => 'رقم الرتبة مستخدم بالفعل'];
    }

    // 1) إضافة الرقم في rankList (قبل 999 لو موجودة، وإلا في النهاية)
    $content = preg_replace_callback(
        '/(function\s+rankList\s*\(\s*\)\s*\{\s*return\s+array\s*\()([^)]*)(\)\s*;)/s',
        function($m) use ($rank) {
            $items = array_map('trim', explode(',', $m[2]));
            if (in_array('999', $items, true)) {
                $pos = array_search('999', $items);
                array_splice($items, $pos, 0, (string)$rank);
            } else {
                $items[] = (string)$rank;
            }
            return $m[1] . implode(',', $items) . $m[3];
        },
        $content, 1
    );

    // 2) إضافة case في rankIcon قبل default
    $content = preg_replace_callback(
        '/(function\s+rankIcon\s*\(\s*\$rank\s*\)\s*\{)(.*?)(\n\s*default\s*:)/s',
        function($m) use ($rank, $icon) {
            $new_case = "\n\t\tcase {$rank}:\n\t\t\treturn '{$icon}';";
            return $m[1] . $m[2] . $new_case . $m[3];
        },
        $content, 1
    );

    // 3) إضافة case في rankTitle قبل default
    $content = preg_replace_callback(
        '/(function\s+rankTitle\s*\(\s*\$rank\s*\)\s*\{.*?\$lang;)(.*?)(\n\s*default\s*:)/s',
        function($m) use ($rank, $title) {
            $new_case = "\n\t\tcase {$rank}:\n\t\t\treturn '{$title}';";
            return $m[1] . $m[2] . $new_case . $m[3];
        },
        $content, 1
    );

    return writeRankingFile($content)
        ? ['status' => 'ok', 'message' => 'تمت إضافة الرتبة بنجاح']
        : ['status' => 'error', 'message' => 'فشل حفظ الملف'];
}

/**
 * حذف رتبة
 */
function deleteRank($rank) {
    global $mysqli;

    $content = readRankingFile();
    if ($content === false) return ['status' => 'error', 'message' => 'فشل قراءة الملف'];

    $rank = (int)$rank;
    if ($rank <= 0) return ['status' => 'error', 'message' => 'رقم غير صالح'];

    // ما نسمح بحذف رتبة أساسية أو فيها أعضاء
    if ($mysqli) {
        $check = $mysqli->query("SELECT COUNT(*) AS c FROM boom_users WHERE user_rank = '$rank'");
        if ($check) {
            $row = $check->fetch_assoc();
            if ((int)$row['c'] > 0) {
                return ['status' => 'error', 'message' => 'لا يمكن الحذف، يوجد ' . (int)$row['c'] . ' عضو بهذه الرتبة'];
            }
        }
    }

    // إزالة من rankList
    $content = preg_replace_callback(
        '/(function\s+rankList\s*\(\s*\)\s*\{\s*return\s+array\s*\()([^)]*)(\)\s*;)/s',
        function($m) use ($rank) {
            $items = array_map('trim', explode(',', $m[2]));
            $items = array_filter($items, fn($v) => (int)$v !== $rank);
            return $m[1] . implode(',', $items) . $m[3];
        },
        $content, 1
    );

    // إزالة case من rankIcon
    $content = preg_replace(
        '/\n\s*case\s+' . $rank . '\s*:\s*return\s+\'[^\']*\'\s*;/s',
        '',
        $content, 1
    );

    // إزالة case من rankTitle
    $content = preg_replace(
        '/\n\s*case\s+' . $rank . '\s*:\s*return\s+(\$lang\[\'[^\']*\'\]|\'[^\']*\')s*;/s',
        '',
        $content, 1
    );

    return writeRankingFile($content)
        ? ['status' => 'ok', 'message' => 'تم حذف الرتبة بنجاح']
        : ['status' => 'error', 'message' => 'فشل حفظ الملف'];
}

function swapRanksOrder($rank_a, $rank_b) {
    $content = readRankingFile();
    if ($content === false) return false;

    $rank_a = (int)$rank_a;
    $rank_b = (int)$rank_b;
    if ($rank_a === $rank_b) return false;

    // تبديل الأيقونات
    $icons = parseRankIcons($content);
    if (!isset($icons[$rank_a]) || !isset($icons[$rank_b])) return false;
    $icon_a = $icons[$rank_a];
    $icon_b = $icons[$rank_b];

    $content = preg_replace_callback(
        '/(function\s+rankIcon\s*\(\s*\$rank\s*\)\s*\{.*?case\s+' . $rank_a . '\s*:\s*return\s+\')[^\']*(\'\s*;)/s',
        fn($m) => $m[1] . '@@TMP_ICON@@' . $m[2],
        $content, 1
    );
    $content = preg_replace_callback(
        '/(function\s+rankIcon\s*\(\s*\$rank\s*\)\s*\{.*?case\s+' . $rank_b . '\s*:\s*return\s+\')[^\']*(\'\s*;)/s',
        fn($m) => $m[1] . $icon_a . $m[2],
        $content, 1
    );
    $content = str_replace('@@TMP_ICON@@', $icon_b, $content);

    // تبديل العناوين (يدعم النصوص المباشرة ومفاتيح اللغة)
    $pattern_a = '/(function\s+rankTitle\s*\(\s*\$rank\s*\)\s*\{.*?case\s+' . $rank_a . '\s*:\s*return\s+)(\$lang\[\'[^\']*\'\]|\'[^\']*\')/s';
    $pattern_b = '/(function\s+rankTitle\s*\(\s*\$rank\s*\)\s*\{.*?case\s+' . $rank_b . '\s*:\s*return\s+)(\$lang\[\'[^\']*\'\]|\'[^\']*\')/s';

    preg_match($pattern_a, $content, $ma);
    preg_match($pattern_b, $content, $mb);
    if (!isset($ma[2]) || !isset($mb[2])) return false;

    $expr_a = $ma[2];
    $expr_b = $mb[2];

    $content = preg_replace_callback($pattern_a, fn($m) => $m[1] . '@@TMP_TITLE@@', $content, 1);
    $content = preg_replace_callback($pattern_b, fn($m) => $m[1] . $expr_a, $content, 1);
    $content = str_replace('@@TMP_TITLE@@', $expr_b, $content);

    return writeRankingFile($content);
}

function uploadRankIcon($file) {
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['status' => 'error', 'message' => 'فشل الرفع'];
    }

    $allowed = ['svg', 'png', 'jpg', 'jpeg', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        return ['status' => 'error', 'message' => 'صيغة غير مدعومة'];
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        return ['status' => 'error', 'message' => 'حجم الصورة كبير جداً'];
    }

    $dir = getRankIconsDir();
    if (!is_dir($dir)) @mkdir($dir, 0777, true);

    $safe_name = 'rank_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $target = $dir . $safe_name;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return ['status' => 'error', 'message' => 'لم نتمكن من حفظ الملف'];
    }

    return ['status' => 'ok', 'filename' => $safe_name];
}
?>