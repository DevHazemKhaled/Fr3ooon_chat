<?php
error_reporting(0);
ini_set('display_errors', 0);
$load_addons = 'chat_style';
require('../../../system/config_addons.php');
if (!canManageAddons()) { die(); }

$colors = isset($addons['custom5']) ? explode(',', $addons['custom5']) : [];
$color_odd  = isset($colors[0]) && $colors[0] != '' ? $colors[0] : 'transparent';
$color_even = isset($colors[1]) && $colors[1] != '' ? $colors[1] : 'rgba(0,0,0,0.03)';
$bb_width   = isset($colors[2]) && $colors[2] != '' ? $colors[2] : '0px';
$bb_color   = isset($colors[3]) && $colors[3] != '' ? $colors[3] : 'transparent';
$box_shape  = isset($colors[4]) && $colors[4] != '' ? $colors[4] : '8px';
$box_bwidth = isset($colors[5]) && $colors[5] != '' ? $colors[5] : '0px';
$box_bcolor = isset($colors[6]) && $colors[6] != '' ? $colors[6] : 'transparent';
$sys_bg_color   = isset($colors[7]) && $colors[7] != '' ? $colors[7] : 'rgba(0,0,0,0.05)';
$sys_shape      = isset($colors[8]) && $colors[8] != '' ? $colors[8] : '8px';
$sys_bwidth     = isset($colors[9]) && $colors[9] != '' ? $colors[9] : '0px';
$sys_bcolor     = isset($colors[10])&& $colors[10]!= '' ? $colors[10]: 'transparent';
$sys_text_color = isset($colors[11]) && $colors[11] != '' ? $colors[11] : '';
$sys_height     = isset($colors[12]) && $colors[12] != '' ? $colors[12] : 'auto';
$ch_padding     = isset($colors[13]) && $colors[13] != '' ? $colors[13] : '8px 10px';
$sys_padding    = isset($colors[14]) && $colors[14] != '' ? $colors[14] : '8px 10px';
$sys_av_margin  = isset($colors[15]) && $colors[15] != '' ? $colors[15] : '10px';
$sys_font_size  = isset($colors[16]) && $colors[16] != '' ? $colors[16] : '';
$sys_font_family= isset($colors[17]) && $colors[17] != '' ? $colors[17] : '';
$sys_shadow     = isset($colors[18]) && $colors[18] != '' ? $colors[18] : 'none';
$chat_gap       = isset($colors[19]) && $colors[19] != '' ? $colors[19] : '0px'; 

// إعدادات الأعضاء الجديدة (المسافات)
$c6 = isset($addons['custom6']) ? explode(',', $addons['custom6']) : [];
$u_av_t = isset($c6[0]) && $c6[0] != '' ? $c6[0] : '2px';
$u_av_b = isset($c6[1]) && $c6[1] != '' ? $c6[1] : '0px';
$u_av_s = isset($c6[2]) && $c6[2] != '' ? $c6[2] : '8px';
$u_av_e = isset($c6[3]) && $c6[3] != '' ? $c6[3] : '8px';
$u_box_s = isset($c6[4]) && $c6[4] != '' ? $c6[4] : 'auto';
$u_box_e = isset($c6[5]) && $c6[5] != '' ? $c6[5] : 'auto';

// إعدادات النظام الجديدة (المسافات)
$c7 = isset($addons['custom7']) ? explode(',', $addons['custom7']) : [];
$s_av_t = isset($c7[0]) && $c7[0] != '' ? $c7[0] : '0px';
$s_av_b = isset($c7[1]) && $c7[1] != '' ? $c7[1] : '0px';
$s_av_s = isset($c7[2]) && $c7[2] != '' ? $c7[2] : '8px';
$s_av_e = isset($c7[3]) && $c7[3] != '' ? $c7[3] : '8px';
$s_box_s = isset($c7[4]) && $c7[4] != '' ? $c7[4] : 'auto';
$s_box_e = isset($c7[5]) && $c7[5] != '' ? $c7[5] : 'auto';
$colon_color = isset($c7[6]) && $c7[6] != '' ? $c7[6] : 'inherit';
$colon_size  = isset($c7[7]) && $c7[7] != '' ? $c7[7] : 'inherit';
?>
<?php echo elementTitle('إعدادات تصميم المحادثة', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    <div>
        <div class="tab_menu">
            <ul>
                <li class="tab_menu_item tab_selected" data="cs" data-z="tab_general">⚙️ عام</li>
                <li class="tab_menu_item" data="cs" data-z="tab_users">👤 الأعضاء</li>
                <li class="tab_menu_item" data="cs" data-z="tab_system">🤖 النظام</li>
            </ul>
        </div>
    </div>
    <div class="page_element">
        <div class="tpad15">
            <div id="cs">
                
                <!-- تبويب عام -->
                <div id="tab_general" class="tab_zone">
                    <div class="setting_element"><p class="label">حالة الإضافة</p><select id="set_cs_status"><option value="1" <?php if (@$addons['custom1'] == '1') echo 'selected'; ?>>تشغيل</option><option value="0" <?php if (@$addons['custom1'] == '0') echo 'selected'; ?>>إيقاف</option></select></div>
                    <div class="setting_element"><p class="label">تنسيق الاسم والرسالة</p><select id="set_cs_inline"><option value="1" <?php if (@$addons['custom2'] == '1') echo 'selected'; ?>>في سطر واحد</option><option value="0" <?php if (@$addons['custom2'] == '0') echo 'selected'; ?>>الاسم فوق (الافتراضي)</option></select></div>
                    <div class="setting_element"><p class="label">عرض حاوية الرسالة</p><input type="text" id="set_cs_width" class="full_input" value="<?php echo @$addons['custom3']; ?>" placeholder="مثال: 100% أو 90%"></div>
                    <div class="setting_element"><p class="label">المسافة بين صندوق الكتابة والمحادثة (أسفل)</p><input type="text" id="set_cs_chat_gap" class="full_input" value="<?php echo $chat_gap; ?>"></div>
                    <div class="setting_element"><p class="label">المسافة العمودية بين الرسائل</p><input type="text" id="set_cs_margin" class="full_input" value="<?php echo @$addons['custom4']; ?>"></div>
                    
                    <!-- 💡 حقل اللون والحجم الجديد -->
                    <div class="setting_element"><p class="label">تنسيق النقطتين الفاصلة ( : )</p>
                        <input type="text" id="set_cs_colon_color" style="width:48%;" placeholder="اللون: inherit" value="<?php echo $colon_color; ?>">
                        <input type="text" id="set_cs_colon_size" style="width:48%; float:left;" placeholder="الحجم: 14px أو inherit" value="<?php echo $colon_size; ?>">
                    </div>

                    <button onclick="save_chat_style();" type="button" class="tmargin10 reg_button theme_btn"><i class="fa fa-floppy-o"></i> حفظ التعديلات</button>
                </div>

                <!-- تبويب رسائل الأعضاء -->
                <div id="tab_users" class="tab_zone hide_zone">
                    <p class="label" style="color:#1da1f2; font-weight:bold;">ألوان و إطارات صندوق العضو</p>
                    <div class="setting_element"><p class="label">لون الخلفية (فردي / زوجي)</p>
                        <input type="text" id="set_cs_color_odd" style="width:48%;" value="<?php echo $color_odd; ?>">
                        <input type="text" id="set_cs_color_even" style="width:48%; float:left;" value="<?php echo $color_even; ?>">
                    </div>
                    <div class="setting_element"><p class="label">زاوية الانحناء (مثال: 0px حاد، 15px منحني)</p><input type="text" id="set_cs_box_shape" class="full_input" value="<?php echo $box_shape; ?>"></div>
                    <div class="setting_element"><p class="label">سمك الإطار ولونه (للشفافية استخدم rgba)</p>
                        <input type="text" id="set_cs_box_bwidth" style="width:48%;" placeholder="السمك: 1px" value="<?php echo $box_bwidth; ?>">
                        <input type="text" id="set_cs_box_bcolor" style="width:48%; float:left;" placeholder="اللون: rgba(0,0,0,0.5)" value="<?php echo $box_bcolor; ?>">
                    </div>
                    <hr>
                    <p class="label" style="color:#1da1f2; font-weight:bold;">مسافات الصندوق والصورة (تدعم اتجاه اللغة)</p>
                    <div class="setting_element"><p class="label">مسافة الصندوق من الجوانب (بداية / نهاية)</p>
                        <input type="text" id="set_u_box_s" style="width:48%;" placeholder="البداية" value="<?php echo $u_box_s; ?>">
                        <input type="text" id="set_u_box_e" style="width:48%; float:left;" placeholder="النهاية" value="<?php echo $u_box_e; ?>">
                    </div>
                    <div class="setting_element"><p class="label">تضييق صندوق العضو الداخلي (Padding)</p><input type="text" id="set_cs_ch_padding" class="full_input" value="<?php echo $ch_padding; ?>"></div>
                    <div class="setting_element"><p class="label">مسافة الصورة (أعلى / أسفل)</p>
                        <input type="text" id="set_u_av_t" style="width:48%;" value="<?php echo $u_av_t; ?>">
                        <input type="text" id="set_u_av_b" style="width:48%; float:left;" value="<?php echo $u_av_b; ?>">
                    </div>
                    <div class="setting_element"><p class="label">مسافة الصورة (بداية اللغة / نهاية اللغة)</p>
                        <input type="text" id="set_u_av_s" style="width:48%;" value="<?php echo $u_av_s; ?>">
                        <input type="text" id="set_u_av_e" style="width:48%; float:left;" value="<?php echo $u_av_e; ?>">
                    </div>
                    <button onclick="save_chat_style();" type="button" class="tmargin10 reg_button theme_btn"><i class="fa fa-floppy-o"></i> حفظ التعديلات</button>
                </div>

                <!-- تبويب رسائل النظام -->
                <div id="tab_system" class="tab_zone hide_zone">
                    <p class="label" style="color:#e0245e; font-weight:bold;">ألوان و إطارات صندوق النظام</p>
                    <div class="setting_element"><p class="label">لون الخلفية والنص</p>
                        <input type="text" id="set_cs_sys_bg_color" style="width:48%;" value="<?php echo $sys_bg_color; ?>">
                        <input type="text" id="set_cs_sys_text_color" style="width:48%; float:left;" value="<?php echo $sys_text_color; ?>">
                    </div>
                    <div class="setting_element"><p class="label">زاوية الانحناء (مثال: 5px)</p><input type="text" id="set_cs_sys_shape" class="full_input" value="<?php echo $sys_shape; ?>"></div>
                    <div class="setting_element"><p class="label">سمك الإطار ولونه (للشفافية استخدم rgba)</p>
                        <input type="text" id="set_cs_sys_bwidth" style="width:48%;" value="<?php echo $sys_bwidth; ?>">
                        <input type="text" id="set_cs_sys_bcolor" style="width:48%; float:left;" value="<?php echo $sys_bcolor; ?>">
                    </div>
                    <div class="setting_element"><p class="label">ظل الصندوق (Shadow)</p><input type="text" id="set_cs_sys_shadow" class="full_input" value="<?php echo $sys_shadow; ?>"></div>
                    <hr>
                    <p class="label" style="color:#e0245e; font-weight:bold;">مسافات الصندوق والصورة</p>
                    <div class="setting_element"><p class="label">مسافة الصندوق من الجوانب (بداية / نهاية)</p>
                        <input type="text" id="set_s_box_s" style="width:48%;" value="<?php echo $s_box_s; ?>">
                        <input type="text" id="set_s_box_e" style="width:48%; float:left;" value="<?php echo $s_box_e; ?>">
                    </div>
                    <div class="setting_element"><p class="label">تضييق صندوق النظام الداخلي (Padding)</p><input type="text" id="set_cs_sys_padding" class="full_input" value="<?php echo $sys_padding; ?>"></div>
                    <div class="setting_element"><p class="label">مسافة الصورة (أعلى / أسفل)</p>
                        <input type="text" id="set_s_av_t" style="width:48%;" value="<?php echo $s_av_t; ?>">
                        <input type="text" id="set_s_av_b" style="width:48%; float:left;" value="<?php echo $s_av_b; ?>">
                    </div>
                    <div class="setting_element"><p class="label">مسافة الصورة (بداية اللغة / نهاية اللغة)</p>
                        <input type="text" id="set_s_av_s" style="width:48%;" value="<?php echo $s_av_s; ?>">
                        <input type="text" id="set_s_av_e" style="width:48%; float:left;" value="<?php echo $s_av_e; ?>">
                    </div>
                    <div class="setting_element"><p class="label">الخط (الحجم / النوع)</p>
                        <input type="text" id="set_cs_sys_font_size" style="width:48%;" placeholder="الحجم" value="<?php echo $sys_font_size; ?>">
                        <input type="text" id="set_cs_sys_font_family" style="width:48%; float:left;" placeholder="النوع" value="<?php echo $sys_font_family; ?>">
                    </div>
                    <input type="hidden" id="set_cs_sys_height" value="<?php echo $sys_height; ?>">
                    <input type="hidden" id="set_cs_bb_width" value="<?php echo $bb_width; ?>">
                    <input type="hidden" id="set_cs_bb_color" value="<?php echo $bb_color; ?>">
                    <button onclick="save_chat_style();" type="button" class="tmargin10 reg_button theme_btn"><i class="fa fa-floppy-o"></i> حفظ التعديلات</button>
                </div>
            </div>
        </div>

        <div class="config_section">
            <script>
                save_chat_style = function() {
                    $.post('addons/chat_style/system/action.php', {
                        cs_status: $('#set_cs_status').val(), cs_inline: $('#set_cs_inline').val(),
                        cs_width: $('#set_cs_width').val(), cs_margin: $('#set_cs_margin').val(),
                        cs_color_odd: $('#set_cs_color_odd').val(), cs_color_even: $('#set_cs_color_even').val(),
                        cs_bb_width: $('#set_cs_bb_width').val(), cs_bb_color: $('#set_cs_bb_color').val(),
                        cs_box_shape: $('#set_cs_box_shape').val(), cs_box_bwidth: $('#set_cs_box_bwidth').val(),
                        cs_box_bcolor: $('#set_cs_box_bcolor').val(), cs_sys_bg_color: $('#set_cs_sys_bg_color').val(),
                        cs_sys_shape: $('#set_cs_sys_shape').val(), cs_sys_bwidth: $('#set_cs_sys_bwidth').val(),
                        cs_sys_bcolor: $('#set_cs_sys_bcolor').val(), cs_sys_text_color: $('#set_cs_sys_text_color').val(),
                        cs_sys_height: $('#set_cs_sys_height').val(), cs_ch_padding: $('#set_cs_ch_padding').val(),
                        cs_sys_padding: $('#set_cs_sys_padding').val(), cs_sys_font_size: $('#set_cs_sys_font_size').val(),
                        cs_sys_font_family: $('#set_cs_sys_font_family').val(), cs_sys_shadow: $('#set_cs_sys_shadow').val(),
                        cs_chat_gap: $('#set_cs_chat_gap').val(),
                        u_av_t: $('#set_u_av_t').val(), u_av_b: $('#set_u_av_b').val(), u_av_s: $('#set_u_av_s').val(), u_av_e: $('#set_u_av_e').val(),
                        u_box_s: $('#set_u_box_s').val(), u_box_e: $('#set_u_box_e').val(),
                        s_av_t: $('#set_s_av_t').val(), s_av_b: $('#set_s_av_b').val(), s_av_s: $('#set_s_av_s').val(), s_av_e: $('#set_s_av_e').val(),
                        s_box_s: $('#set_s_box_s').val(), s_box_e: $('#set_s_box_e').val(),
                        cs_colon_color: $('#set_cs_colon_color').val(), // إضافة اللون للرسال
                        cs_colon_size: $('#set_cs_colon_size').val()    // إضافة الحجم للرسال
                    }, function(response) { callSaved(system.saved, 1); }); 
                }
            </script>
        </div>
    </div>
</div>
