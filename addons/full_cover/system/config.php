<?php
error_reporting(0);
ini_set('display_errors', 0);

$load_addons = 'full_cover';
require('../../../system/config_addons.php');

if (!canManageAddons()) {
    die();
}

$c5_data = isset($addons['custom5']) ? explode(',', $addons['custom5']) : [];
$saved_pos = isset($c5_data[0]) && !empty($c5_data[0]) ? $c5_data[0] : 'center';
$saved_shape = isset($c5_data[1]) && !empty($c5_data[1]) ? $c5_data[1] : 'circle';
$saved_avatar_rank = isset($c5_data[2]) && !empty($c5_data[2]) ? $c5_data[2] : 1; 

$size_profile = isset($c5_data[3]) && !empty($c5_data[3]) ? $c5_data[3] : '120';
$size_chat = isset($c5_data[4]) && !empty($c5_data[4]) ? $c5_data[4] : '40';
$size_list = isset($c5_data[5]) && !empty($c5_data[5]) ? $c5_data[5] : '40';

// المتغير الجديد الخاص بطول البروفايل (أخذنا الفهرس رقم 6)
$profile_height = isset($c5_data[6]) && !empty($c5_data[6]) ? $c5_data[6] : '400';
?>
<?php echo elementTitle('إعدادات الغلاف الزجاجي', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    <div>
        <div class="tab_menu">
            <ul>
                <li class="tab_menu_item tab_selected" data="fc" data-z="fc_settings">إعدادات الغلاف الكامل</li>
                <li class="tab_menu_item" data="fc" data-z="fc_avatar">إعدادات الصورة الشخصية</li>
            </ul>
        </div>
    </div>
    <div class="page_element">
        <div class="tpad15">
            <div id="fc">
                
                <!-- تبويب الغلاف الكامل -->
                <div id="fc_settings" class="tab_zone">
                    <div class="setting_element">
                        <p class="label">حالة الإضافة (تشغيل / إيقاف)</p>
                        <select id="set_fc_status">
                            <option value="1" <?php if (@$addons['custom1'] == '1') echo 'selected'; ?>>تشغيل</option>
                            <option value="0" <?php if (@$addons['custom1'] == '0') echo 'selected'; ?>>إيقاف</option>
                        </select>
                    </div>

                    <div class="setting_element">
                        <p class="label">من المسموح له بتمديد الغلاف؟ (صاحب البروفايل)</p>
                        <select id="set_fc_rank">
                            <?php 
                            $saved_rank = isset($addons['custom4']) ? $addons['custom4'] : 1;
                            echo listRank($saved_rank, 1); 
                            ?>
                        </select>
                    </div>

                    <div class="setting_element">
                        <p class="label">شكل حواف وزوايا البروفايل</p>
                        <select id="set_fc_radius">
                            <option value="1" <?php if (@$addons['custom3'] == '1' || empty(@$addons['custom3'])) echo 'selected'; ?>>زوايا منحنية (دائرية)</option>
                            <option value="0" <?php if (@$addons['custom3'] == '0') echo 'selected'; ?>>زوايا قائمة (حادة)</option>
                        </select>
                    </div>
                    
                    <!-- صندوق طول البروفايل الجديد -->
                    <div class="setting_element">
                        <p class="label">طول البروفايل (بكسل)</p>
                        <input type="number" id="set_fc_profile_height" class="full_input" value="<?php echo $profile_height; ?>">
                    </div>

                    <button onclick="save_full_cover();" type="button" class="tmargin10 reg_button theme_btn"><i class="fa fa-floppy-o"></i> حفظ التعديلات</button>
                </div>

                
                <div id="fc_avatar" class="tab_zone hide_zone">
                    
                    <div class="setting_element">
                        <p class="label">من المسموح له بتغيير مكان وشكل صورته؟ (صاحب البروفايل)</p>
                        <select id="set_fc_avatar_rank">
                            <?php echo listRank($saved_avatar_rank, 1); ?>
                        </select>
                    </div>

                    <div class="setting_element">
                        <p class="label">موقع الصورة الشخصية (الأفاتار)</p>
                        <select id="set_fc_avatar_pos">
                            <option value="center" <?php if ($saved_pos == 'center') echo 'selected'; ?>>في الوسط (الافتراضي)</option>
                            <option value="right" <?php if ($saved_pos == 'right') echo 'selected'; ?>>في اليمين</option>
                            <option value="left" <?php if ($saved_pos == 'left') echo 'selected'; ?>>في اليسار</option>
                        </select>
                    </div>
                    
                    <div class="setting_element">
                        <p class="label">شكل الصورة الشخصية</p>
                        <select id="set_fc_avatar_shape">
                            <option value="circle" <?php if ($saved_shape == 'circle') echo 'selected'; ?>>صورة دائرية (الافتراضي)</option>
                            <option value="rounded" <?php if ($saved_shape == 'rounded') echo 'selected'; ?>>مربعة بحواف منحنية</option>
                            <option value="square" <?php if ($saved_shape == 'square') echo 'selected'; ?>>مربعة بزوايا حادة</option>
                        </select>
                    </div>

                    
                    <div class="setting_element">
                        <p class="label">حجم الصورة في البروفايل (بكسل)</p>
                        <input type="number" id="set_fc_size_profile" class="full_input" value="<?php echo $size_profile; ?>">
                    </div>
                    <div class="setting_element">
                        <p class="label">حجم الصورة في المحادثة العامة (بكسل)</p>
                        <input type="number" id="set_fc_size_chat" class="full_input" value="<?php echo $size_chat; ?>">
                    </div>
                    <div class="setting_element">
                        <p class="label">حجم الصورة في قائمة الزوار (بكسل)</p>
                        <input type="number" id="set_fc_size_list" class="full_input" value="<?php echo $size_list; ?>">
                    </div>

                    <button onclick="save_full_cover();" type="button" class="tmargin10 reg_button theme_btn"><i class="fa fa-floppy-o"></i> حفظ التعديلات</button>
                </div>

            </div>
        </div>
        <div class="config_section">
            <script data-cfasync="false" type="text/javascript">
                save_full_cover = function() {
                    $.post('addons/full_cover/system/action.php', {
                        fc_status: $('#set_fc_status').val(),
                        fc_opacity: '0',
                        fc_radius: $('#set_fc_radius').val(),
                        fc_rank: $('#set_fc_rank').val(),
                        fc_avatar_pos: $('#set_fc_avatar_pos').val(),
                        fc_avatar_shape: $('#set_fc_avatar_shape').val(),
                        fc_avatar_rank: $('#set_fc_avatar_rank').val(),
                        fc_size_profile: $('#set_fc_size_profile').val(),
                        fc_size_chat: $('#set_fc_size_chat').val(),
                        fc_size_list: $('#set_fc_size_list').val(),
                        fc_profile_height: $('#set_fc_profile_height').val() // تم إضافة هذا السطر لإرسال القيمة
                    }, function(response) {
                        callSaved(system.saved, 1);
                    }); 
                }
            </script>
        </div>
    </div>
</div>
