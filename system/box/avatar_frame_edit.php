<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;
$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_f = $mysqli->query("SELECT n_frame FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$f = ($get_f && $get_f->num_rows > 0) ? $get_f->fetch_assoc() : array('n_frame'=>'');
$current_frame = $f['n_frame'];

$frame_dir = __DIR__ . '/../../vipaddons/avatar_frame/';
if(!is_dir($frame_dir)){ @mkdir($frame_dir, 0777, true); }
?>
<div class="modal_content">
    <div id="form_avatar_frame">
        <input type="hidden" id="target_id_frame" value="<?php echo $target_id; ?>">
        <div class="preview_zone text_center">
            <h3 class="proicon"><i class="fa fa-crop"></i> إطار الصورة</h3>
        </div>
        <div class="user_edit_color tpad15">
            <input type="hidden" id="input_frame_val" value="<?php echo $current_frame; ?>">
            <div style="max-height: 180px; overflow-y: auto; text-align: center; background: rgba(0,0,0,0.05); border-radius: 10px; padding: 10px;">
                <div class="btn_select_frame" data-url="" style="display:inline-block; width:50px; height:50px; line-height:50px; background:#f14645; color:#fff; border-radius:8px; cursor:pointer; margin:5px; font-size:12px; font-weight:bold;">إلغاء</div>
                <?php
                $url = 'vipaddons/avatar_frame/';
                if(is_dir($frame_dir)){ 
                    $files = array_diff(scandir($frame_dir), array('.', '..')); 
                    foreach($files as $file){ 
                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); 
                        if(in_array($ext, ['png','gif','webp'])){ 
                            $border = ($current_frame == $url.$file) ? 'border: 2px solid #00ccff;' : 'border: 2px solid transparent;';
                            echo '<img src="'.$url.$file.'" class="btn_select_frame" data-url="'.$url.$file.'" style="width:60px; height:60px; object-fit:contain; cursor:pointer; margin:5px; border-radius:8px; '.$border.' transition: 0.2s;">'; 
                        } 
                    } 
                }
                ?>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_btn_frame" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('.btn_select_frame').click(function(){ 
    var selected_url = $(this).attr('data-url'); 
    $('#input_frame_val').val(selected_url);
    $('.btn_select_frame').css('border', '2px solid transparent');
    $(this).css('border', '2px solid #00ccff');
});

$('#save_btn_frame').click(function(){ 
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_frame').val(); 
    var val = $('#input_frame_val').val(); 
    $.post('addons/name-color/system/action_user.php', { target: target, user_avatar_frame: val, token: utk }, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
            
        } else { 
            alert('خطأ في الحفظ!'); 
            $('#save_btn_frame').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ التعديلات'); 
        } 
    }); 
});
</script>
<?php echo boomOverModal(clean()); ?>