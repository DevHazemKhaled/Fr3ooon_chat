<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;
$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_s = $mysqli->query("SELECT n_shape FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$s = ($get_s && $get_s->num_rows > 0) ? $get_s->fetch_assoc() : array('n_shape'=>'');
$current_shape = $s['n_shape'];
?>
<div class="modal_content">
    <div id="form_avatar_shape">
        <input type="hidden" id="target_id_shape" value="<?php echo $target_id; ?>">
        <div class="preview_zone text_center">
            <h3 class="proicon"><i class="fa fa-user-circle"></i> شكل الصورة الشخصية</h3>
        </div>
        <div class="user_edit_color tpad15">
            <select id="input_shape_val" class="full_input">
                <option value="" <?php echo ($current_shape == '') ? 'selected' : ''; ?>>الافتراضي</option>
                <option value="circle" <?php echo ($current_shape == 'circle') ? 'selected' : ''; ?>>دائري بالكامل</option>
                <option value="rounded" <?php echo ($current_shape == 'rounded') ? 'selected' : ''; ?>>مربع بحواف منحنية</option>
                <option value="square" <?php echo ($current_shape == 'square') ? 'selected' : ''; ?>>مربع حاد</option>
            </select>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_btn_shape" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('#save_btn_shape').click(function(){ 
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_shape').val(); 
    var val = $('#input_shape_val').val(); 
    $.post('addons/name-color/system/action_user.php', { target: target, user_avatar_shape: val, token: utk }, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
            
        } else { 
            alert('خطأ في الحفظ!'); 
            $('#save_btn_shape').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ التعديلات'); 
        } 
    }); 
});
</script>
<?php echo boomOverModal(clean()); ?>