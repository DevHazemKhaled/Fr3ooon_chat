<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

if(isset($_POST['save_bg_action'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    
    $c1 = $mysqli->real_escape_string($_POST['c1']);
    $c2 = $mysqli->real_escape_string($_POST['c2']);
    $sType = (int)$_POST['sType'];
    $sColor = $mysqli->real_escape_string($_POST['sColor']);
    
    $check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target'");
    if($check->num_rows > 0){
        $mysqli->query("UPDATE boom_users_vip SET n_bg_c1='$c1', n_bg_c2='$c2', n_bg_s_type='$sType', n_bg_s_color='$sColor' WHERE uid = '$target'");
    } else {
        $mysqli->query("INSERT INTO boom_users_vip (uid, n_bg_c1, n_bg_c2, n_bg_s_type, n_bg_s_color) VALUES ('$target', '$c1', '$c2', '$sType', '$sColor')");
    }
    echo 1;
    die();
}

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_bg = $mysqli->query("SELECT n_bg_c1, n_bg_c2, n_bg_s_type, n_bg_s_color FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$b = ($get_bg && $get_bg->num_rows > 0) ? $get_bg->fetch_assoc() : array('n_bg_c1'=>'', 'n_bg_c2'=>'', 'n_bg_s_type'=>0, 'n_bg_s_color'=>'');

$current_c1 = $b['n_bg_c1'];
$current_c2 = $b['n_bg_c2'];
$current_s_type = (int)$b['n_bg_s_type'];
$current_s_color = $b['n_bg_s_color'];
?>
<div class="modal_content">
    <div id="form_name_bg">
        <input type="hidden" id="target_id_bg" value="<?php echo $target_id; ?>">
        
        <div class="preview_zone text_center">
            <h3 class="proicon"><i class="fa fa-fill-drip"></i> حاوية الاسم (الخلفية والمؤثرات)</h3>
            
            <div style="margin:20px 0; padding:30px; background:rgba(0,0,0,0.08); border-radius:10px; display:flex; justify-content:center; overflow:hidden;">
                <span id="live_bg_preview" style="display:inline-flex; align-items:center; padding:4px 12px; border-radius:8px; font-weight:bold; font-size:16px; color:#ffffff; text-shadow:1px 1px 2px rgba(0,0,0,0.5);">
                    <?php echo $data['user_name']; ?>
                </span>
            </div>
        </div>
        
        <div class="user_edit_color tpad15">
            <div class="setting_element">
                <p class="label">اللون الأساسي (أو أعلى التدرج)</p>
                <input type="color" id="bg_c1" value="<?php echo $current_c1 ?: '#000000'; ?>" style="width:100%; height:40px; border:none; cursor:pointer;">
            </div>
            
            <div class="setting_element">
                <p class="label">تدرج لوني إضافي (أسفل الحاوية)</p>
                <div style="display:flex; gap:10px;">
                    <input type="color" id="bg_c2" value="<?php echo $current_c2 ?: '#000000'; ?>" style="flex:1; height:40px; border:none; cursor:pointer;">
                    <button id="toggle_c2" class="reg_button <?php echo $current_c2 ? 'theme_btn' : 'delete_btn'; ?>" style="margin:0; min-width:80px; padding:0;">
                        <?php echo $current_c2 ? 'مفعل' : 'تعطيل'; ?>
                    </button>
                </div>
            </div>
            
            <div class="setting_element">
                <p class="label">تأثير الحاوية الخارجي</p>
                <select id="bg_s_type" class="full_input">
                    <option value="0" <?php echo ($current_s_type==0)?'selected':''; ?>>بدون تأثير</option>
                    <option value="1" <?php echo ($current_s_type==1)?'selected':''; ?>>ظلال كلاسيكية (Shadow)</option>
                    <option value="2" <?php echo ($current_s_type==2)?'selected':''; ?>>إشعاع ونيون (Glow)</option>
                </select>
            </div>
            
            <div class="setting_element">
                <p class="label">لون التأثير (الظل / الإشعاع)</p>
                <input type="color" id="bg_s_color" value="<?php echo $current_s_color ?: '#000000'; ?>" style="width:100%; height:40px; border:none; cursor:pointer;">
            </div>
            
            <div class="setting_element tpad15">
                <button id="clear_all_bg" class="reg_button delete_btn full_input"><i class="fa fa-trash"></i> إزالة التأثير وتفريغ الحاوية</button>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_btn_bg" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
var is_c2_active = <?php echo $current_c2 ? 'true' : 'false'; ?>;
var original_c1 = '<?php echo $current_c1; ?>';

function updateBgPreview() {
    var c1 = $('#bg_c1').val();
    var c2 = $('#bg_c2').val();
    var sType = $('#bg_s_type').val();
    var sColor = $('#bg_s_color').val();
    
    var finalBg = c1;
    if(is_c2_active) {
        finalBg = 'linear-gradient(to bottom, ' + c1 + ', ' + c2 + ')';
    }
    
    $('#live_bg_preview').css('background', finalBg);
    
    if(sType == '1') {
        $('#live_bg_preview').css('box-shadow', '2px 2px 5px ' + sColor);
    } else if(sType == '2') {
        $('#live_bg_preview').css('box-shadow', '0 0 8px ' + sColor + ', 0 0 15px ' + sColor);
    } else {
        $('#live_bg_preview').css('box-shadow', 'none');
    }
}

$('#bg_c1, #bg_c2, #bg_s_type, #bg_s_color').on('input change', updateBgPreview);

$('#toggle_c2').click(function(){
    is_c2_active = !is_c2_active;
    if(is_c2_active) {
        $(this).removeClass('delete_btn').addClass('theme_btn').text('مفعل');
    } else {
        $(this).removeClass('theme_btn').addClass('delete_btn').text('تعطيل');
    }
    updateBgPreview();
});

if(original_c1 !== '') { updateBgPreview(); } else { $('#live_bg_preview').css('background', 'transparent').css('box-shadow','none'); }

$('#clear_all_bg').click(function(){
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الإزالة...'); 
    var target = $('#target_id_bg').val(); 
    
    var postData = {
        target: target, save_bg_action: 1, token: utk, c1: '', c2: '', sType: 0, sColor: ''
    };
    
    $.post('system/box/name_bg_edit.php', postData, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
            
        } else { 
            alert('خطأ في الإزالة!'); 
            $('#clear_all_bg').prop('disabled', false).html('<i class="fa fa-trash"></i> إزالة التأثير وتفريغ الحاوية'); 
        } 
    }); 
});

$('#save_btn_bg').click(function(){ 
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_bg').val(); 
    
    var c1_val = $('#bg_c1').val();
    if(c1_val == '#000000' && original_c1 == '') { c1_val = ''; } 
    
    var postData = {
        target: target,
        save_bg_action: 1,
        token: utk,
        c1: c1_val,
        c2: is_c2_active ? $('#bg_c2').val() : '',
        sType: $('#bg_s_type').val(),
        sColor: $('#bg_s_color').val()
    };
    
    $.post('system/box/name_bg_edit.php', postData, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
            
        } else { 
            alert('خطأ في الحفظ!'); 
            $('#save_btn_bg').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ التعديلات'); 
        } 
    }); 
});
</script>
<?php echo boomOverModal(clean()); ?>