<?php
require('../../../system/config_session.php');
if (!canManageAddons()) { die(); }

// 1. استقبال جميع الصلاحيات المدخلة وتحويلها إلى أرقام
$nc_status = escape($_POST['nc_status']);

$nc_name_p   = (int)escape($_POST['nc_name_p']);
$nc_name_a   = (int)escape($_POST['nc_name_a']);
$nc_font_p   = (int)escape($_POST['nc_font_p']);
$nc_font_a   = (int)escape($_POST['nc_font_a']);
$nc_namebg_p = (int)escape($_POST['nc_namebg_p']);
$nc_namebg_a = (int)escape($_POST['nc_namebg_a']);

$nc_frame_p  = (int)escape($_POST['nc_frame_p']);
$nc_frame_a  = (int)escape($_POST['nc_frame_a']);
$nc_listbg_p = (int)escape($_POST['nc_listbg_p']);
$nc_listbg_a = (int)escape($_POST['nc_listbg_a']);

$nc_emo_p    = (int)escape($_POST['nc_emo_p']);
$nc_emo_a    = (int)escape($_POST['nc_emo_a']);
$nc_badge_p  = (int)escape($_POST['nc_badge_p']);
$nc_badge_a  = (int)escape($_POST['nc_badge_a']);

$nc_verify_p = (int)escape($_POST['nc_verify_p']);
$nc_verify_a = (int)escape($_POST['nc_verify_a']);
$nc_shape_p  = (int)escape($_POST['nc_shape_p']);
$nc_shape_a  = (int)escape($_POST['nc_shape_a']);

$nc_color_p  = (int)escape($_POST['nc_color_p']);
$nc_color_a  = (int)escape($_POST['nc_color_a']);

$nc_likes_p  = (int)escape($_POST['nc_likes_p']);
$nc_likes_a  = (int)escape($_POST['nc_likes_a']);
$nc_lock_p   = (int)escape($_POST['nc_lock_p']);
$nc_lock_a   = (int)escape($_POST['nc_lock_a']);

// المتغيرات المستقلة الجديدة
$nc_bg_p     = (int)escape($_POST['nc_bg_p']);
$nc_bg_a     = (int)escape($_POST['nc_bg_a']);
$nc_effect_p = (int)escape($_POST['nc_effect_p']);
$nc_effect_a = (int)escape($_POST['nc_effect_a']);
$nc_gif_p    = (int)escape($_POST['nc_gif_p']);
$nc_gif_a    = (int)escape($_POST['nc_gif_a']);

// صلاحيات المحادثة المتقدمة
$chat_member = (int)escape($_POST['chat_member']);
$chat_vip    = (int)escape($_POST['chat_vip']);
$chat_admin  = (int)escape($_POST['chat_admin']);

// 2. تجميع البيانات وحفظها في قاعدة الإضافات
$custom1 = $nc_status;
$custom2 = "$nc_name_p,$nc_name_a,$nc_font_p,$nc_font_a,$nc_namebg_p,$nc_namebg_a";
$custom3 = "$nc_frame_p,$nc_frame_a,$nc_listbg_p,$nc_listbg_a";
$custom4 = "$nc_emo_p,$nc_emo_a,$nc_badge_p,$nc_badge_a";
$custom5 = "$nc_verify_p,$nc_verify_a,$nc_shape_p,$nc_shape_a";
$custom6 = "$nc_color_p,$nc_color_a";
$custom7 = "$nc_likes_p,$nc_likes_a,$nc_lock_p,$nc_lock_a";
$custom8 = "$nc_bg_p,$nc_bg_a,$nc_effect_p,$nc_effect_a,$nc_gif_p,$nc_gif_a";
$custom9 = "$chat_member,$chat_vip,$chat_admin"; // تخزين صلاحيات المحادثة

$mysqli->query("UPDATE boom_addons SET custom1='$custom1', custom2='$custom2', custom3='$custom3', custom4='$custom4', custom5='$custom5', custom6='$custom6', custom7='$custom7', custom8='$custom8', custom9='$custom9' WHERE addons = 'name-color'");

// =========================================================================
// 3. نظام التنظيف الرجعي (مسح التأثيرات للأعضاء الذين لا يملكون الصلاحية)
// =========================================================================

// مسح تلوين الاسم
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.n_color = '' WHERE u.user_rank < $nc_name_p AND v.n_color != ''");

// مسح خط الاسم
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.n_font = '' WHERE u.user_rank < $nc_font_p AND v.n_font != ''");

// مسح حاوية الاسم الملونة
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.n_bg_c1 = '', v.n_bg_c2 = '', v.n_bg_s_type = 0, v.n_bg_s_color = '' WHERE u.user_rank < $nc_namebg_p AND v.n_bg_c1 != ''");

// مسح إطار الصورة
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.n_frame = '' WHERE u.user_rank < $nc_frame_p AND v.n_frame != ''");

// إرجاع شكل الصورة للافتراضي
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.n_shape = '' WHERE u.user_rank < $nc_shape_p AND v.n_shape != ''");

// مسح خلفية القائمة
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.l_bg_c1 = '', v.l_bg_c2 = '', v.l_bg_s_type = 0, v.l_bg_s_color = '' WHERE u.user_rank < $nc_listbg_p AND v.l_bg_c1 != ''");

// مسح الايموشن
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.n_emo = '' WHERE u.user_rank < $nc_emo_p AND v.n_emo != ''");

// مسح علامة التوثيق
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.n_verify = '' WHERE u.user_rank < $nc_verify_p AND v.n_verify != ''");

// مسح تلوين البروفايل الشخصي
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.p_text = '', v.p_icon = '', v.p_btn = '', v.p_font = '', v.p_size = '', v.p_weight = '' WHERE u.user_rank < $nc_color_p AND (v.p_text != '' OR v.p_icon != '' OR v.p_btn != '')");

// مسح اللايكات الوهمية (إرجاعها لـ 0)
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.custom_likes = 0 WHERE u.user_rank < $nc_likes_p AND v.custom_likes > 0");

// مسح الأوسمة الإدارية
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.admin_badge = '' WHERE u.user_rank < $nc_badge_p AND v.admin_badge != ''");

// فتح قفل البروفايل
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.profile_lock = 0, v.profile_lock_rank = 0 WHERE u.user_rank < $nc_lock_p AND v.profile_lock = 1");

// مسح خلفية البروفايل (الفيديو والصور)
$mysqli->query("UPDATE boom_users SET user_cover = '', user_cover_type = 'image' WHERE user_rank < $nc_bg_p AND user_cover != ''");

// مسح إيفكت البروفايل للأشخاص الذين فقدوا الصلاحية
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.p_effect = '', v.p_effect_type = '', v.p_effect_opacity = '0.5' WHERE u.user_rank < $nc_effect_p AND v.p_effect != ''");

// مسح الصورة المتحركة للأشخاص الذين فقدوا الصلاحية
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.n_avatar_gif = '' WHERE u.user_rank < $nc_gif_p AND v.n_avatar_gif != ''");

// مسح التنسيق الأساسي للمحادثة لمن فقد الصلاحية (الأعضاء)
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.chat_t_c1 = '', v.chat_font = '', v.chat_size = '14px' WHERE u.user_rank < $chat_member AND (v.chat_t_c1 != '' OR v.chat_font != '')");

// مسح التأثيرات اللونية وتدريج النص لمن فقد الصلاحية (المميزين)
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.chat_t_c2 = '', v.chat_t_type = 0, v.chat_t_eff = 0 WHERE u.user_rank < $chat_vip AND (v.chat_t_type > 0 OR v.chat_t_eff > 0)");

// مسح الحاوية (الفقاعة) وتأثيرات الحركة لمن فقد الصلاحية (الإدارة)
$mysqli->query("UPDATE boom_users_vip v JOIN boom_users u ON v.uid = u.user_id SET v.chat_b_c1 = '', v.chat_b_c2 = '', v.chat_b_type = 0, v.chat_b_eff = 0, v.chat_anim = 0 WHERE u.user_rank < $chat_admin AND (v.chat_b_type > 0 OR v.chat_anim > 0)");

echo 1;
?>
