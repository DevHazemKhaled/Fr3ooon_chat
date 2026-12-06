<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

// البناء التلقائي لقاعدة البيانات
$check_effect = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'p_effect'");
if($check_effect && $check_effect->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_effect` VARCHAR(255) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_effect_type` VARCHAR(20) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_effect_opacity` VARCHAR(10) NOT NULL DEFAULT '0.5'");
}

$effect_dir = __DIR__ . '/../../vipaddons/profile_effects/';
if (!is_dir($effect_dir)) { @mkdir($effect_dir, 0777, true); }

if(isset($_POST['remove_effect_action'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    $mysqli->query("UPDATE boom_users_vip SET p_effect='', p_effect_type='', p_effect_opacity='0.5' WHERE uid = '$target'");
    echo 1;
    die();
}

if(isset($_POST['save_effect_action'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    
    $opacity = escape($_POST['opacity']);
    $img_query = "";
    
    if(isset($_FILES['effect_file']) && $_FILES['effect_file']['error'] == 0){
        $info = pathinfo($_FILES['effect_file']['name']);
        $ext = strtolower($info['extension']);
        $type = in_array($ext, ['mp4', 'webm', 'ogg']) ? 'video' : 'image';
        
        if(in_array($ext, ['png','gif','webp','mp4','webm','ogg'])){
            $new_name = 'peff_' . $target . '_' . time() . '.' . $ext;
            if(move_uploaded_file($_FILES['effect_file']['tmp_name'], $effect_dir . $new_name)){
                $eff_url = 'vipaddons/profile_effects/' . $new_name;
                $img_query = ", p_effect='$eff_url', p_effect_type='$type'";
            }
        }
    }
    
    $check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target'");
    if($check->num_rows > 0){
        $mysqli->query("UPDATE boom_users_vip SET p_effect_opacity='$opacity' $img_query WHERE uid = '$target'");
    } else {
        $insert_cols = ""; $insert_vals = "";
        if($img_query != ""){
            preg_match("/p_effect='(.*?)', p_effect_type='(.*?)'/", $img_query, $matches);
            if(isset($matches[1]) && isset($matches[2])){
                $insert_cols = ", p_effect, p_effect_type";
                $insert_vals = ", '" . $matches[1] . "', '" . $matches[2] . "'";
            }
        }
        $mysqli->query("INSERT INTO boom_users_vip (uid, p_effect_opacity $insert_cols) VALUES ('$target', '$opacity' $insert_vals)");
    }
    echo 1;
    die();
}

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_eff = $mysqli->query("SELECT p_effect, p_effect_type, p_effect_opacity FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$eff = ($get_eff && $get_eff->num_rows > 0) ? $get_eff->fetch_assoc() : array('p_effect'=>'', 'p_effect_type'=>'', 'p_effect_opacity'=>'0.5');

$current_effect = $eff['p_effect'];
$current_type = $eff['p_effect_type'];
$current_opacity = $eff['p_effect_opacity'];
?>
<div class="modal_content">
    <div id="form_profile_effect">
        <input type="hidden" id="target_id_effect" value="<?php echo $target_id; ?>">
        
        <div class="preview_zone text_center">
            <h3 class="proicon" style="color:#ff007f;"><i class="fa fa-magic"></i> إيفكت البروفايل (تأثير متحرك)</h3>
            
            <div id="live_effect_container" style="margin:20px auto; padding:20px; background:linear-gradient(135deg, #2c3e50, #3498db); border-radius:10px; display:flex; justify-content:center; align-items:center; overflow:hidden; position:relative; width: 100%; max-width: 300px; height: 180px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                <div style="position:relative; z-index:2; text-align:center;">
                    <div style="width:60px; height:60px; border-radius:50%; background:#fff; margin:0 auto 10px;"></div>
                    <div style="font-weight:bold; font-size:16px; color:#fff; text-shadow:1px 1px 2px #000;"><?php echo $data['user_name']; ?></div>
                    <div style="font-size:12px; color:#ddd; text-shadow:1px 1px 2px #000;">معاينة الإيفكت الخاص بك</div>
                </div>
                
                <div id="live_effect_preview" style="position:absolute; top:0; left:0; width:100%; height:100%; z-index:5; pointer-events:none; opacity:<?php echo $current_opacity; ?>;">
                    <?php if($current_effect): ?>
                        <?php if($current_type == 'video'): ?>
                            <video autoplay loop muted playsinline style="width:100%; height:100%; object-fit:cover;"><source src="<?php echo $current_effect; ?>" type="video/mp4"></video>
                        <?php else: ?>
                            <img src="<?php echo $current_effect; ?>" style="width:100%; height:100%; object-fit:cover;">
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="user_edit_color tpad15">
            <div class="setting_element">
                <p class="label">رفع تأثير (صورة GIF أو فيديو MP4/WebM)</p>
                <input type="file" id="effect_file" accept="image/gif,image/png,image/webp,video/mp4,video/webm" class="full_input">
            </div>

            <div class="setting_element">
                <p class="label">مستوى الشفافية (Opacity): <span id="opacity_val_display"><?php echo $current_opacity; ?></span></p>
                <input type="range" id="effect_opacity" min="0.1" max="1.0" step="0.1" value="<?php echo $current_opacity; ?>" style="width: 100%; cursor: pointer;">
            </div>
            
            <div class="setting_element tpad15">
                <button id="clear_profile_effect" class="reg_button delete_btn full_input"><i class="fa fa-trash"></i> إزالة الإيفكت نهائياً</button>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_profile_effect" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('#effect_opacity').on('input', function() {
    var val = $(this).val();
    $('#opacity_val_display').text(val);
    $('#live_effect_preview').css('opacity', val);
});

$('#effect_file').on('change', function(e) {
    if(e.target.files && e.target.files[0]) {
        var file = e.target.files[0];
        var url = URL.createObjectURL(file);
        var isVideo = file.type.indexOf('video') !== -1;
        
        $('#live_effect_preview').empty();
        if(isVideo) {
            $('#live_effect_preview').html('<video autoplay loop muted playsinline style="width:100%; height:100%; object-fit:cover;"><source src="'+url+'" type="'+file.type+'"></video>');
        } else {
            $('#live_effect_preview').html('<img src="'+url+'" style="width:100%; height:100%; object-fit:cover;">');
        }
    }
});

$('#clear_profile_effect').click(function(){
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الإزالة...'); 
    var target = $('#target_id_effect').val(); 
    
    $.post('system/box/profile_effect_edit.php', { target: target, remove_effect_action: 1, token: utk }, function(response){
        if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
        else { alert('خطأ في الإزالة!'); $('#clear_profile_effect').prop('disabled', false).html('<i class="fa fa-trash"></i> إزالة الإيفكت نهائياً'); }
    });
});

$('#save_profile_effect').click(function(){ 
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_effect').val(); 
    var opacity = $('#effect_opacity').val();
    
    var formData = new FormData();
    formData.append('target', target);
    formData.append('save_effect_action', 1);
    formData.append('token', utk);
    formData.append('opacity', opacity);
    
    var fileInput = $('#effect_file')[0].files[0];
    if(fileInput) { formData.append('effect_file', fileInput); }
    
    $.ajax({
        url: 'system/box/profile_effect_edit.php', type: 'POST', data: formData, processData: false, contentType: false,
        success: function(response){
            if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
            else { alert('خطأ في الحفظ!'); $('#save_profile_effect').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ التعديلات'); }
        }
    });
});
</script>
<?php echo boomOverModal(clean()); ?>