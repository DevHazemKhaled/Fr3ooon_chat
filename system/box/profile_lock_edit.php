<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

if(isset($_POST['save_lock_status'])){
    $status = (int)$_POST['save_lock_status'];
    $lock_rank = (int)$_POST['save_lock_rank'];
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    
    $check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target'");
    if($check->num_rows > 0){
        $mysqli->query("UPDATE boom_users_vip SET profile_lock = '$status', profile_lock_rank = '$lock_rank' WHERE uid = '$target'");
    } else {
        $mysqli->query("INSERT INTO boom_users_vip (uid, profile_lock, profile_lock_rank) VALUES ('$target', '$status', '$lock_rank')");
    }
    echo 1;
    die();
}

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_lock = $mysqli->query("SELECT profile_lock, profile_lock_rank FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$l = $get_lock && $get_lock->num_rows > 0 ? $get_lock->fetch_assoc() : array('profile_lock'=>0, 'profile_lock_rank'=>0);
$is_locked = (int)$l['profile_lock'];
$is_locked_rank = (int)$l['profile_lock_rank'];
if($is_locked_rank == 0) $is_locked_rank = 0; 

$all_ranks = array(
    0 => 'زائر',
    1 => 'عضو',
    40 => 'عضوية برونزية',
    41 => 'عضوية بلاتينيوم',
    42 => 'عضوية فضية',
    43 => 'عضوية ذهبية',
    44 => 'عضوية ماسية',
    45 => 'عضوية بريميوم',
    46 => 'عضوية ملكية',
    50 => 'عضوية vip',
    69 => 'بوت',
    70 => 'ادمن',
    80 => 'ادمن اداري',
    90 => 'ماستر ادمن',
    99 => 'اونر اداري',
    100 => 'مالك الشات',
    999 => 'مطور'
);

$rank_options = '';
foreach($all_ranks as $r_val => $r_name){
    $sel = ($is_locked_rank == $r_val) ? 'selected' : '';
    $rank_options .= '<option value="'.$r_val.'" '.$sel.'>'.$r_name.' فما فوق</option>';
}

?>
<div class="modal_content">
    <div id="form_profile_lock">
        <input type="hidden" id="target_id_lock" value="<?php echo $target_id; ?>">
        <div class="preview_zone text_center">
            <h3 class="proicon" style="color:#e74c3c;"><i class="fa fa-lock"></i> قفل الملف الشخصي</h3>
        </div>
        
        <div class="user_edit_color tpad15">
            <div class="setting_element">
                <p class="label" style="font-weight:bold;">حالة البروفايل</p>
                <select id="input_profile_lock" class="full_input">
                    <option value="0" <?php echo ($is_locked == 0) ? 'selected' : ''; ?>>مفتوح (يمكن للجميع رؤيته)</option>
                    <option value="1" <?php echo ($is_locked == 1) ? 'selected' : ''; ?>>مغلق (مقفل)</option>
                </select>
            </div>
            
            <div class="setting_element" id="lock_rank_container" style="display: <?php echo ($is_locked == 1) ? 'block' : 'none'; ?>;">
                <p class="label" style="font-weight:bold;">من يمكنه رؤية معلوماتي؟</p>
                <select id="input_profile_lock_rank" class="full_input">
                    <?php echo $rank_options; ?>
                </select>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_btn_lock" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('#input_profile_lock').on('change', function(){
    if($(this).val() == '1') {
        $('#lock_rank_container').slideDown();
    } else {
        $('#lock_rank_container').slideDown();
    }
});

$('#save_btn_lock').click(function(){ 
    $(this).prop('disabled', true); 
    var target = $('#target_id_lock').val(); 
    var val = $('#input_profile_lock').val(); 
    var lock_rank = $('#input_profile_lock_rank').val(); 
    
    $.post('system/box/profile_lock_edit.php', { target: target, save_lock_status: val, save_lock_rank: lock_rank, token: utk }, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
        } else { 
            alert('خطأ في الحفظ!'); 
            $('#save_btn_lock').prop('disabled', false); 
        } 
    }); 
});
</script>
<?php echo boomOverModal(clean()); ?>