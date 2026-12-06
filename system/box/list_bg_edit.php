<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

$list_bg_dir = __DIR__ . '/../../vipaddons/list_bg/';

if(isset($_POST['save_list_bg_action'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    
    $c1 = $mysqli->real_escape_string($_POST['c1']);
    $c2 = $mysqli->real_escape_string($_POST['c2']);
    $sType = (int)$_POST['sType'];
    $sColor = $mysqli->real_escape_string($_POST['sColor']);
    $remove_img = isset($_POST['remove_img']) ? (int)$_POST['remove_img'] : 0;
    
    $img_query = "";
    if(isset($_FILES['list_bg_file']) && $_FILES['list_bg_file']['error'] == 0){
        $info = pathinfo($_FILES['list_bg_file']['name']);
        $ext = strtolower($info['extension']);
        if(in_array($ext, ['png','jpg','jpeg','gif','webp','svg'])){
            $new_name = 'lbg_' . $target . '_' . time() . '.' . $ext;
            if(move_uploaded_file($_FILES['list_bg_file']['tmp_name'], $list_bg_dir . $new_name)){
                $img_url = 'vipaddons/list_bg/' . $new_name;
                $img_query = ", l_bg_img='$img_url'";
            }
        }
    } else if($remove_img == 1) {
        $img_query = ", l_bg_img=''";
    }
    
    $check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target'");
    if($check->num_rows > 0){
        $mysqli->query("UPDATE boom_users_vip SET l_bg_c1='$c1', l_bg_c2='$c2', l_bg_s_type='$sType', l_bg_s_color='$sColor' $img_query WHERE uid = '$target'");
    } else {
        $img_insert_col = ""; $img_insert_val = "";
        if($img_query != ""){
            preg_match("/l_bg_img='(.*?)'/", $img_query, $matches);
            if(isset($matches[1])){
                $img_insert_col = ", l_bg_img";
                $img_insert_val = ", '" . $matches[1] . "'";
            }
        }
        $mysqli->query("INSERT INTO boom_users_vip (uid, l_bg_c1, l_bg_c2, l_bg_s_type, l_bg_s_color $img_insert_col) VALUES ('$target', '$c1', '$c2', '$sType', '$sColor' $img_insert_val)");
    }
    echo 1;
    die();
}

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_bg = $mysqli->query("SELECT l_bg_c1, l_bg_c2, l_bg_s_type, l_bg_s_color, l_bg_img FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$b = ($get_bg && $get_bg->num_rows > 0) ? $get_bg->fetch_assoc() : array('l_bg_c1'=>'', 'l_bg_c2'=>'', 'l_bg_s_type'=>0, 'l_bg_s_color'=>'', 'l_bg_img'=>'');

$current_c1 = $b['l_bg_c1'];
$current_c2 = $b['l_bg_c2'];
$current_s_type = (int)$b['l_bg_s_type'];
$current_s_color = $b['l_bg_s_color'];
$current_img = $b['l_bg_img'];
?>
<div class="modal_content">
    <div id="form_list_bg">
        <input type="hidden" id="target_id_list_bg" value="<?php echo $target_id; ?>">
        
        <div class="preview_zone text_center">
            <h3 class="proicon"><i class="fa fa-list-alt"></i> خلفية القائمة (لون / صورة)</h3>
            
            <div style="margin:20px 0; padding:20px; background:rgba(0,0,0,0.08); border-radius:10px; display:flex; justify-content:center; overflow:hidden;">
                <div id="live_list_bg_preview" style="display:flex; align-items:center; padding:8px 15px; border-radius:12px; width:100%; max-width:280px; text-align:right; box-shadow:0 1px 3px rgba(0,0,0,0.1); background:#ffffff; <?php if($current_img) echo 'background:url('.$current_img.') center/cover no-repeat;'; ?>">
                    <div style="width:45px; height:45px; border-radius:50%; background:#dcdcdc; border:2px solid #fff; margin-left:12px; flex-shrink:0;"></div>
                    <div style="flex:1;">
                        <div style="font-weight:bold; font-size:15px; color:#333; margin-bottom:2px; text-shadow:0 0 3px rgba(255,255,255,0.8);"><?php echo $data['user_name']; ?></div>
                        <div style="font-size:11px; color:#555; text-shadow:0 0 3px rgba(255,255,255,0.8);">حالة العضو والمود هنا...</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="user_edit_color tpad15">
            <div class="setting_element">
                <p class="label">صورة كخلفية للقائمة (سيتم تجاهل اللون في حال وجود صورة)</p>
                <input type="file" id="list_bg_file" accept="image/*" class="full_input">
                <div style="margin-top: 5px; text-align: right; <?php if(!$current_img) echo 'display:none;'; ?>" id="remove_img_box">
                    <label style="cursor:pointer; color:#e74c3c; font-weight:bold;">
                        <input type="checkbox" id="remove_list_img" value="1"> حذف الصورة الحالية والعودة للألوان
                    </label>
                </div>
            </div>

            <div class="setting_element">
                <p class="label">لون القائمة الأساسي</p>
                <input type="color" id="l_bg_c1" value="<?php echo $current_c1 ?: '#ffffff'; ?>" style="width:100%; height:40px; border:none; cursor:pointer;">
            </div>
            
            <div class="setting_element">
                <p class="label">تدرج لوني إضافي</p>
                <div style="display:flex; gap:10px;">
                    <input type="color" id="l_bg_c2" value="<?php echo $current_c2 ?: '#ffffff'; ?>" style="flex:1; height:40px; border:none; cursor:pointer;">
                    <button id="toggle_l_c2" class="reg_button <?php echo $current_c2 ? 'theme_btn' : 'delete_btn'; ?>" style="margin:0; min-width:80px; padding:0;">
                        <?php echo $current_c2 ? 'مفعل' : 'تعطيل'; ?>
                    </button>
                </div>
            </div>
            
            <div class="setting_element">
                <p class="label">تأثير خارجي (ظل / إشعاع)</p>
                <select id="l_bg_s_type" class="full_input">
                    <option value="0" <?php echo ($current_s_type==0)?'selected':''; ?>>بدون تأثير</option>
                    <option value="1" <?php echo ($current_s_type==1)?'selected':''; ?>>ظلال خفيفة (Shadow)</option>
                    <option value="2" <?php echo ($current_s_type==2)?'selected':''; ?>>إشعاع (Glow)</option>
                </select>
            </div>
            
            <div class="setting_element">
                <p class="label">لون التأثير</p>
                <input type="color" id="l_bg_s_color" value="<?php echo $current_s_color ?: '#000000'; ?>" style="width:100%; height:40px; border:none; cursor:pointer;">
            </div>
            
            <div class="setting_element tpad15">
                <button id="clear_all_list_bg" class="reg_button delete_btn full_input"><i class="fa fa-trash"></i> إزالة التأثير وتفريغ القائمة</button>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_btn_list_bg" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
var is_l_c2_active = <?php echo $current_c2 ? 'true' : 'false'; ?>;
var original_l_c1 = '<?php echo $current_c1; ?>';
var has_current_img = <?php echo $current_img ? 'true' : 'false'; ?>;

function updateListBgPreview() {
    if ($('#list_bg_file')[0].files.length > 0 || (has_current_img && !$('#remove_list_img').is(':checked'))) {
        return; // المراجعة الحية للصورة تعالجها دالة FileReader
    }

    var c1 = $('#l_bg_c1').val();
    var c2 = $('#l_bg_c2').val();
    var sType = $('#l_bg_s_type').val();
    var sColor = $('#l_bg_s_color').val();
    
    var finalBg = c1;
    if(is_l_c2_active) {
        finalBg = 'linear-gradient(to bottom, ' + c1 + ', ' + c2 + ')';
    }
    
    $('#live_list_bg_preview').css('background', finalBg);
    
    if(sType == '1') {
        $('#live_list_bg_preview').css('box-shadow', '2px 2px 5px ' + sColor);
    } else if(sType == '2') {
        $('#live_list_bg_preview').css('box-shadow', '0 0 8px ' + sColor + ', 0 0 15px ' + sColor);
    } else {
        $('#live_list_bg_preview').css('box-shadow', 'none');
    }
}

$('#list_bg_file').on('change', function(e) {
    if(e.target.files && e.target.files[0]) {
        var reader = new FileReader();
        reader.onload = function(ev) {
            $('#live_list_bg_preview').css('background', 'url(' + ev.target.result + ') center/cover no-repeat');
        }
        reader.readAsDataURL(e.target.files[0]);
        $('#remove_list_img').prop('checked', false);
    } else {
        updateListBgPreview();
    }
});

$('#remove_list_img').on('change', function(){
    if($(this).is(':checked')) { $('#list_bg_file').val(''); updateListBgPreview(); }
});

$('#l_bg_c1, #l_bg_c2, #l_bg_s_type, #l_bg_s_color').on('input change', updateListBgPreview);

$('#toggle_l_c2').click(function(){
    is_l_c2_active = !is_l_c2_active;
    if(is_l_c2_active) {
        $(this).removeClass('delete_btn').addClass('theme_btn').text('مفعل');
    } else {
        $(this).removeClass('theme_btn').addClass('delete_btn').text('تعطيل');
    }
    updateListBgPreview();
});

if(original_l_c1 !== '' && !has_current_img) { updateListBgPreview(); }

$('#clear_all_list_bg').click(function(){
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الإزالة...'); 
    var target = $('#target_id_list_bg').val(); 
    
    var formData = new FormData();
    formData.append('target', target);
    formData.append('save_list_bg_action', 1);
    formData.append('token', utk);
    formData.append('c1', ''); formData.append('c2', '');
    formData.append('sType', 0); formData.append('sColor', '');
    formData.append('remove_img', 1);
    
    $.ajax({
        url: 'system/box/list_bg_edit.php', type: 'POST', data: formData, processData: false, contentType: false,
        success: function(response){
            if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
            else { alert('خطأ في الإزالة!'); $('#clear_all_list_bg').prop('disabled', false).html('<i class="fa fa-trash"></i> إزالة التأثير وتفريغ القائمة'); }
        }
    });
});

$('#save_btn_list_bg').click(function(){ 
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_list_bg').val(); 
    var c1_val = $('#l_bg_c1').val();
    if(c1_val == '#ffffff' && original_l_c1 == '') { c1_val = ''; } 
    
    var formData = new FormData();
    formData.append('target', target);
    formData.append('save_list_bg_action', 1);
    formData.append('token', utk);
    formData.append('c1', c1_val);
    formData.append('c2', is_l_c2_active ? $('#l_bg_c2').val() : '');
    formData.append('sType', $('#l_bg_s_type').val());
    formData.append('sColor', $('#l_bg_s_color').val());
    formData.append('remove_img', $('#remove_list_img').is(':checked') ? 1 : 0);
    
    var fileInput = $('#list_bg_file')[0].files[0];
    if(fileInput) { formData.append('list_bg_file', fileInput); }
    
    $.ajax({
        url: 'system/box/list_bg_edit.php', type: 'POST', data: formData, processData: false, contentType: false,
        success: function(response){
            if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
            else { alert('خطأ في الحفظ!'); $('#save_btn_list_bg').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ التعديلات'); }
        }
    });
});
</script>
<?php echo boomOverModal(clean()); ?>