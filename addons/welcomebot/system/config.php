<?php
error_reporting(0);
ini_set('display_errors', 0);

$load_addons = 'welcomebot';
require('../../../system/config_addons.php');

if (!canManageAddons()) {
    die();
}
?>
<?php echo elementTitle(@$addons['addons'], 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    <div>
        <div class="tab_menu">
            <ul>
                <li class="tab_menu_item tab_selected" data="wb" data-z="wb_settings">إعدادات البوت</li>
            </ul>
        </div>
    </div>
    <div class="page_element">
        <div class="tpad15">
            <div id="wb">
                <div id="wb_settings" class="tab_zone">
                    
                    <div class="setting_element">
                        <p class="label">حالة البوت (تشغيل / إيقاف)</p>
                        <select id="set_welcomebot_status">
                            <option value="1" <?php if (@$addons['custom1'] == '1') echo 'selected'; ?>>تشغيل</option>
                            <option value="0" <?php if (@$addons['custom1'] == '0') echo 'selected'; ?>>إيقاف</option>
                        </select>
                    </div>
                    
                    <div class="setting_element">
                        <p class="label">المستهدفون بالرسالة</p>
                        <select id="set_welcomebot_target">
                            <option value="0" <?php if (@$addons['custom4'] == '0') echo 'selected'; ?>>الجميع (الزوار والأعضاء)</option>
                            <option value="1" <?php if (@$addons['custom4'] == '1') echo 'selected'; ?>>الأعضاء فقط</option>
                            <option value="2" <?php if (@$addons['custom4'] == '2') echo 'selected'; ?>>الزوار فقط</option>
                        </select>
                    </div>

                    <div class="setting_element">
                        <p class="label">رقم ID الخاص بالبوت</p>
                        <input id="set_welcomebot_botid" type="number" class="full_input" value="<?php echo @$addons['custom2']; ?>">
                    </div>
                    
                    <hr>
                    <!-- رسائل الترحيب المنفصلة -->
                    <div class="setting_element">
                        <p class="label">رسالة الزوار (اكتب <b>%user%</b> ليقوم البوت بذكر اسم الزائر)</p>
                        <textarea id="set_wb_msg_guest" class="full_textarea large_textarea"><?php echo @$addons['custom3']; ?></textarea>
                    </div>

                    <div class="setting_element">
                        <p class="label">رسالة الأعضاء المسجلين (اكتب <b>%user%</b> لذكر اسم العضو)</p>
                        <textarea id="set_wb_msg_member" class="full_textarea large_textarea"><?php echo @$addons['custom6']; ?></textarea>
                    </div>

                    <div class="setting_element">
                        <p class="label">كلمة فتح لوحة التسجيل (تظهر للزوار فقط أسفل الرسالة)</p>
                        <input id="set_welcomebot_reg" type="text" class="full_input" value="<?php echo @$addons['custom5']; ?>" placeholder="مثال: اضغط هنا لتسجيل حساب جديد">
                    </div>
                    
                    <hr>
                    <!-- تنسيقات الخطوط -->
                    <div class="setting_element">
                        <p class="label">لون خط الرسالة</p>
                        <input id="set_wb_color" type="color" class="full_input" style="height:40px; cursor:pointer;" value="<?php echo (!empty(@$addons['custom7'])) ? @$addons['custom7'] : '#000000'; ?>">
                    </div>

                    <div class="setting_element">
                        <p class="label">حجم الخط</p>
                        <select id="set_wb_size">
                            <option value="12" <?php if(@$addons['custom8'] == '12') echo 'selected'; ?>>12px</option>
                            <option value="14" <?php if(@$addons['custom8'] == '14') echo 'selected'; ?>>14px</option>
                            <option value="16" <?php if(@$addons['custom8'] == '16' || empty(@$addons['custom8'])) echo 'selected'; ?>>16px (افتراضي)</option>
                            <option value="18" <?php if(@$addons['custom8'] == '18') echo 'selected'; ?>>18px</option>
                            <option value="20" <?php if(@$addons['custom8'] == '20') echo 'selected'; ?>>20px</option>
                            <option value="24" <?php if(@$addons['custom8'] == '24') echo 'selected'; ?>>24px</option>
                        </select>
                    </div>

                    <div class="setting_element">
                        <p class="label">نوع الخط (من Google Fonts)</p>
                        <select id="set_wb_font">
                            <option value="Cairo" <?php if(@$addons['custom9'] == 'Cairo') echo 'selected'; ?>>Cairo (كايرو)</option>
                            <option value="Tajawal" <?php if(@$addons['custom9'] == 'Tajawal') echo 'selected'; ?>>Tajawal (تجول)</option>
                            <option value="Almarai" <?php if(@$addons['custom9'] == 'Almarai') echo 'selected'; ?>>Almarai (المراعي)</option>
                            <option value="Changa" <?php if(@$addons['custom9'] == 'Changa') echo 'selected'; ?>>Changa (تشانجا)</option>
                            <option value="Lemonada" <?php if(@$addons['custom9'] == 'Lemonada') echo 'selected'; ?>>Lemonada (ليموناضة)</option>
                        </select>
                    </div>

                    <button onclick="save_welcomebot();" type="button" class="tmargin10 reg_button theme_btn"><i class="fa fa-floppy-o"></i> حفظ التعديلات</button>
                </div>
            </div>
        </div>
        <div class="config_section">
            <script data-cfasync="false" type="text/javascript">
                save_welcomebot = function() {
                    $.post('addons/welcomebot/system/action.php', {
                        wb_status: $('#set_welcomebot_status').val(),
                        wb_target: $('#set_welcomebot_target').val(),
                        wb_botid: $('#set_welcomebot_botid').val(),
                        wb_msg_guest: $('#set_wb_msg_guest').val(),
                        wb_msg_member: $('#set_wb_msg_member').val(),
                        wb_reg: $('#set_welcomebot_reg').val(),
                        wb_color: $('#set_wb_color').val(),
                        wb_size: $('#set_wb_size').val(),
                        wb_font: $('#set_wb_font').val()
                    }, function(response) {
                        callSaved(system.saved, 1);
                    }); 
                }
            </script>
        </div>
    </div>
</div>
