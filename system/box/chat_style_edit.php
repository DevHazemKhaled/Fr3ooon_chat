<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

if(isset($_POST['save_chat_advanced'])){
    $target = escape($_POST['target'], true) ?: $data['user_id'];
    $tc1 = escape($_POST['t_c1']); $tc2 = escape($_POST['t_c2']); $ttype = (int)$_POST['t_type'];
    $teff = (int)$_POST['t_eff']; $font = escape($_POST['font']); $size = escape($_POST['size']);
    $bc1 = escape($_POST['b_c1']); $bc2 = escape($_POST['b_c2']); $btype = (int)$_POST['b_type'];
    $beff = (int)$_POST['b_eff']; $anim = (int)$_POST['anim'];
    
    $check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target'");
    if($check->num_rows > 0){
        $mysqli->query("UPDATE boom_users_vip SET chat_t_c1='$tc1', chat_t_c2='$tc2', chat_t_type='$ttype', chat_t_eff='$teff', chat_font='$font', chat_size='$size', chat_b_c1='$bc1', chat_b_c2='$bc2', chat_b_type='$btype', chat_b_eff='$beff', chat_anim='$anim' WHERE uid = '$target'");
    } else {
        $mysqli->query("INSERT INTO boom_users_vip (uid, chat_t_c1, chat_t_c2, chat_t_type, chat_t_eff, chat_font, chat_size, chat_b_c1, chat_b_c2, chat_b_type, chat_b_eff, chat_anim) VALUES ('$target', '$tc1', '$tc2', '$ttype', '$teff', '$font', '$size', '$bc1', '$bc2', '$btype', '$beff', '$anim')");
    }
    echo 1; die();
}

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : $data['user_id'];
$get_c = $mysqli->query("SELECT * FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$c = ($get_c && $get_c->num_rows > 0) ? $get_c->fetch_assoc() : [];

$arabic_fonts = ['' => 'الافتراضي','Cairo'=>'كايرو','Amiri'=>'أميري','Tajawal'=>'تجوال','Almarai'=>'المراعي','Changa'=>'شانجا','Lalezar'=>'لالزار','Lemonada'=>'ليمونادا','Reem Kufi'=>'ريم كوفي','Aref Ruqaa'=>'رقعة','Katibeh'=>'كتيبة','El Messiri'=>'المسيري','Rakkas'=>'رقاص','Lateef'=>'لطيف','Mada'=>'مدى','Markazi Text'=>'مركزي','Scheherazade New'=>'شهرزاد','Harmattan'=>'هرمتان','Kufam'=>'كوفام','Qahiri'=>'قاهري','Mirza'=>'ميرزا','Jomhuria'=>'جمهورية','Vibur'=>'فيبور','Readex Pro'=>'ريديكس','IBM Plex Sans Arabic'=>'بليكس'];
$english_fonts = ['Roboto'=>'Roboto','Open Sans'=>'Open Sans','Lato'=>'Lato','Montserrat'=>'Montserrat','Oswald'=>'Oswald','Source Sans Pro'=>'Source Sans','Slabo 27px'=>'Slabo','Raleway'=>'Raleway','PT Sans'=>'PT Sans','Merriweather'=>'Merriweather','Nunito'=>'Nunito','Playfair Display'=>'Playfair','Rubik'=>'Rubik','Lora'=>'Lora','Work Sans'=>'Work Sans','Fira Sans'=>'Fira Sans','Quicksand'=>'Quicksand','Inter'=>'Inter','Anton'=>'Anton','Josefin Sans'=>'Josefin','Mukta'=>'Mukta','Poppins'=>'Poppins','Dancing Script'=>'Dancing','Pacifico'=>'Pacifico','Caveat'=>'Caveat'];

// 🔥 سحب الصلاحيات ديناميكياً من الإضافة وتطبيق الأقفال
$user_rank = $data['user_rank'];
$nc_set = addonsDetails('name-color');
$c9_data = (isset($nc_set['custom9']) && $nc_set['custom9'] != '') ? explode(',', $nc_set['custom9']) : ['1', '40', '70'];

$is_member = ($user_rank >= (int)$c9_data[0]);
$is_vip = ($user_rank >= (int)$c9_data[1]);
$is_admin = ($user_rank >= (int)$c9_data[2]);
?>
<style>
.nc_tabs { display: flex; border-bottom: 2px solid #ddd; margin-bottom: 15px; }
.nc_tab { flex: 1; text-align: center; padding: 10px; cursor: pointer; font-weight: bold; color: #888; border-bottom: 3px solid transparent; transition: 0.3s; }
.nc_tab.active { color: #3498db; border-color: #3498db; }
.nc_zone { display: none; }
.nc_zone.active { display: block; }
@keyframes t_shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-2px); } 75% { transform: translateX(2px); } }
@keyframes t_zoom { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
.anim_shake { animation: t_shake 0.4s infinite; display: inline-block; }
.anim_zoom { animation: t_zoom 1.5s infinite; display: inline-block; }
</style>

<div class="modal_content">
    <div id="form_chat_style">
        <input type="hidden" id="target_id_chat" value="<?php echo $target_id; ?>">
        
        <div class="preview_zone text_center">
            <h3 class="proicon" style="color:#3498db;"><i class="fa fa-paint-brush"></i> تنسيق المحادثة الشامل</h3>
            <div style="margin:15px 0; padding:20px; background:rgba(0,0,0,0.05); border-radius:10px; display:flex; justify-content:center;">
                <div id="live_chat_preview" style="padding:4px 0px; max-width:90%; text-align:right; font-size:<?php echo @$c['chat_size'] ?: '14px'; ?>; font-family:'<?php echo @$c['chat_font']; ?>', sans-serif;">
                    <span id="live_text_preview">أهلاً بك! هذا شكل النص الخاص بك في الشات.</span>
                </div>
            </div>
        </div>
        
        <div class="nc_tabs">
            <div class="nc_tab <?php echo $is_member ? 'active' : 'disabled'; ?>" data-tab="zone_member">إعدادات الأعضاء <?php if(!$is_member) echo '🔒'; ?></div>
            <div class="nc_tab <?php echo (!$is_member && $is_vip) ? 'active' : ($is_vip ? '' : 'disabled'); ?>" data-tab="zone_vip">إعدادات المميزين <?php if(!$is_vip) echo '🔒'; ?></div>
            <div class="nc_tab <?php echo (!$is_member && !$is_vip && $is_admin) ? 'active' : ($is_admin ? '' : 'disabled'); ?>" data-tab="zone_admin">إعدادات الإدارة <?php if(!$is_admin) echo '🔒'; ?></div>
        </div>

        <div class="user_edit_color">
            <div id="zone_member" class="nc_zone <?php echo $is_member ? 'active' : ''; ?>">
                <?php if(!$is_member): ?><div class="error_message" style="text-align:center; padding:10px; color:#e74c3c;">متاح للأعضاء فقط.</div><?php else: ?>
                <div class="setting_element"><p class="label">حجم الخط</p>
                    <select id="i_size" class="full_input">
                        <?php for($i=14; $i<=18; $i++): ?><option value="<?php echo $i; ?>px" <?php echo (@$c['chat_size'] == $i.'px') ? 'selected' : ''; ?>><?php echo $i; ?>px</option><?php endfor; ?>
                    </select>
                </div>
                <div class="setting_element"><p class="label">اللون الأساسي للنص</p>
                    <input type="color" id="i_tc1" value="<?php echo @$c['chat_t_c1'] ?: '#333333'; ?>" class="full_input" style="height:40px; cursor:pointer;">
                </div>
                <?php endif; ?>
            </div>

            <div id="zone_vip" class="nc_zone <?php echo (!$is_member && $is_vip) ? 'active' : ''; ?>">
                <?php if(!$is_vip): ?><div class="error_message" style="text-align:center; padding:10px; color:#e74c3c;">متاح للرتب المميزة فما فوق.</div><?php else: ?>
                <div class="setting_element"><p class="label">نمط التلوين (للنص)</p>
                    <select id="i_ttype" class="full_input">
                        <option value="0" <?php echo (@$c['chat_t_type']==0)?'selected':''; ?>>لون عادي (لون واحد)</option>
                        <option value="1" <?php echo (@$c['chat_t_type']==1)?'selected':''; ?>>تدريج لوني (من الأعلى للأسفل)</option>
                        <option value="2" <?php echo (@$c['chat_t_type']==2)?'selected':''; ?>>تدريج لوني (من اليمين لليسار)</option>
                    </select>
                </div>
                <div class="setting_element" id="box_tc2" style="display:none;"><p class="label">اللون الإضافي للتدريج</p>
                    <input type="color" id="i_tc2" value="<?php echo @$c['chat_t_c2'] ?: '#ff0000'; ?>" class="full_input" style="height:40px; cursor:pointer;">
                </div>
                <div class="setting_element"><p class="label">تأثيرات النص اللونية</p>
                    <select id="i_teff" class="full_input">
                        <option value="0" <?php echo (@$c['chat_t_eff']==0)?'selected':''; ?>>بدون تأثير</option>
                        <option value="1" <?php echo (@$c['chat_t_eff']==1)?'selected':''; ?>>تأثير ظلالي خفيف</option>
                        <option value="2" <?php echo (@$c['chat_t_eff']==2)?'selected':''; ?>>نص مشع (Glow)</option>
                        <option value="3" <?php echo (@$c['chat_t_eff']==3)?'selected':''; ?>>تأثير 3D بارز</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>

            <div id="zone_admin" class="nc_zone <?php echo (!$is_member && !$is_vip && $is_admin) ? 'active' : ''; ?>">
                <?php if(!$is_admin): ?><div class="error_message" style="text-align:center; padding:10px; color:#e74c3c;">متاح للإدارة فقط.</div><?php else: ?>
                <div class="setting_element"><p class="label">تأثير النص المتحرك</p>
                    <select id="i_anim" class="full_input">
                        <option value="0" <?php echo (@$c['chat_anim']==0)?'selected':''; ?>>ثابت</option>
                        <option value="1" <?php echo (@$c['chat_anim']==1)?'selected':''; ?>>اهتزاز خفيف (Shake)</option>
                        <option value="2" <?php echo (@$c['chat_anim']==2)?'selected':''; ?>>نبض / زوم (Zoom)</option>
                    </select>
                </div>
                <div class="setting_element"><p class="label">خطوط مخصصة (أفضل 50 خط)</p>
                    <select id="i_font" class="full_input">
                        <optgroup label="خطوط عربية"><?php foreach($arabic_fonts as $v => $n): ?><option value="<?php echo $v; ?>" <?php echo (@$c['chat_font']==$v)?'selected':''; ?>><?php echo $n; ?></option><?php endforeach; ?></optgroup>
                        <optgroup label="خطوط إنجليزية"><?php foreach($english_fonts as $v => $n): ?><option value="<?php echo $v; ?>" <?php echo (@$c['chat_font']==$v)?'selected':''; ?>><?php echo $n; ?></option><?php endforeach; ?></optgroup>
                    </select>
                </div>
                <hr>
                <div class="setting_element"><p class="label">تلوين حاوية الرسالة (الفقاعة)</p>
                    <select id="i_btype" class="full_input">
                        <option value="0" <?php echo (@$c['chat_b_type']==0)?'selected':''; ?>>شفاف (بدون حاوية)</option>
                        <option value="1" <?php echo (@$c['chat_b_type']==1)?'selected':''; ?>>لون عادي ثابت</option>
                        <option value="2" <?php echo (@$c['chat_b_type']==2)?'selected':''; ?>>تدريج لوني (طولي)</option>
                        <option value="3" <?php echo (@$c['chat_b_type']==3)?'selected':''; ?>>تدريج لوني (عرضي)</option>
                    </select>
                </div>
                <div class="setting_element" id="box_bc1" style="display:none;"><p class="label">لون الحاوية الأول</p>
                    <input type="color" id="i_bc1" value="<?php echo @$c['chat_b_c1'] ?: '#f2f2f2'; ?>" class="full_input" style="height:40px;">
                </div>
                <div class="setting_element" id="box_bc2" style="display:none;"><p class="label">لون الحاوية الثاني</p>
                    <input type="color" id="i_bc2" value="<?php echo @$c['chat_b_c2'] ?: '#e0e0e0'; ?>" class="full_input" style="height:40px;">
                </div>
                <div class="setting_element" id="box_beff" style="display:none;"><p class="label">تأثير الحاوية</p>
                    <select id="i_beff" class="full_input">
                        <option value="0" <?php echo (@$c['chat_b_eff']==0)?'selected':''; ?>>بدون تأثير</option>
                        <option value="1" <?php echo (@$c['chat_b_eff']==1)?'selected':''; ?>>ظل كلاسيكي</option>
                        <option value="2" <?php echo (@$c['chat_b_eff']==2)?'selected':''; ?>>إشعاع خارجي</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>

            <div class="setting_element tpad15">
                <button id="clear_chat_style" class="reg_button delete_btn full_input"><i class="fa fa-trash"></i> إزالة التنسيق</button>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_chat_style_btn" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('.nc_tab').click(function(){
    if($(this).hasClass('disabled')) return;
    $('.nc_tab').removeClass('active'); $(this).addClass('active');
    $('.nc_zone').removeClass('active'); $('#' + $(this).data('tab')).addClass('active');
});

function updatePreview() {
    var tc1 = $('#i_tc1').val() || '#333'; var tc2 = $('#i_tc2').val() || '#f00';
    var ttype = $('#i_ttype').val() || 0; var teff = $('#i_teff').val() || 0;
    var size = $('#i_size').val() || '14px'; var font = $('#i_font').val() || '';
    var bc1 = $('#i_bc1').val() || '#f2f2f2'; var bc2 = $('#i_bc2').val() || '#e0e0e0';
    var btype = $('#i_btype').val() || 0; var beff = $('#i_beff').val() || 0;
    var anim = $('#i_anim').val() || 0;

    $('#box_tc2').toggle(ttype > 0);
    $('#box_bc1').toggle(btype > 0); $('#box_bc2').toggle(btype > 1); $('#box_beff').toggle(btype > 0);

    var $txt = $('#live_text_preview'); var $bub = $('#live_chat_preview');
    
    $txt.css({'font-size': size, 'font-family': (font ? '"'+font+'", sans-serif' : 'inherit')});
    if(ttype == 1) $txt.css({'background': 'linear-gradient(to bottom, '+tc1+', '+tc2+')', '-webkit-background-clip': 'text', 'color': 'transparent'});
    else if(ttype == 2) $txt.css({'background': 'linear-gradient(to left, '+tc1+', '+tc2+')', '-webkit-background-clip': 'text', 'color': 'transparent'});
    else $txt.css({'background': 'none', '-webkit-background-clip': 'unset', 'color': tc1});

    var tShadow = 'none';
    if(teff == 1) tShadow = '1px 1px 2px rgba(0,0,0,0.5)';
    else if(teff == 2) tShadow = '0 0 5px '+tc1+', 0 0 10px '+tc1;
    else if(teff == 3) tShadow = '1px 1px 0 #888, 2px 2px 0 #777, 3px 3px 0 #666';
    $txt.css('text-shadow', tShadow);

    $txt.removeClass('anim_shake anim_zoom');
    if(anim == 1) $txt.addClass('anim_shake'); else if(anim == 2) $txt.addClass('anim_zoom');

    if(btype > 0) {
        $bub.css({'padding': '6px 14px', 'border-radius': '12px', 'display': 'inline-block'});
        if(btype == 1) $bub.css('background', bc1);
        else if(btype == 2) $bub.css('background', 'linear-gradient(to bottom, '+bc1+', '+bc2+')');
        else if(btype == 3) $bub.css('background', 'linear-gradient(to left, '+bc1+', '+bc2+')');
        
        var bShadow = '0 1px 3px rgba(0,0,0,0.1)';
        if(beff == 1) bShadow = '2px 2px 5px rgba(0,0,0,0.3)';
        else if(beff == 2) bShadow = '0 0 8px '+bc1;
        $bub.css('box-shadow', bShadow);
    } else {
        $bub.css({'background': 'transparent', 'box-shadow': 'none', 'padding': '4px 0', 'border-radius': '0'});
    }
}
$('input, select').on('input change', updatePreview); updatePreview();

$('#clear_chat_style').click(function(){
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>...');
    var pd = { target: $('#target_id_chat').val(), save_chat_advanced: 1, token: utk, t_c1: '', t_c2: '', t_type: 0, t_eff: 0, font: '', size: '14px', b_c1: '', b_c2: '', b_type: 0, b_eff: 0, anim: 0 };
    $.post('system/box/chat_style_edit.php', pd, function(res) { if(res.trim() == '1') { if(typeof callSaved === 'function') callSaved(system.saved, 1); else hideModal(); } });
});

$('#save_chat_style_btn').click(function(){
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>...');
    var pd = { target: $('#target_id_chat').val(), save_chat_advanced: 1, token: utk, t_c1: $('#i_tc1').val(), t_c2: $('#i_tc2').val(), t_type: $('#i_ttype').val() || 0, t_eff: $('#i_teff').val() || 0, font: $('#i_font').val() || '', size: $('#i_size').val() || '14px', b_c1: $('#i_bc1').val() || '', b_c2: $('#i_bc2').val() || '', b_type: $('#i_btype').val() || 0, b_eff: $('#i_beff').val() || 0, anim: $('#i_anim').val() || 0 };
    $.post('system/box/chat_style_edit.php', pd, function(res) { if(res.trim() == '1') { if(typeof callSaved === 'function') callSaved(system.saved, 1); else hideModal(); } });
});
</script>
<?php echo boomOverModal(clean()); ?>