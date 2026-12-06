<?php
if(!defined('BOOM')){ die(); }

// حذف النسخ الاحتياطية القديمة
$path = dirname(__DIR__, 3) . '/system/';
if (is_dir($path)) {
    foreach (glob($path . 'function_sranking.php.bak_*') as $f) {
        @unlink($f);
    }
}
?>