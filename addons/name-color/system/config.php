<?php
error_reporting(0);
ini_set('display_errors', 0);
$load_addons = 'name-color';
require('../../../system/config_addons.php');
if (!canManageAddons()) { die(); }

// تم توسيع المصفوفات لتشمل المتغيرات الجديدة الخاصة بإعدادات المحادثة
$c2_data = isset($addons['custom2']) ? explode(',', $addons['custom2']) : ['1', '70', '1', '70', '1', '70'];
$c3_data = isset($addons['custom3']) ? explode(',', $addons['custom3']) : ['1', '70', '1', '70'];
$c4_data = isset($addons['custom4']) ? explode(',', $addons['custom4']) : ['1', '70', '70', '70'];
$c5_data = isset($addons['custom5']) ? explode(',', $addons['custom5']) : ['1', '70', '1', '70'];
$c6_data = isset($addons['custom6']) ? explode(',', $addons['custom6']) : ['1', '70'];
$c7_data = isset($addons['custom7']) ? explode(',', $addons['custom7']) : ['70', '70', '1', '70'];
$c8_data = isset($addons['custom8']) ? explode(',', $addons['custom8']) : ['1', '70', '1', '70', '1', '70'];
// مصفوفة جديدة (custom9) لحفظ صلاحيات الأزرار الثلاثة الجديدة للمحادثة المتقدمة (أعضاء، مميزين، إدارة)
$c9_data = isset($addons['custom9']) ? explode(',', $addons['custom9']) : ['1', '40', '70'];

$r_name_p   = isset($c2_data[0]) ? $c2_data[0] : 1;  $r_name_a   = isset($c2_data[1]) ? $c2_data[1] : 70;
$r_font_p   = isset($c2_data[2]) ? $c2_data[2] : 1;  $r_font_a   = isset($c2_data[3]) ? $c2_data[3] : 70;
$r_namebg_p = isset($c2_data[4]) ? $c2_data[4] : 1;  $r_namebg_a = isset($c2_data[5]) ? $c2_data[5] : 70;

$r_frame_p  = isset($c3_data[0]) ? $c3_data[0] : 1;  $r_frame_a  = isset($c3_data[1]) ? $c3_data[1] : 70;
$r_listbg_p = isset($c3_data[2]) ? $c3_data[2] : 1;  $r_listbg_a = isset($c3_data[3]) ? $c3_data[3] : 70;

$r_emo_p    = isset($c4_data[0]) ? $c4_data[0] : 1;  $r_emo_a    = isset($c4_data[1]) ? $c4_data[1] : 70;
$r_badge_p  = isset($c4_data[2]) ? $c4_data[2] : 70; $r_badge_a  = isset($c4_data[3]) ? $c4_data[3] : 70;

$r_verify_p = isset($c5_data[0]) ? $c5_data[0] : 1;  $r_verify_a = isset($c5_data[1]) ? $c5_data[1] : 70;
$r_shape_p  = isset($c5_data[2]) ? $c5_data[2] : 1;  $r_shape_a  = isset($c5_data[3]) ? $c5_data[3] : 70;

$r_color_p  = isset($c6_data[0]) ? $c6_data[0] : 1;  $r_color_a  = isset($c6_data[1]) ? $c6_data[1] : 70;

$r_likes_p  = isset($c7_data[0]) ? $c7_data[0] : 70; $r_likes_a  = isset($c7_data[1]) ? $c7_data[1] : 70;
$r_lock_p   = isset($c7_data[2]) ? $c7_data[2] : 1;  $r_lock_a   = isset($c7_data[3]) ? $c7_data[3] : 70;

$r_bg_p     = isset($c8_data[0]) ? $c8_data[0] : 70; $r_bg_a     = isset($c8_data[1]) ? $c8_data[1] : 70;
$r_effect_p = isset($c8_data[2]) ? $c8_data[2] : 1;  $r_effect_a = isset($c8_data[3]) ? $c8_data[3] : 70;
$r_gif_p    = isset($c8_data[4]) ? $c8_data[4] : 1;  $r_gif_a    = isset($c8_data[5]) ? $c8_data[5] : 70;

// استخراج صلاحيات المحادثة المتقدمة
$r_chat_member = isset($c9_data[0]) ? $c9_data[0] : 1;
$r_chat_vip    = isset($c9_data[1]) ? $c9_data[1] : 40;
$r_chat_admin  = isset($c9_data[2]) ? $c9_data[2] : 70;
?>
<?php echo elementTitle('إعدادات إضافات البروفايل', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    <div>
        <div class="tab_menu">
            <ul>
                <li class="tab_menu_item tab_selected" data="nc" data-z="tab_settings">👤 إعدادات الأعضاء</li>
                <li class="tab_menu_item" data="nc" data-z="tab_permissions">🛡️ صلاحيات الإدارة</li>
                <li class="tab_menu_item" data="nc" data-z="tab_chat_advanced">💬 تنسيق المحادثة</li>
            </ul>
        </div>
    </div>

    <div class="page_element">
        <div class="tpad15">
            <div id="nc">
                
                <!-- تبويب إعدادات الأعضاء -->
                <div id="tab_settings" class="tab_zone">
                    <div class="setting_element"><p class="label">حالة الإضافات بالكامل</p><select id="set_nc_status"><option value="1" <?php if (@$addons['custom1'] == '1') echo 'selected'; ?>>تشغيل</option><option value="0" <?php if (@$addons['custom1'] == '0') echo 'selected'; ?>>إيقاف</option></select></div><hr>
                    <p style="color:#0088cc; font-size:13px; font-weight:bold; margin-bottom:15px;"><i class="fa fa-info-circle"></i> من يمكنه التعديل على ملفه الشخصي؟</p>
                    <div class="setting_element"><p class="label">🔘 زر (تلوين الاسم)</p><select id="set_nc_name_p"><?php echo listRank($r_name_p, 1); ?></select></div>
                    <div class="setting_element"><p class="label">🔘 زر (خط الاسم)</p><select id="set_nc_font_p"><?php echo listRank($r_font_p, 1); ?></select></div>
                    <div class="setting_element"><p class="label">🔘 زر (حاوية الاسم الملونة)</p><select id="set_nc_namebg_p"><?php echo listRank($r_namebg_p, 1); ?></select></div>
                    <hr>
                    <div class="setting_element"><p class="label" style="color:#2ecc71;">🌀 زر (صورة شخصية متحركة)</p><select id="set_nc_gif_p"><?php echo listRank($r_gif_p, 1); ?></select></div>
                    <div class="setting_element"><p class="label">🔘 زر (إطار لصورتي)</p><select id="set_nc_frame_p"><?php echo listRank($r_frame_p, 1); ?></select></div>
                    <div class="setting_element"><p class="label">🔘 زر (شكل الصورة)</p><select id="set_nc_shape_p"><?php echo listRank($r_shape_p, 1); ?></select></div>
                    <hr>
                    <div class="setting_element"><p class="label">🔘 زر (خلفية القائمة)</p><select id="set_nc_listbg_p"><?php echo listRank($r_listbg_p, 1); ?></select></div>
                    <div class="setting_element"><p class="label">🔘 زر (ايموشن بجانب الاسم)</p><select id="set_nc_emo_p"><?php echo listRank($r_emo_p, 1); ?></select></div>
                    <div class="setting_element"><p class="label" style="color:#1da1f2;">☑️ زر (توثيق الحساب)</p><select id="set_nc_verify_p"><?php echo listRank($r_verify_p, 1); ?></select></div>
                    <hr>
                    <div class="setting_element"><p class="label" style="color:#00ccff;">🎨 زر (تلوين البروفايل الشخصي)</p><select id="set_nc_color_p"><?php echo listRank($r_color_p, 1); ?></select></div>
                    <div class="setting_element"><p class="label" style="color:#9c27b0;">🖼️ زر (خلفية البروفايل فيديو/صورة)</p><select id="set_nc_bg_p"><?php echo listRank($r_bg_p, 1); ?></select></div>
                    <div class="setting_element"><p class="label" style="color:#ff007f;">✨ زر (إيفكت البروفايل)</p><select id="set_nc_effect_p"><?php echo listRank($r_effect_p, 1); ?></select></div>
                    <hr>
                    <div class="setting_element"><p class="label" style="color:#ff3b30;">❤️ زر (زيادة اللايكات)</p><select id="set_nc_likes_p"><?php echo listRank($r_likes_p, 1); ?></select></div>
                    <hr>
                    <div class="setting_element"><p class="label" style="color:#e74c3c;">🔒 زر (قفل البروفايل)</p><select id="set_nc_lock_p"><?php echo listRank($r_lock_p, 1); ?></select></div>
                    <div class="setting_element"><p class="label" style="color:#ffd700;">🎖️ زر (عرض وسحب الأوسمة الإدارية)</p><select id="set_nc_badge_p"><?php echo listRank($r_badge_p, 1); ?></select></div>
                    <div class="tpad15">
                        <button onclick="save_name_color();" type="button" class="reg_button theme_btn"><i class="fa fa-floppy-o"></i> حفظ التعديلات</button>
                    </div>
                </div>

                <!-- تبويب صلاحيات الإدارة -->
                <div id="tab_permissions" class="tab_zone hide_zone">
                    <p style="color:#e74c3c; font-size:13px; font-weight:bold; margin-bottom:15px;"><i class="fa fa-shield"></i> من يمكنه التعديل على بروفايلات الأعضاء الآخرين؟</p>
                    <div class="setting_element"><p class="label">🔘 زر (تلوين الاسم)</p><select id="set_nc_name_a"><?php echo listRank($r_name_a, 1); ?></select></div>
                    <div class="setting_element"><p class="label">🔘 زر (خط الاسم)</p><select id="set_nc_font_a"><?php echo listRank($r_font_a, 1); ?></select></div>
                    <div class="setting_element"><p class="label">🔘 زر (حاوية الاسم الملونة)</p><select id="set_nc_namebg_a"><?php echo listRank($r_namebg_a, 1); ?></select></div>
                    <hr>
                    <div class="setting_element"><p class="label" style="color:#2ecc71;">🌀 زر (صورة متحركة للعضو)</p><select id="set_nc_gif_a"><?php echo listRank($r_gif_a, 1); ?></select></div>
                    <div class="setting_element"><p class="label">🔘 زر (إطار لصورتي)</p><select id="set_nc_frame_a"><?php echo listRank($r_frame_a, 1); ?></select></div>
                    <div class="setting_element"><p class="label">🔘 زر (شكل الصورة)</p><select id="set_nc_shape_a"><?php echo listRank($r_shape_a, 1); ?></select></div>
                    <hr>
                    <div class="setting_element"><p class="label">🔘 زر (خلفية القائمة)</p><select id="set_nc_listbg_a"><?php echo listRank($r_listbg_a, 1); ?></select></div>
                    <div class="setting_element"><p class="label">🔘 زر (ايموشن بجانب الاسم)</p><select id="set_nc_emo_a"><?php echo listRank($r_emo_a, 1); ?></select></div>
                    <div class="setting_element"><p class="label" style="color:#1da1f2;">☑️ زر (توثيق الحساب)</p><select id="set_nc_verify_a"><?php echo listRank($r_verify_a, 1); ?></select></div>
                    <hr>
                    <div class="setting_element"><p class="label" style="color:#00ccff;">🎨 زر (تلوين البروفايل الشخصي)</p><select id="set_nc_color_a"><?php echo listRank($r_color_a, 1); ?></select></div>
                    <div class="setting_element"><p class="label" style="color:#9c27b0;">🖼️ زر (خلفية البروفايل فيديو/صورة)</p><select id="set_nc_bg_a"><?php echo listRank($r_bg_a, 1); ?></select></div>
                    <div class="setting_element"><p class="label" style="color:#ff007f;">✨ زر (إيفكت بروفايل العضو)</p><select id="set_nc_effect_a"><?php echo listRank($r_effect_a, 1); ?></select></div>
                    <hr>
                    <div class="setting_element"><p class="label" style="color:#ff3b30;">❤️ زر (زيادة اللايكات)</p><select id="set_nc_likes_a"><?php echo listRank($r_likes_a, 1); ?></select></div>
                    <hr>
                    <div class="setting_element"><p class="label" style="color:#e74c3c;">🔒 زر (قفل البروفايل)</p><select id="set_nc_lock_a"><?php echo listRank($r_lock_a, 1); ?></select></div>
                    <div class="setting_element"><p class="label" style="color:#ffd700;">🎖️ زر (عرض وسحب الأوسمة الإدارية)</p><select id="set_nc_badge_a"><?php echo listRank($r_badge_a, 1); ?></select></div>
                    <div class="tpad15">
                        <button onclick="save_name_color();" type="button" class="reg_button theme_btn"><i class="fa fa-floppy-o"></i> حفظ التعديلات</button>
                    </div>
                </div>

                <!-- تبويب تنسيق المحادثة (الجديد) -->
                <div id="tab_chat_advanced" class="tab_zone hide_zone">
                    <p style="color:#8e44ad; font-size:13px; font-weight:bold; margin-bottom:15px;"><i class="fa fa-comments"></i> من يمكنه استخدام أدوات تنسيق المحادثة المتقدمة؟</p>
                    <div class="setting_element">
                        <p class="label">🔘 إعدادات الأعضاء (حجم الخط واللون الأساسي)</p>
                        <select id="set_chat_member"><?php echo listRank($r_chat_member, 1); ?></select>
                    </div>
                    <div class="setting_element">
                        <p class="label">🔘 إعدادات المميزين (التدريج اللوني، الإشعاع، الـ 3D)</p>
                        <select id="set_chat_vip"><?php echo listRank($r_chat_vip, 1); ?></select>
                    </div>
                    <div class="setting_element">
                        <p class="label">🔘 إعدادات الإدارة (تلوين الفقاعة، الحركات، الخطوط)</p>
                        <select id="set_chat_admin"><?php echo listRank($r_chat_admin, 1); ?></select>
                    </div>
                    <div class="tpad15">
                        <button onclick="save_name_color();" type="button" class="reg_button theme_btn"><i class="fa fa-floppy-o"></i> حفظ التعديلات</button>
                    </div>
                </div>

            </div>
        </div>

        <div class="config_section">
            <script>
                save_name_color = function() {
                    $.post('addons/name-color/system/action.php', {
                        nc_status: $('#set_nc_status').val(), 
                        nc_name_p: $('#set_nc_name_p').val(), nc_name_a: $('#set_nc_name_a').val(),
                        nc_font_p: $('#set_nc_font_p').val(), nc_font_a: $('#set_nc_font_a').val(),
                        nc_namebg_p: $('#set_nc_namebg_p').val(), nc_namebg_a: $('#set_nc_namebg_a').val(),
                        nc_frame_p: $('#set_nc_frame_p').val(), nc_frame_a: $('#set_nc_frame_a').val(),
                        nc_listbg_p: $('#set_nc_listbg_p').val(), nc_listbg_a: $('#set_nc_listbg_a').val(),
                        nc_shape_p: $('#set_nc_shape_p').val(), nc_shape_a: $('#set_nc_shape_a').val(),
                        nc_emo_p: $('#set_nc_emo_p').val(), nc_emo_a: $('#set_nc_emo_a').val(),
                        nc_verify_p: $('#set_nc_verify_p').val(), nc_verify_a: $('#set_nc_verify_a').val(),
                        nc_color_p: $('#set_nc_color_p').val(), nc_color_a: $('#set_nc_color_a').val(),
                        
                        nc_bg_p: $('#set_nc_bg_p').val(), nc_bg_a: $('#set_nc_bg_a').val(),
                        nc_effect_p: $('#set_nc_effect_p').val(), nc_effect_a: $('#set_nc_effect_a').val(),
                        nc_gif_p: $('#set_nc_gif_p').val(), nc_gif_a: $('#set_nc_gif_a').val(),
                        
                        nc_likes_p: $('#set_nc_likes_p').val(), nc_likes_a: $('#set_nc_likes_a').val(),
                        nc_lock_p: $('#set_nc_lock_p').val(), nc_lock_a: $('#set_nc_lock_a').val(),
                        nc_badge_p: $('#set_nc_badge_p').val(), nc_badge_a: $('#set_nc_badge_a').val(),
                        
                        // إرسال قيم صلاحيات المحادثة المتقدمة
                        chat_member: $('#set_chat_member').val(),
                        chat_vip: $('#set_chat_vip').val(),
                        chat_admin: $('#set_chat_admin').val()
                    }, function(response) { 
                        callSaved(system.saved, 1); 
                    }); 
                }
            </script>
        </div>
    </div>
</div>
