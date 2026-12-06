<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

if(isset($_POST['save_font_val'])){
    $font = $mysqli->real_escape_string($_POST['save_font_val']);
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    
    $check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target'");
    if($check->num_rows > 0){
        $mysqli->query("UPDATE boom_users_vip SET n_font = '$font' WHERE uid = '$target'");
    } else {
        $mysqli->query("INSERT INTO boom_users_vip (uid, n_font) VALUES ('$target', '$font')");
    }
    echo 1;
    die();
}

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_font = $mysqli->query("SELECT n_font FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$f = ($get_font && $get_font->num_rows > 0) ? $get_font->fetch_assoc() : array('n_font'=>'');
$current_font = $f['n_font'];

$fonts_list = [
    '' => 'الافتراضي',
    'Amiri' => 'أميري (عربي كلاسيك)',
    'Cairo' => 'كايرو (عربي حديث)',
    'Changa' => 'شانجا (عريض)',
    'Lalezar' => 'لالزار (عريض جداً)',
    'Lemonada' => 'ليمونادا (مرح)',
    'Tajawal' => 'تجوال (أنيق)',
    'Reem Kufi' => 'ريم كوفي (مخطوطة)',
    'Aref Ruqaa' => 'رقعة (عربي أصيل)',
    'Katibeh' => 'كتيبة (تراثي)',
    'Almarai' => 'المراعي (سلس)',
    'El Messiri' => 'المسيري (راقي)',
    'Rakkas' => 'رقاص (فني)',
    'Lateef' => 'لطيف (ناعم)',
    'Mada' => 'مدى (عصري)',
    'Dancing Script' => 'Dancing Script (مائل انجليزي)',
    'Pacifico' => 'Pacifico (عريض انجليزي)',
    'Caveat' => 'Caveat (يدوي انجليزي)',
    'Lobster' => 'Lobster (مميز انجليزي)',
    'Oswald' => 'Oswald (نحيف انجليزي)',
    'Playfair Display' => 'Playfair (كلاسيك انجليزي)',
    'Righteous' => 'Righteous (حديث انجليزي)'
];
?>
<div class="modal_content">
    <div id="form_name_font">
        <input type="hidden" id="target_id_font" value="<?php echo $target_id; ?>">
        <div class="preview_zone text_center">
            <h3 class="proicon"><i class="fa fa-font"></i> تغيير خط الاسم</h3>
            
            <div style="margin:20px 0; padding:15px; background:rgba(0,0,0,0.05); border-radius:10px;">
                <span id="live_font_preview" style="font-size:24px; font-weight:bold; font-family:'<?php echo $current_font; ?>', sans-serif;">
                    <?php echo $data['user_name']; ?>
                </span>
            </div>
        </div>
        
        <div class="user_edit_color tpad15">
            <input type="hidden" id="input_selected_font" value="<?php echo $current_font; ?>">
            <div style="max-height: 250px; overflow-y: auto; text-align: center; border:1px solid rgba(0,0,0,0.1); border-radius:10px; padding:10px;">
                <?php foreach($fonts_list as $f_val => $f_name): ?>
                    <div class="font_selector_btn <?php echo ($current_font == $f_val) ? 'theme_btn' : ''; ?>" data-font="<?php echo $f_val; ?>" 
                         style="display:block; padding:10px; margin:5px 0; border-radius:8px; cursor:pointer; font-family:'<?php echo $f_val; ?>', sans-serif; font-size:16px; border:1px solid #ccc; transition:0.2s;">
                        <?php echo $f_name; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_btn_font" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ الخط</button>
</div>
<script>
$('.font_selector_btn').click(function(){
    var selected = $(this).attr('data-font');
    $('#input_selected_font').val(selected);
    $('#live_font_preview').css('font-family', '"' + selected + '", sans-serif');
    
    $('.font_selector_btn').removeClass('theme_btn').css('border', '1px solid #ccc');
    $(this).addClass('theme_btn').css('border', 'none');
});

$('#save_btn_font').click(function(){ 
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_font').val(); 
    var val = $('#input_selected_font').val(); 
    
    $.post('system/box/name_font_edit.php', { target: target, save_font_val: val, token: utk }, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
            
        } else { 
            alert('خطأ في الحفظ!'); 
            $('#save_btn_font').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ الخط'); 
        } 
    }); 
});
</script>
<?php echo boomOverModal(clean()); ?>