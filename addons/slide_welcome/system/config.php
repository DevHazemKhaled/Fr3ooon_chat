<?php
error_reporting(0);
ini_set('display_errors', 0);

$load_addons = 'slide_welcome';
require('../../../system/config_addons.php');

if (!canManageAddons()) {
    die();
}
?>
<?php echo elementTitle('إعدادات الإشعار المنزلق', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    <div>
        <div class="tab_menu">
            <ul>
                <li class="tab_menu_item tab_selected" data="sw" data-z="sw_settings">إعدادات الإشعار</li>
            </ul>
        </div>
    </div>
    <div class="page_element">
        <div class="tpad15">
            <div id="sw">
                <div id="sw_settings" class="tab_zone">
                    
                    <div class="setting_element">
                        <p class="label">حالة الإضافة (تشغيل / إيقاف)</p>
                        <select id="set_slide_status">
                            <option value="1" <?php if (@$addons['custom1'] == '1') echo 'selected'; ?>>تشغيل</option>
                            <option value="0" <?php if (@$addons['custom1'] == '0') echo 'selected'; ?>>إيقاف</option>
                        </select>
                    </div>

                    <!-- الصندوق الجديد للتحكم في النص -->
                    <div class="setting_element">
                        <p class="label">نص رسالة الانضمام (اكتب <b>%user%</b> في المكان الذي تريد ظهور اسم العضو فيه)</p>
                        <input id="set_slide_msg" type="text" class="full_input" value="<?php echo (!empty(@$addons['custom5'])) ? @$addons['custom5'] : '🌹 انضم %user% إلى الغرفة'; ?>">
                    </div>
                    
                    <div class="setting_element">
                        <p class="label">مكان ظهور السلايدر</p>
                        <select id="set_slide_pos">
                            <option value="right" <?php if (@$addons['custom2'] == 'right') echo 'selected'; ?>>ينزلق من اليمين</option>
                            <option value="left" <?php if (@$addons['custom2'] == 'left') echo 'selected'; ?>>ينزلق من اليسار</option>
                        </select>
                    </div>

                    <div class="setting_element">
                        <p class="label">اللون الجانبي للسلايدر</p>
                        <input id="set_slide_color" type="color" class="full_input" style="height:40px; cursor:pointer;" value="<?php echo (!empty(@$addons['custom3'])) ? @$addons['custom3'] : '#0084ff'; ?>">
                    </div>
                    
                    <div class="setting_element">
                        <p class="label">مدة البقاء على الشاشة</p>
                        <select id="set_slide_time">
                            <option value="3000" <?php if (@$addons['custom4'] == '3000') echo 'selected'; ?>>3 ثواني</option>
                            <option value="4000" <?php if (@$addons['custom4'] == '4000') echo 'selected'; ?>>4 ثواني</option>
                            <option value="5000" <?php if (@$addons['custom4'] == '5000') echo 'selected'; ?>>5 ثواني</option>
                        </select>
                    </div>
                    
                    <button onclick="save_slide_welcome();" type="button" class="tmargin10 reg_button theme_btn"><i class="fa fa-floppy-o"></i> حفظ التعديلات</button>
                </div>
            </div>
        </div>
        <div class="config_section">
            <script data-cfasync="false" type="text/javascript">
                save_slide_welcome = function() {
                    $.post('addons/slide_welcome/system/action.php', {
                        slide_status: $('#set_slide_status').val(),
                        slide_pos: $('#set_slide_pos').val(),
                        slide_color: $('#set_slide_color').val(),
                        slide_time: $('#set_slide_time').val(),
                        slide_msg: $('#set_slide_msg').val() // إرسال النص
                    }, function(response) {
                        callSaved(system.saved, 1);
                    }); 
                }
            </script>
        </div>
    </div>
</div>
