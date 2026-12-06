<?php
if(!defined('BOOM')){ die(); }

if(boomAllow(10)){
    // 1. حذف الجدول الخاص بأزرار القائمة الجانبية (الجديدة والأصلية المدمجة)
    $mysqli->query("DROP TABLE IF EXISTS `boom_royal_menu`");
    
    // 2. تصفية رسالة الترحيب وأي بيانات أخرى من جدول الإضافات الخاص بالنظام
    $mysqli->query("UPDATE `boom_addons` SET `custom1` = '' WHERE `addons` = 'royal_sidebar'");
}
?>
