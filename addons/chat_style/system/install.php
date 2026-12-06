<?php
error_reporting(0);
if(!defined('BOOM')){
    die();
}
global $mysqli;

$ad = array(
    'name' => 'chat_style',
    'addons_access' => 100,
    'custom1' => '1',           // حالة الإضافة
    'custom2' => '0',           // الاسم والرسالة في سطر واحد (1 = نعم، 0 = لا)
    'custom3' => '100%',        // عرض صندوق الرسالة
    'custom4' => '8px',         // المسافة بين الصناديق
    'custom5' => 'transparent,rgba(0,0,0,0.03)' // ألوان التناوب (فردي، زوجي)
);

// لا نحتاج لإنشاء جداول إضافية، سنستخدم جدول الإضافات الافتراضي
?>
