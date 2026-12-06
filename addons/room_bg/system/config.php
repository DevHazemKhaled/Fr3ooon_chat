<?php
$load_addons = 'room_bg';
require('../../../system/config_addons.php');
if (!boomAllow(100)) { die(); }

$addon_set = addonsDetails('room_bg');
$addon_status = !empty($addon_set) ? (int)$addon_set['custom1'] : 1;
// سحب قيمة الشفافية (وإذا كانت فارغة نضع 85 كافتراضي)
$addon_opacity = (isset($addon_set['custom2']) && $addon_set['custom2'] !== '') ? (int)$addon_set['custom2'] : 85;

$rooms_options = '';
$q_rooms = $mysqli->query("SELECT room_id, room_name FROM boom_rooms ORDER BY room_id ASC");
if($q_rooms){
    while($r = $q_rooms->fetch_assoc()){
        $r_name = htmlspecialchars_decode($r['room_name'], ENT_QUOTES);
        $rooms_options .= '<option value="'.$r['room_id'].'">'.$r_name.'</option>';
    }
}

$bgs = array();
$q_bgs = $mysqli->query("SELECT room_id, bg_url FROM boom_room_backgrounds");
if($q_bgs){
    while($b = $q_bgs->fetch_assoc()){
        $bgs[$b['room_id']] = $b['bg_url'];
    }
}
?>
<?php echo elementTitle('إعدادات خلفيات الغرف', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    <div class="page_element">
        
        <div class="setting_element back_box" style="padding: 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 20px;">
            <p class="label bold theme_co">إعدادات الإضافة الأساسية</p>
            
            <p class="label" style="margin-top: 10px;">تفعيل إضافة خلفيات الغرف:</p>
            <select id="rbg_status" class="full_input">
                <option value="1" <?php if($addon_status == 1) echo 'selected'; ?>>مفعل</option>
                <option value="0" <?php if($addon_status == 0) echo 'selected'; ?>>معطل</option>
            </select>

            <p class="label" style="margin-top: 15px;">درجة الشفافية (لون الشات فوق الصورة): <span id="opacity_val_text" style="color:var(--theme); font-weight:bold;"><?php echo $addon_opacity; ?>%</span></p>
            <input type="range" id="rbg_opacity" min="0" max="100" value="<?php echo $addon_opacity; ?>" class="full_input" style="padding: 0; cursor: pointer;" oninput="$('#opacity_val_text').text(this.value + '%');">
            <p class="sub_text" style="font-size: 11px;">(0% شفاف بالكامل والصورة واضحة جداً — 100% لون ساطع يخفي الصورة)</p>
            
            <div class="form_control" style="margin-top: 15px;">
                <button onclick="saveRbgMain();" type="button" class="reg_button ok_btn"><i class="fa fa-floppy-o"></i> حفظ الإعدادات</button>
            </div>
        </div>

        <div class="setting_element back_box" style="padding: 15px; border-radius: 8px; border: 1px solid var(--border);">
            <p class="label bold theme_co"><i class="fa fa-image"></i> تخصيص خلفية لكل غرفة</p>
            
            <p class="label">اختر الغرفة:</p>
            <select id="rbg_room_selector" class="full_input" onchange="loadRoomBgData();">
                <option value="" disabled selected>-- اضغط لاختيار الغرفة --</option>
                <?php echo $rooms_options; ?>
            </select>

            <div id="rbg_editor_fields" style="display: none; margin-top: 15px;">
                <div id="rbg_status_text"></div>
                
                <div id="rbg_preview" style="display:none; margin-bottom: 15px; text-align: center;">
                    <img id="rbg_preview_img" src="" style="max-width: 100%; max-height: 150px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
                </div>

                <p class="label">رفع صورة جديدة:</p>
                <input type="file" id="rbg_file" accept=".jpg,.jpeg,.png,.gif,.webp" class="full_input" style="padding: 5px;">
                
                <div style="display: flex; gap: 10px; margin-top: 15px;">
                    <button onclick="uploadRoomBg();" type="button" class="reg_button ok_btn" style="flex: 1;"><i class="fa fa-upload"></i> رفع وتطبيق</button>
                    <button id="btn_remove_rbg" onclick="removeRoomBg();" type="button" class="reg_button default_btn" style="flex: 1; color: #e74c3c; display:none;"><i class="fa fa-trash"></i> حذف الخلفية</button>
                </div>
            </div>
        </div>
    </div>
    
    <script data-cfasync="false">
    var roomBgsDb = <?php echo json_encode($bgs); ?>;

    function saveRbgMain() {
        $.post('addons/room_bg/system/action.php', {
            action: 'save_main', 
            status: $('#rbg_status').val(), 
            opacity: $('#rbg_opacity').val(),
            token: utk
        }, function(res) {
            if($.trim(res) === '1') { callSaved('تم حفظ الإعدادات بنجاح', 1); }
        });
    }

    function loadRoomBgData() {
        var roomId = $('#rbg_room_selector').val();
        if(roomId) {
            $('#rbg_editor_fields').slideDown();
            $('#rbg_file').val('');
            
            if(roomBgsDb[roomId]) {
                var imgUrl = 'addons/room_bg/pic/' + roomBgsDb[roomId];
                $('#rbg_status_text').html('<p style="color: green; font-size: 13px; margin-bottom: 10px;">✅ توجد خلفية مخصصة لهذه الغرفة.</p>');
                $('#rbg_preview_img').attr('src', imgUrl);
                $('#rbg_preview').show();
                $('#btn_remove_rbg').show();
            } else {
                $('#rbg_status_text').html('<p style="color: gray; font-size: 13px; margin-bottom: 10px;">لا توجد خلفية مخصصة. سيتم عرض خلفية الثيم الافتراضية.</p>');
                $('#rbg_preview').hide();
                $('#btn_remove_rbg').hide();
            }
        }
    }

    function uploadRoomBg() {
        var roomId = $('#rbg_room_selector').val();
        var file_data = $('#rbg_file').prop('files')[0];
        
        if(!roomId) { callSaved('الرجاء اختيار الغرفة أولاً', 3); return; }
        if(!file_data) { callSaved('الرجاء اختيار صورة لرفعها', 3); return; }
        
        var form_data = new FormData();
        form_data.append('bg_file', file_data);
        form_data.append('room_id', roomId);
        form_data.append('action', 'upload_bg');
        form_data.append('token', utk);
        
        callSaved('جاري الرفع...', 1);
        
        $.ajax({
            url: 'addons/room_bg/system/action.php',
            dataType: 'text',
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function(res){
                res = $.trim(res);
                if(res === '0' || res === 'error') { 
                    callSaved('صيغة الملف غير مدعومة أو فشل الرفع', 3); 
                } else { 
                    callSaved('تم الرفع بنجاح!', 1); 
                    roomBgsDb[roomId] = res; 
                    loadRoomBgData(); 
                }
            }
        });
    }

    function removeRoomBg() {
        var roomId = $('#rbg_room_selector').val();
        if(!roomId) return;
        
        if(confirm('هل أنت متأكد من حذف الخلفية المخصصة لهذه الغرفة؟')) {
            $.post('addons/room_bg/system/action.php', { action: 'remove_bg', room_id: roomId, token: utk }, function(res) {
                if($.trim(res) == '1') { 
                    callSaved('تم الحذف بنجاح.', 1); 
                    delete roomBgsDb[roomId];
                    loadRoomBgData(); 
                }
            });
        }
    }
    </script>
</div>
