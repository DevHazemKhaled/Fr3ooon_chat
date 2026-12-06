<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

// بناء العمود في قاعدة البيانات إجبارياً عند فتح اللوحة
$check_avatar_gif = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'n_avatar_gif'");
if($check_avatar_gif && $check_avatar_gif->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `n_avatar_gif` VARCHAR(255) NOT NULL DEFAULT ''");
}

$avatar_gif_dir = __DIR__ . '/../../vipaddons/avatar_gif/';
if (!is_dir($avatar_gif_dir)) { @mkdir($avatar_gif_dir, 0777, true); }

if(isset($_POST['remove_avatar_gif'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    $mysqli->query("UPDATE boom_users_vip SET n_avatar_gif='' WHERE uid = '$target'");
    echo 1;
    die();
}

if(isset($_POST['save_avatar_gif'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    
    if(isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] == 0){
        $info = pathinfo($_FILES['avatar_file']['name']);
        $ext = strtolower($info['extension']);
        
        if(in_array($ext, ['png','gif','webp','jpg','jpeg'])){
            $new_name = 'avgif_' . $target . '_' . time() . '.' . $ext;
            if(move_uploaded_file($_FILES['avatar_file']['tmp_name'], $avatar_gif_dir . $new_name)){
                $eff_url = 'vipaddons/avatar_gif/' . $new_name;
                
                $check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target'");
                if($check->num_rows > 0){
                    $mysqli->query("UPDATE boom_users_vip SET n_avatar_gif='$eff_url' WHERE uid = '$target'");
                } else {
                    $mysqli->query("INSERT INTO boom_users_vip (uid, n_avatar_gif) VALUES ('$target', '$eff_url')");
                }
                echo 1;
                die();
            }
        }
    }
    echo 0;
    die();
}

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_eff = $mysqli->query("SELECT n_avatar_gif FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$eff = ($get_eff && $get_eff->num_rows > 0) ? $get_eff->fetch_assoc() : array('n_avatar_gif'=>'');
$current_avatar = $eff['n_avatar_gif'];
?>
<div class="modal_content">
    <div id="form_avatar_gif">
        <input type="hidden" id="target_id_avgif" value="<?php echo $target_id; ?>">
        
        <div class="preview_zone text_center">
            <h3 class="proicon" style="color:#2ecc71;"><i class="fa fa-user-circle"></i> صورة شخصية متحركة</h3>
            
            <div style="margin:20px auto; width:120px; height:120px; border-radius:50%; overflow:hidden; border:3px solid #2ecc71; box-shadow:0 4px 10px rgba(0,0,0,0.2);">
                <img id="live_avgif_preview" src="<?php echo $current_avatar ?: 'default_images/avatar/default_avatar.png'; ?>" style="width:100%; height:100%; object-fit:cover;">
            </div>
        </div>
        
        <div class="user_edit_color tpad15">
            <div class="setting_element">
                <p class="label">رفع صورة (GIF, WEBP, PNG, JPG)</p>
                <input type="file" id="avgif_file" accept="image/gif,image/webp,image/png,image/jpeg" class="full_input">
            </div>
            
            <div class="setting_element tpad15">
                <button id="clear_avatar_gif" class="reg_button delete_btn full_input"><i class="fa fa-trash"></i> إزالة واسترجاع الصورة الافتراضية</button>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_avatar_gif" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ الصورة</button>
</div>
<script>
$('#avgif_file').on('change', function(e) {
    if(e.target.files && e.target.files[0]) {
        var file = e.target.files[0];
        var url = URL.createObjectURL(file);
        $('#live_avgif_preview').attr('src', url);
    }
});

$('#clear_avatar_gif').click(function(){
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الإزالة...'); 
    var target = $('#target_id_avgif').val(); 
    
    $.post('system/box/avatar_gif_edit.php', { target: target, remove_avatar_gif: 1, token: utk }, function(response){
        if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
        else { alert('خطأ في الإزالة!'); $('#clear_avatar_gif').prop('disabled', false).html('<i class="fa fa-trash"></i> إزالة الصورة'); }
    });
});

$('#save_avatar_gif').click(function(){ 
    var fileInput = $('#avgif_file')[0].files[0];
    if(!fileInput) { alert('الرجاء اختيار صورة أولاً'); return; }
    
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_avgif').val(); 
    
    var formData = new FormData();
    formData.append('target', target);
    formData.append('save_avatar_gif', 1);
    formData.append('token', utk);
    formData.append('avatar_file', fileInput);
    
    $.ajax({
        url: 'system/box/avatar_gif_edit.php', type: 'POST', data: formData, processData: false, contentType: false,
        success: function(response){
            if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
            else { alert('خطأ في الحفظ!'); $('#save_avatar_gif').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ الصورة'); }
        }
    });
});
</script>
<?php echo boomOverModal(clean()); ?>