<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_c = $mysqli->query("SELECT custom_likes FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$c = $get_c && $get_c->num_rows > 0 ? $get_c->fetch_assoc() : array('custom_likes'=>0);
$custom_likes = (int)$c['custom_likes'];
?>
<div class="modal_content">
    <div id="form_add_likes">
        <input type="hidden" id="target_id_likes" value="<?php echo $target_id; ?>">
        
        <div class="preview_zone text_center">
            <h3 style="color:#ff3b30;"><i class="fa fa-heart"></i> زيادة لايكات البروفايل</h3>
            
            <div style="display: inline-flex; align-items: center; direction: ltr; margin: 20px 0;">
                <div style="background: #f14645; border: 1px solid #e03535; border-radius: 6px; padding: 4px 10px; display: flex; align-items: center; gap: 6px; height: 28px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <i class="fa fa-heart" style="color: #ffffff; font-size: 14px;"></i>
                    <span style="color: #ffffff; font-family: Arial, sans-serif; font-weight: bold; font-size: 13px;">Like</span>
                </div>
                <div id="live_preview_likes" style="background: #f2f2f2; border: 1px solid #dcdcdc; border-radius: 6px; padding: 0 10px; margin-left: 8px; position: relative; display: flex; align-items: center; justify-content: center; height: 28px; font-family: 'Arial Black', Impact, sans-serif; font-weight: 900; color: #111; font-size: 13px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <?php echo ($custom_likes > 0) ? $custom_likes : '0'; ?>
                    <div style="position: absolute; left: -5px; top: 50%; transform: translateY(-50%) rotate(45deg); width: 8px; height: 8px; background: #f2f2f2; border-bottom: 1px solid #dcdcdc; border-left: 1px solid #dcdcdc;"></div>
                </div>
            </div>
        </div>
        
        <div class="user_edit_color tpad15">
            <div class="setting_element">
                <p class="label" style="font-weight:bold;">عدد اللايكات المضافة</p>
                <input type="number" id="input_custom_likes" class="full_input" value="<?php echo $custom_likes; ?>">
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_btn_likes" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('#input_custom_likes').on('input', function(){
    var total = parseInt($(this).val()) || 0;
    var formatted = total;
    if(total >= 1000000) { formatted = (total / 1000000).toFixed(1) + 'M'; }
    else if(total >= 1000) { formatted = (total / 1000).toFixed(1) + 'K'; }
    $('#live_preview_likes').text(formatted);
});

$('#save_btn_likes').click(function(){ 
    $(this).prop('disabled', true); 
    var target = $('#target_id_likes').val(); 
    var val = $('#input_custom_likes').val(); 
    var postData = { target: target, token: utk }; 
    postData['user_custom_likes'] = val; 
    
    $.post('addons/name-color/system/action_user.php', postData, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
            
        } else { 
            alert('خطأ في الحفظ!'); 
            $('#save_btn_likes').prop('disabled', false); 
        } 
    }); 
});
</script>
<?php echo boomOverModal(clean()); ?>