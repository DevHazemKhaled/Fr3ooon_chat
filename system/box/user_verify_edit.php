<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;
$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_v = $mysqli->query("SELECT n_verify FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$v = ($get_v && $get_v->num_rows > 0) ? $get_v->fetch_assoc() : array('n_verify'=>'');
$current_verify = $v['n_verify'];

$verify_dir = __DIR__ . '/../../vipaddons/user_verify/';
if(!is_dir($verify_dir)){ @mkdir($verify_dir, 0777, true); }
?>
<div class="modal_content">
    <div id="form_user_verify">
        <input type="hidden" id="target_id_verify" value="<?php echo $target_id; ?>">
        <div class="preview_zone text_center">
            <h3 class="proicon"><i class="fa fa-check-circle" style="color:#1da1f2;"></i> علامة توثيق الحساب</h3>
        </div>
        <div class="user_edit_color tpad15">
            <input type="hidden" id="input_verify_val" value="<?php echo $current_verify; ?>">
            <div style="max-height: 180px; overflow-y: auto; text-align: center; background: rgba(0,0,0,0.05); border-radius: 10px; padding: 10px;">
                <div class="btn_select_verify" data-url="" style="display:inline-block; width:40px; height:40px; line-height:40px; background:#f14645; color:#fff; border-radius:8px; cursor:pointer; margin:5px; font-size:12px; font-weight:bold;">إلغاء</div>
                <?php
                $url = 'vipaddons/user_verify/';
                if(is_dir($verify_dir)){ 
                    $files = array_diff(scandir($verify_dir), array('.', '..')); 
                    foreach($files as $file){ 
                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); 
                        if(in_array($ext, ['png','gif','webp','svg'])){ 
                            $border = ($current_verify == $url.$file) ? 'border: 2px solid #00ccff;' : 'border: 2px solid transparent;';
                            echo '<img src="'.$url.$file.'" class="btn_select_verify" data-url="'.$url.$file.'" style="width:40px; height:40px; object-fit:contain; cursor:pointer; margin:5px; border-radius:8px; '.$border.' transition: 0.2s;">'; 
                        } 
                    } 
                }
                ?>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_btn_verify" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('.btn_select_verify').click(function(){ 
    var selected_url = $(this).attr('data-url'); 
    $('#input_verify_val').val(selected_url);
    $('.btn_select_verify').css('border', '2px solid transparent');
    $(this).css('border', '2px solid #00ccff');
});

$('#save_btn_verify').click(function(){ 
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_verify').val(); 
    var val = $('#input_verify_val').val(); 
    $.post('addons/name-color/system/action_user.php', { target: target, user_verify_status: val, token: utk }, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
            
        } else { 
            alert('خطأ في الحفظ!'); 
            $('#save_btn_verify').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ التعديلات'); 
        } 
    }); 
});
</script>
<?php echo boomOverModal(clean()); ?>