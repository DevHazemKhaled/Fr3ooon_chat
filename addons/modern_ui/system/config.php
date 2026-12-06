<?php
$load_addons = 'modern_ui';
require('../../../system/config_addons.php');
if (!boomAllow(100)) { die(); }

$mui_set = addonsDetails('modern_ui');
$addon_status = !empty($mui_set) ? (int)$mui_set['custom1'] : 1;
$current_font = !empty($mui_set['custom2']) ? $mui_set['custom2'] : '';

$btn_data = array();
$top_options = '';
$bot_options = '';

$q = $mysqli->query("SELECT * FROM boom_modern_ui_btns ORDER BY b_order ASC");
if($q){ 
    while($r = $q->fetch_assoc()){ 
        $t = htmlspecialchars_decode($r['b_title'], ENT_QUOTES);
        $btn_data[$r['b_key']] = [
            'title' => $t, 'icon' => htmlspecialchars_decode($r['b_icon'], ENT_QUOTES), 'action'=> htmlspecialchars_decode($r['b_action'], ENT_QUOTES),
            'title_reg' => htmlspecialchars_decode($r['b_title_reg'], ENT_QUOTES), 'icon_reg' => htmlspecialchars_decode($r['b_icon_reg'], ENT_QUOTES), 'action_reg'=> htmlspecialchars_decode($r['b_action_reg'], ENT_QUOTES),
            'status' => (int)$r['b_status']
        ];
        
        $opt = '<option value="'.$r['b_key'].'">'.$t.'</option>';
        if($r['b_group'] == 'top') { $top_options .= $opt; } else { $bot_options .= $opt; }
    } 
}
?>
<?php echo elementTitle('إعدادات الواجهة الحديثة', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    <div class="page_element">
        <div class="setting_element">
            <p class="label">تفعيل الواجهة الحديثة</p>
            <select id="mui_status" class="full_input">
                <option value="1" <?php if($addon_status == 1) echo 'selected'; ?>>مفعل</option>
                <option value="0" <?php if($addon_status == 0) echo 'selected'; ?>>معطل</option>
            </select>
        </div>
        <div class="form_control">
            <button onclick="saveMainStatus();" type="button" class="reg_button ok_btn"><i class="fa fa-floppy-o"></i> حفظ الحالة</button>
        </div>

        <div class="setting_element back_box" style="margin-top: 20px; padding: 15px; border-radius: 8px; border: 1px solid var(--border);">
            <p class="label bold theme_co"><i class="fa fa-font"></i> تخصيص خط الأزرار</p>
            <div id="font_status_text">
                <?php if($current_font): ?> <p style="color: green; font-size: 13px; margin-bottom: 10px;">✅ يوجد خط مخصص نشط حالياً.</p>
                <?php else: ?> <p style="color: gray; font-size: 13px; margin-bottom: 10px;">الخط الافتراضي للشات هو النشط.</p> <?php endif; ?>
            </div>
            <input type="file" id="mui_font_file" accept=".ttf,.otf,.woff,.woff2" class="full_input" style="padding: 5px;">
            <div style="display: flex; gap: 10px; margin-top: 10px;">
                <button onclick="uploadCustomFont();" type="button" class="reg_button ok_btn" style="flex: 1;"><i class="fa fa-upload"></i> رفع وتطبيق الخط</button>
                <button id="btn_remove_font" onclick="removeCustomFont();" type="button" class="reg_button default_btn" style="flex: 1; color: #e74c3c; <?php if(!$current_font) echo 'display:none;'; ?>"><i class="fa fa-trash"></i> حذف الخط</button>
            </div>
        </div>

        <div class="setting_element" style="margin-top: 20px;">
            <button onclick="$('#btn_editor').slideToggle();" type="button" class="reg_button default_btn" style="width: 100%;"><i class="fa fa-pencil"></i> محرر الأزرار</button>
        </div>

        <div id="btn_editor" class="setting_element back_box" style="display: none; padding: 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 15px;">
            <p class="label">اختر الزر للتعديل:</p>
            <select id="btn_selector" class="full_input" onchange="loadBtnData();">
                <option value="" disabled selected>-- اضغط لاختيار الزر --</option>
                <optgroup label="أزرار البار العلوي (الترتيب الفعلي)">
                    <?php echo $top_options; ?>
                </optgroup>
                <optgroup label="أزرار البار السفلي (الترتيب الفعلي)">
                    <?php echo $bot_options; ?>
                </optgroup>
            </select>

            <div id="btn_fields" style="display: none; margin-top: 15px;">
                
                <div style="background: rgba(0,0,0,0.08); padding: 10px; border-radius: 5px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;">
                    <p class="label bold theme_co" style="margin:0;">🔄 ترتيب الزر:</p>
                    <div>
                        <button onclick="moveBtnOrder('right');" type="button" class="reg_button default_btn" style="padding: 5px 10px;" title="نقله لليمين"><i class="fa fa-arrow-right"></i> يمين</button>
                        <button onclick="moveBtnOrder('left');" type="button" class="reg_button default_btn" style="padding: 5px 10px;" title="نقله لليسار"><i class="fa fa-arrow-left"></i> يسار</button>
                    </div>
                </div>

                <div style="background: rgba(0,0,0,0.05); padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <p class="label bold theme_co">👁️ حالة الزر بالشات:</p>
                    <select id="edit_btn_status" class="full_input">
                        <option value="1">مرئي (ظاهر)</option>
                        <option value="0">مخفي</option>
                    </select>
                </div>
                
                <div style="background: rgba(0,0,0,0.05); padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <p class="label bold theme_co">👤 ما يراه الزائر (Guest):</p>
                    <input type="text" id="edit_name" class="full_input" placeholder="اسم الزر">
                    <input type="text" id="edit_icon" class="full_input" dir="ltr" style="text-align: left; margin-top:5px;" placeholder="fa-icon">
                    <input type="text" id="edit_action" class="full_input" dir="ltr" style="text-align: left; margin-top:5px;" placeholder="Action">
                </div>

                <div style="background: rgba(0,0,0,0.05); padding: 10px; border-radius: 5px;">
                    <p class="label bold theme_co">🌟 ما يراه العضو المسجل:</p>
                    <input type="text" id="edit_name_reg" class="full_input" placeholder="اسم الزر">
                    <input type="text" id="edit_icon_reg" class="full_input" dir="ltr" style="text-align: left; margin-top:5px;" placeholder="fa-icon">
                    <input type="text" id="edit_action_reg" class="full_input" dir="ltr" style="text-align: left; margin-top:5px;" placeholder="Action">
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 15px;">
                    <button onclick="saveSingleBtn();" type="button" class="reg_button ok_btn" style="flex: 1; font-size: 18px;"><i class="fa fa-check"></i></button>
                    <button onclick="$('#btn_fields').slideUp(); $('#btn_selector').val('');" type="button" class="reg_button default_btn" style="flex: 1; font-size: 18px; color: #e74c3c;"><i class="fa fa-times"></i></button>
                </div>
            </div>
        </div>
    </div>
    
    <script data-cfasync="false">
    var btnDb = <?php echo json_encode($btn_data, JSON_UNESCAPED_UNICODE); ?>;

    function saveMainStatus() { $.post('addons/modern_ui/system/action.php', { save_main: 1, status: $('#mui_status').val(), token: utk }, function(res) { if($.trim(res) === '1') { callSaved('تم حفظ حالة الواجهة', 1); } }); }

    function moveBtnOrder(direction) {
        var key = $('#btn_selector').val();
        if(!key) return;
        $.post('addons/modern_ui/system/action.php', { move_btn: 1, btn_key: key, dir: direction, token: utk }, function(res) {
            if($.trim(res) === '1') { 
                callSaved('تم النقل بنجاح! حدث الشات لترى التغيير', 1); 
                // لا يوجد loadLob هنا، لذلك ستبقى في اللوحة!
            }
        });
    }

    function uploadCustomFont() {
        var file_data = $('#mui_font_file').prop('files')[0];
        if(!file_data) { callSaved('الرجاء اختيار ملف خط أولاً', 3); return; }
        var form_data = new FormData(); form_data.append('font_file', file_data); form_data.append('action', 'upload_font'); form_data.append('token', utk);
        $.ajax({ url: 'addons/modern_ui/system/action.php', dataType: 'text', cache: false, contentType: false, processData: false, data: form_data, type: 'post',
            success: function(res){
                if($.trim(res) == '1') { callSaved('تم رفع الخط', 1); $('#font_status_text').html('<p style="color: green; font-size: 13px; margin-bottom: 10px;">✅ يوجد خط مخصص نشط حالياً.</p>'); $('#btn_remove_font').show(); $('#mui_font_file').val(''); } 
                else { callSaved('صيغة غير مدعومة', 3); }
            }
        });
    }

    function removeCustomFont() {
        if(confirm('هل أنت متأكد من حذف الخط؟')) {
            $.post('addons/modern_ui/system/action.php', { action: 'remove_font', token: utk }, function(res) {
                if($.trim(res) == '1') { callSaved('تم حذف الخط', 1); $('#font_status_text').html('<p style="color: gray; font-size: 13px; margin-bottom: 10px;">الخط الافتراضي للشات هو النشط.</p>'); $('#btn_remove_font').hide(); }
            });
        }
    }

    function loadBtnData() {
        var key = $('#btn_selector').val();
        if(key && btnDb[key]) {
            $('#edit_name').val(btnDb[key].title); $('#edit_icon').val(btnDb[key].icon); $('#edit_action').val(btnDb[key].action);
            $('#edit_name_reg').val(btnDb[key].title_reg); $('#edit_icon_reg').val(btnDb[key].icon_reg); $('#edit_action_reg').val(btnDb[key].action_reg);
            $('#edit_btn_status').val(btnDb[key].status);
            $('#btn_fields').slideDown();
        }
    }

    function saveSingleBtn() {
        var key = $('#btn_selector').val();
        var title = $('#edit_name').val(); var icon = $('#edit_icon').val(); var action = $('#edit_action').val();
        var title_reg = $('#edit_name_reg').val(); var icon_reg = $('#edit_icon_reg').val(); var action_reg = $('#edit_action_reg').val();
        var status = $('#edit_btn_status').val();
        
        $.post('addons/modern_ui/system/action.php', {
            edit_btn: 1, btn_key: key, title: title, icon: icon, action: action, title_reg: title_reg, icon_reg: icon_reg, action_reg: action_reg, btn_status: status, token: utk
        }, function(res) {
            if($.trim(res) === '1') { 
                btnDb[key].title = title; btnDb[key].icon = icon; btnDb[key].action = action; btnDb[key].title_reg = title_reg; btnDb[key].icon_reg = icon_reg; btnDb[key].action_reg = action_reg; btnDb[key].status = status;
                callSaved('تم التعديل بنجاح', 1); $('#btn_fields').slideUp(); $('#btn_selector').val('');
            } else { callSaved('حدث خطأ', 3); }
        });
    }
    </script>
</div>
