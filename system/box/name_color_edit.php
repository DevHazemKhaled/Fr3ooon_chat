<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_c = $mysqli->query("SELECT n_color FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$c = ($get_c && $get_c->num_rows > 0) ? $get_c->fetch_assoc() : array('n_color'=>'');
$current_color = $c['n_color'];

$color_dir = __DIR__ . '/../../vipaddons/name_color/';
if(!is_dir($color_dir)){ @mkdir($color_dir, 0777, true); }
?>
<div class="modal_content">
    <div id="form_name_color">
        <input type="hidden" id="target_id_ncolor" value="<?php echo $target_id; ?>">
        <div class="preview_zone text_center">
            <h3 class="proicon"><i class="fa fa-paint-brush"></i> تلوين الاسم</h3>
            <div style="margin:20px 0; padding:15px; background:rgba(0,0,0,0.05); border-radius:10px;">
                <span id="live_ncolor_preview" style="font-size:24px; font-weight:bold; display:inline-block; <?php echo (strpos($current_color, '#') === false && $current_color != '') ? 'background-image:url('.$current_color.'); background-size:cover; -webkit-background-clip:text; -webkit-text-fill-color:transparent; color:transparent;' : 'color:'.$current_color.'; -webkit-text-fill-color:'.$current_color.';'; ?>">
                    <?php echo $data['user_name']; ?>
                </span>
            </div>
        </div>
        
        <div class="user_edit_color tpad15">
            <input type="hidden" id="input_ncolor_val" value="<?php echo $current_color; ?>">
            
            <div class="setting_element">
                <p class="label">الصور المتحركة المتاحة</p>
                <div style="max-height: 180px; overflow-y: auto; text-align: center; background: rgba(0,0,0,0.05); border-radius: 10px; padding: 10px;">
                    <div class="btn_select_ncolor" data-url="" style="display:inline-block; width:40px; height:40px; line-height:40px; background:#f14645; color:#fff; border-radius:8px; cursor:pointer; margin:5px; border: 2px solid transparent; font-size:12px; font-weight:bold;">إلغاء</div>
                    <?php
                    $url = 'vipaddons/name_color/';
                    if(is_dir($color_dir)){ 
                        $files = array_diff(scandir($color_dir), array('.', '..')); 
                        foreach($files as $file){ 
                            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); 
                            if(in_array($ext, ['gif','png','jpg'])){ 
                                echo '<div class="btn_select_ncolor" data-url="'.$url.$file.'" style="display:inline-block; width:40px; height:40px; margin:5px; border-radius:8px; cursor:pointer; background-image:url('.$url.$file.'); background-size:cover; border: 2px solid transparent; transition: transform 0.1s;" onmousedown="this.style.transform=\'scale(0.9)\'" onmouseup="this.style.transform=\'scale(1)\'"></div>'; 
                            } 
                        } 
                    }
                    ?>
                </div>
            </div>

            <div class="setting_element">
                <p class="label">أو اختر لون ثابت</p>
                <input type="color" id="input_ncolor_picker" style="width:100%; height:40px; border:none; cursor:pointer;" value="<?php echo (strpos($current_color, '#') === 0) ? $current_color : '#000000'; ?>">
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_btn_ncolor" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('.btn_select_ncolor').click(function(){ 
    var selected_url = $(this).attr('data-url'); 
    $('#input_ncolor_val').val(selected_url);
    
    if(selected_url === '') {
        $('#live_ncolor_preview').css({'background-image': 'none', '-webkit-background-clip': 'unset', 'color': '#000000', '-webkit-text-fill-color': 'unset'});
    } else {
        $('#live_ncolor_preview').css({'background-image': 'url(' + selected_url + ')', 'background-size': 'cover', '-webkit-background-clip': 'text', 'color': 'transparent', '-webkit-text-fill-color': 'transparent'});
    }
});

$('#input_ncolor_picker').on('input change', function(){
    var val = $(this).val();
    $('#input_ncolor_val').val(val);
    $('#live_ncolor_preview').css({'background-image': 'none', '-webkit-background-clip': 'unset', 'color': val, '-webkit-text-fill-color': val});
});

$('#save_btn_ncolor').click(function(){ 
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_ncolor').val(); 
    var val = $('#input_ncolor_val').val(); 
    var postData = { target: target, user_name_gif: val, token: utk }; 
    
    $.post('addons/name-color/system/action_user.php', postData, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
            
        } else { 
            alert('خطأ في الحفظ!'); 
            $('#save_btn_ncolor').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ التعديلات'); 
        } 
    }); 
});
</script>
<?php echo boomOverModal(clean()); ?>