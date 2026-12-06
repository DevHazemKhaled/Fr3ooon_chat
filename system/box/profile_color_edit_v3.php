<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

if(isset($_POST['save_profile_color'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    
    $p_text = $mysqli->real_escape_string($_POST['p_text']);
    $p_icon = $mysqli->real_escape_string($_POST['p_icon']);
    $p_btn = $mysqli->real_escape_string($_POST['p_btn']);
    $p_font = $mysqli->real_escape_string($_POST['p_font']);
    $p_size = $mysqli->real_escape_string($_POST['p_size']);
    $p_weight = $mysqli->real_escape_string($_POST['p_weight']);
    
    $check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target'");
    if($check->num_rows > 0){
        $mysqli->query("UPDATE boom_users_vip SET p_text='$p_text', p_icon='$p_icon', p_btn='$p_btn', p_font='$p_font', p_size='$p_size', p_weight='$p_weight' WHERE uid = '$target'");
    } else {
        $mysqli->query("INSERT INTO boom_users_vip (uid, p_text, p_icon, p_btn, p_font, p_size, p_weight) VALUES ('$target', '$p_text', '$p_icon', '$p_btn', '$p_font', '$p_size', '$p_weight')");
    }
    echo 1;
    die();
}

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_p = $mysqli->query("SELECT p_text, p_icon, p_btn, p_font, p_size, p_weight FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$p = ($get_p && $get_p->num_rows > 0) ? $get_p->fetch_assoc() : array('p_text'=>'', 'p_icon'=>'', 'p_btn'=>'', 'p_font'=>'', 'p_size'=>'', 'p_weight'=>'');

$fonts_list = [
    '' => 'الافتراضي', 'Amiri' => 'أميري', 'Cairo' => 'كايرو', 'Changa' => 'شانجا',
    'Lalezar' => 'لالزار', 'Lemonada' => 'ليمونادا', 'Tajawal' => 'تجوال',
    'Reem Kufi' => 'ريم كوفي', 'Aref Ruqaa' => 'رقعة', 'Katibeh' => 'كتيبة',
    'Almarai' => 'المراعي', 'El Messiri' => 'المسيري', 'Rakkas' => 'رقاص',
    'Lateef' => 'لطيف', 'Mada' => 'مدى', 'Dancing Script' => 'Dancing Script',
    'Pacifico' => 'Pacifico', 'Caveat' => 'Caveat', 'Lobster' => 'Lobster',
    'Oswald' => 'Oswald', 'Playfair Display' => 'Playfair', 'Righteous' => 'Righteous'
];

$sizes = ['', '10px', '11px', '12px', '13px', '14px', '15px', '16px', '18px', '20px', '22px'];
?>
<div class="modal_content">
    <div id="form_profile_color">
        <input type="hidden" id="target_id_pcolor" value="<?php echo $target_id; ?>">
        <div class="preview_zone text_center">
            <h3 class="proicon" style="color:#00ccff;"><i class="fa fa-palette"></i> تنسيق وتلوين البروفايل</h3>
        </div>
        
        <div class="user_edit_color tpad15">
            <div class="setting_element">
                <p class="label">لون النصوص الأساسية</p>
                <input type="color" id="p_text" value="<?php echo $p['p_text'] ?: '#000000'; ?>" class="full_input" style="height:40px; cursor:pointer;">
            </div>
            <div class="setting_element">
                <p class="label">لون الأيقونات</p>
                <input type="color" id="p_icon" value="<?php echo $p['p_icon'] ?: '#000000'; ?>" class="full_input" style="height:40px; cursor:pointer;">
            </div>
            <div class="setting_element">
                <p class="label">لون الأزرار والخلفيات البارزة</p>
                <input type="color" id="p_btn" value="<?php echo $p['p_btn'] ?: '#000000'; ?>" class="full_input" style="height:40px; cursor:pointer;">
            </div>
            
            <div class="setting_element">
                <p class="label">نوع خط البروفايل</p>
                <select id="p_font" class="full_input">
                    <?php foreach($fonts_list as $f_val => $f_name): ?>
                        <option value="<?php echo $f_val; ?>" <?php echo ($p['p_font'] == $f_val) ? 'selected' : ''; ?>><?php echo $f_name; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="setting_element">
                <p class="label">حجم الخط</p>
                <select id="p_size" class="full_input">
                    <option value="">الافتراضي</option>
                    <?php foreach($sizes as $sz): if($sz == '') continue; ?>
                        <option value="<?php echo $sz; ?>" <?php echo ($p['p_size'] == $sz) ? 'selected' : ''; ?>><?php echo $sz; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="setting_element">
                <p class="label">سماكة الخط</p>
                <select id="p_weight" class="full_input">
                    <option value="" <?php echo ($p['p_weight'] == '') ? 'selected' : ''; ?>>الافتراضي</option>
                    <option value="normal" <?php echo ($p['p_weight'] == 'normal') ? 'selected' : ''; ?>>عادي (Normal)</option>
                    <option value="bold" <?php echo ($p['p_weight'] == 'bold') ? 'selected' : ''; ?>>عريض (Bold)</option>
                    <option value="italic" <?php echo ($p['p_weight'] == 'italic') ? 'selected' : ''; ?>>مائل (Italic)</option>
                </select>
            </div>
            
            <div class="setting_element tpad15">
                <button id="clear_profile_color" class="reg_button delete_btn full_input"><i class="fa fa-trash"></i> إزالة جميع التنسيقات</button>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_profile_color_btn" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('#clear_profile_color').click(function(){
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الإزالة...');
    var target = $('#target_id_pcolor').val();
    var postData = { target: target, save_profile_color: 1, token: utk, p_text: '', p_icon: '', p_btn: '', p_font: '', p_size: '', p_weight: '' };
    
    $.post('system/box/profile_color_edit_v3.php', postData, function(response) {
        if(response.trim() == '1') {
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); }
            
        } else {
            alert('خطأ في الإزالة!');
            $('#clear_profile_color').prop('disabled', false).html('<i class="fa fa-trash"></i> إزالة جميع التنسيقات');
        }
    });
});

$('#save_profile_color_btn').click(function(){
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...');
    var target = $('#target_id_pcolor').val();
    
    var text_val = $('#p_text').val() == '#000000' && '<?php echo $p['p_text']; ?>' == '' ? '' : $('#p_text').val();
    var icon_val = $('#p_icon').val() == '#000000' && '<?php echo $p['p_icon']; ?>' == '' ? '' : $('#p_icon').val();
    var btn_val  = $('#p_btn').val()  == '#000000' && '<?php echo $p['p_btn']; ?>' == '' ? '' : $('#p_btn').val();

    var postData = {
        target: target,
        save_profile_color: 1,
        token: utk,
        p_text: text_val,
        p_icon: icon_val,
        p_btn: btn_val,
        p_font: $('#p_font').val(),
        p_size: $('#p_size').val(),
        p_weight: $('#p_weight').val()
    };
    
    $.post('system/box/profile_color_edit_v3.php', postData, function(response) {
        if(response.trim() == '1') {
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); }
            
        } else {
            alert('خطأ في الحفظ!');
            $('#save_profile_color_btn').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ التعديلات');
        }
    });
});
</script>
<?php echo boomOverModal(clean()); ?>