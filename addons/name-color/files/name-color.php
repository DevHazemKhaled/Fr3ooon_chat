<?php
global $mysqli, $data; 

$check_col = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'p_font'");
if($check_col && $check_col->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_icon` VARCHAR(50) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_text` VARCHAR(50) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_btn` VARCHAR(50) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_font` VARCHAR(100) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_size` VARCHAR(20) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_weight` VARCHAR(20) NOT NULL DEFAULT ''");
}

$check_likes = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'custom_likes'");
if($check_likes && $check_likes->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `custom_likes` INT(11) NOT NULL DEFAULT '0'");
}

$check_badge = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'admin_badge'");
if($check_badge && $check_badge->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `admin_badge` TEXT");
} else {
    $mysqli->query("ALTER TABLE `boom_users_vip` MODIFY `admin_badge` TEXT");
}

$check_profile_lock = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'profile_lock'");
if($check_profile_lock && $check_profile_lock->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `profile_lock` INT(1) NOT NULL DEFAULT '0'");
}

$check_profile_lock_rank = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'profile_lock_rank'");
if($check_profile_lock_rank && $check_profile_lock_rank->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `profile_lock_rank` INT(11) NOT NULL DEFAULT '0'");
}

$check_n_font = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'n_font'");
if($check_n_font && $check_n_font->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `n_font` VARCHAR(100) NOT NULL DEFAULT ''");
}

$check_n_bg = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'n_bg_c1'");
if($check_n_bg && $check_n_bg->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `n_bg_c1` VARCHAR(50) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `n_bg_c2` VARCHAR(50) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `n_bg_s_color` VARCHAR(50) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `n_bg_s_type` INT(1) NOT NULL DEFAULT '0'");
}


$check_l_bg_img = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'l_bg_img'");
if($check_l_bg_img && $check_l_bg_img->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `l_bg_img` VARCHAR(255) NOT NULL DEFAULT ''");
}

$list_bg_dir = __DIR__ . '/../../vipaddons/list_bg/';
if (!is_dir($list_bg_dir)) {
    @mkdir($list_bg_dir, 0777, true);
}

$check_l_bg = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'l_bg_c1'");
if($check_l_bg && $check_l_bg->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `l_bg_c1` VARCHAR(50) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `l_bg_c2` VARCHAR(50) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `l_bg_s_color` VARCHAR(50) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `l_bg_s_type` INT(1) NOT NULL DEFAULT '0'");
}

$check_cover_type = $mysqli->query("SHOW COLUMNS FROM boom_users LIKE 'user_cover_type'");
if($check_cover_type && $check_cover_type->num_rows == 0) {
    $mysqli->query("ALTER TABLE boom_users ADD user_cover_type VARCHAR(10) DEFAULT 'image' AFTER user_cover");
}

$vipaddons_badge_dir = __DIR__ . '/../../../vipaddons/admin_badge/';
if (!is_dir($vipaddons_badge_dir)) {
    @mkdir($vipaddons_badge_dir, 0777, true);
}

$box_dir = __DIR__ . '/../../../system/box/';



// 1. البناء التلقائي لأعمدة تنسيق المحادثة المتقدمة
$chat_cols = [
    'chat_t_c1' => 'VARCHAR(50) DEFAULT ""', 'chat_t_c2' => 'VARCHAR(50) DEFAULT ""', 'chat_t_type' => 'INT(1) DEFAULT 0',
    'chat_t_eff' => 'INT(1) DEFAULT 0', 'chat_font' => 'VARCHAR(100) DEFAULT ""', 'chat_size' => 'VARCHAR(10) DEFAULT "14px"',
    'chat_b_c1' => 'VARCHAR(50) DEFAULT ""', 'chat_b_c2' => 'VARCHAR(50) DEFAULT ""', 'chat_b_type' => 'INT(1) DEFAULT 0',
    'chat_b_eff' => 'INT(1) DEFAULT 0', 'chat_anim' => 'INT(1) DEFAULT 0'
];
foreach($chat_cols as $col => $def) {
    $chk = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE '$col'");
    if($chk && $chk->num_rows == 0) $mysqli->query("ALTER TABLE `boom_users_vip` ADD `$col` $def");
}



// 2. توليد لوحة التنسيق المقسمة والمقفلة تلقائياً بناءً على الصلاحيات
$chat_style_edit_code = <<<'PHP'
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
PHP;
file_put_contents(__DIR__ . '/../../../system/box/chat_style_edit.php', $chat_style_edit_code);


$list_bg_code = <<<'EOD'
<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

$list_bg_dir = __DIR__ . '/../../vipaddons/list_bg/';

if(isset($_POST['save_list_bg_action'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    
    $c1 = $mysqli->real_escape_string($_POST['c1']);
    $c2 = $mysqli->real_escape_string($_POST['c2']);
    $sType = (int)$_POST['sType'];
    $sColor = $mysqli->real_escape_string($_POST['sColor']);
    $remove_img = isset($_POST['remove_img']) ? (int)$_POST['remove_img'] : 0;
    
    $img_query = "";
    if(isset($_FILES['list_bg_file']) && $_FILES['list_bg_file']['error'] == 0){
        $info = pathinfo($_FILES['list_bg_file']['name']);
        $ext = strtolower($info['extension']);
        if(in_array($ext, ['png','jpg','jpeg','gif','webp','svg'])){
            $new_name = 'lbg_' . $target . '_' . time() . '.' . $ext;
            if(move_uploaded_file($_FILES['list_bg_file']['tmp_name'], $list_bg_dir . $new_name)){
                $img_url = 'vipaddons/list_bg/' . $new_name;
                $img_query = ", l_bg_img='$img_url'";
            }
        }
    } else if($remove_img == 1) {
        $img_query = ", l_bg_img=''";
    }
    
    $check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target'");
    if($check->num_rows > 0){
        $mysqli->query("UPDATE boom_users_vip SET l_bg_c1='$c1', l_bg_c2='$c2', l_bg_s_type='$sType', l_bg_s_color='$sColor' $img_query WHERE uid = '$target'");
    } else {
        $img_insert_col = ""; $img_insert_val = "";
        if($img_query != ""){
            preg_match("/l_bg_img='(.*?)'/", $img_query, $matches);
            if(isset($matches[1])){
                $img_insert_col = ", l_bg_img";
                $img_insert_val = ", '" . $matches[1] . "'";
            }
        }
        $mysqli->query("INSERT INTO boom_users_vip (uid, l_bg_c1, l_bg_c2, l_bg_s_type, l_bg_s_color $img_insert_col) VALUES ('$target', '$c1', '$c2', '$sType', '$sColor' $img_insert_val)");
    }
    echo 1;
    die();
}

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_bg = $mysqli->query("SELECT l_bg_c1, l_bg_c2, l_bg_s_type, l_bg_s_color, l_bg_img FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$b = ($get_bg && $get_bg->num_rows > 0) ? $get_bg->fetch_assoc() : array('l_bg_c1'=>'', 'l_bg_c2'=>'', 'l_bg_s_type'=>0, 'l_bg_s_color'=>'', 'l_bg_img'=>'');

$current_c1 = $b['l_bg_c1'];
$current_c2 = $b['l_bg_c2'];
$current_s_type = (int)$b['l_bg_s_type'];
$current_s_color = $b['l_bg_s_color'];
$current_img = $b['l_bg_img'];
?>
<div class="modal_content">
    <div id="form_list_bg">
        <input type="hidden" id="target_id_list_bg" value="<?php echo $target_id; ?>">
        
        <div class="preview_zone text_center">
            <h3 class="proicon"><i class="fa fa-list-alt"></i> خلفية القائمة (لون / صورة)</h3>
            
            <div style="margin:20px 0; padding:20px; background:rgba(0,0,0,0.08); border-radius:10px; display:flex; justify-content:center; overflow:hidden;">
                <div id="live_list_bg_preview" style="display:flex; align-items:center; padding:8px 15px; border-radius:12px; width:100%; max-width:280px; text-align:right; box-shadow:0 1px 3px rgba(0,0,0,0.1); background:#ffffff; <?php if($current_img) echo 'background:url('.$current_img.') center/cover no-repeat;'; ?>">
                    <div style="width:45px; height:45px; border-radius:50%; background:#dcdcdc; border:2px solid #fff; margin-left:12px; flex-shrink:0;"></div>
                    <div style="flex:1;">
                        <div style="font-weight:bold; font-size:15px; color:#333; margin-bottom:2px; text-shadow:0 0 3px rgba(255,255,255,0.8);"><?php echo $data['user_name']; ?></div>
                        <div style="font-size:11px; color:#555; text-shadow:0 0 3px rgba(255,255,255,0.8);">حالة العضو والمود هنا...</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="user_edit_color tpad15">
            <div class="setting_element">
                <p class="label">صورة كخلفية للقائمة (سيتم تجاهل اللون في حال وجود صورة)</p>
                <input type="file" id="list_bg_file" accept="image/*" class="full_input">
                <div style="margin-top: 5px; text-align: right; <?php if(!$current_img) echo 'display:none;'; ?>" id="remove_img_box">
                    <label style="cursor:pointer; color:#e74c3c; font-weight:bold;">
                        <input type="checkbox" id="remove_list_img" value="1"> حذف الصورة الحالية والعودة للألوان
                    </label>
                </div>
            </div>

            <div class="setting_element">
                <p class="label">لون القائمة الأساسي</p>
                <input type="color" id="l_bg_c1" value="<?php echo $current_c1 ?: '#ffffff'; ?>" style="width:100%; height:40px; border:none; cursor:pointer;">
            </div>
            
            <div class="setting_element">
                <p class="label">تدرج لوني إضافي</p>
                <div style="display:flex; gap:10px;">
                    <input type="color" id="l_bg_c2" value="<?php echo $current_c2 ?: '#ffffff'; ?>" style="flex:1; height:40px; border:none; cursor:pointer;">
                    <button id="toggle_l_c2" class="reg_button <?php echo $current_c2 ? 'theme_btn' : 'delete_btn'; ?>" style="margin:0; min-width:80px; padding:0;">
                        <?php echo $current_c2 ? 'مفعل' : 'تعطيل'; ?>
                    </button>
                </div>
            </div>
            
            <div class="setting_element">
                <p class="label">تأثير خارجي (ظل / إشعاع)</p>
                <select id="l_bg_s_type" class="full_input">
                    <option value="0" <?php echo ($current_s_type==0)?'selected':''; ?>>بدون تأثير</option>
                    <option value="1" <?php echo ($current_s_type==1)?'selected':''; ?>>ظلال خفيفة (Shadow)</option>
                    <option value="2" <?php echo ($current_s_type==2)?'selected':''; ?>>إشعاع (Glow)</option>
                </select>
            </div>
            
            <div class="setting_element">
                <p class="label">لون التأثير</p>
                <input type="color" id="l_bg_s_color" value="<?php echo $current_s_color ?: '#000000'; ?>" style="width:100%; height:40px; border:none; cursor:pointer;">
            </div>
            
            <div class="setting_element tpad15">
                <button id="clear_all_list_bg" class="reg_button delete_btn full_input"><i class="fa fa-trash"></i> إزالة التأثير وتفريغ القائمة</button>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_btn_list_bg" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
var is_l_c2_active = <?php echo $current_c2 ? 'true' : 'false'; ?>;
var original_l_c1 = '<?php echo $current_c1; ?>';
var has_current_img = <?php echo $current_img ? 'true' : 'false'; ?>;

function updateListBgPreview() {
    if ($('#list_bg_file')[0].files.length > 0 || (has_current_img && !$('#remove_list_img').is(':checked'))) {
        return; // المراجعة الحية للصورة تعالجها دالة FileReader
    }

    var c1 = $('#l_bg_c1').val();
    var c2 = $('#l_bg_c2').val();
    var sType = $('#l_bg_s_type').val();
    var sColor = $('#l_bg_s_color').val();
    
    var finalBg = c1;
    if(is_l_c2_active) {
        finalBg = 'linear-gradient(to bottom, ' + c1 + ', ' + c2 + ')';
    }
    
    $('#live_list_bg_preview').css('background', finalBg);
    
    if(sType == '1') {
        $('#live_list_bg_preview').css('box-shadow', '2px 2px 5px ' + sColor);
    } else if(sType == '2') {
        $('#live_list_bg_preview').css('box-shadow', '0 0 8px ' + sColor + ', 0 0 15px ' + sColor);
    } else {
        $('#live_list_bg_preview').css('box-shadow', 'none');
    }
}

$('#list_bg_file').on('change', function(e) {
    if(e.target.files && e.target.files[0]) {
        var reader = new FileReader();
        reader.onload = function(ev) {
            $('#live_list_bg_preview').css('background', 'url(' + ev.target.result + ') center/cover no-repeat');
        }
        reader.readAsDataURL(e.target.files[0]);
        $('#remove_list_img').prop('checked', false);
    } else {
        updateListBgPreview();
    }
});

$('#remove_list_img').on('change', function(){
    if($(this).is(':checked')) { $('#list_bg_file').val(''); updateListBgPreview(); }
});

$('#l_bg_c1, #l_bg_c2, #l_bg_s_type, #l_bg_s_color').on('input change', updateListBgPreview);

$('#toggle_l_c2').click(function(){
    is_l_c2_active = !is_l_c2_active;
    if(is_l_c2_active) {
        $(this).removeClass('delete_btn').addClass('theme_btn').text('مفعل');
    } else {
        $(this).removeClass('theme_btn').addClass('delete_btn').text('تعطيل');
    }
    updateListBgPreview();
});

if(original_l_c1 !== '' && !has_current_img) { updateListBgPreview(); }

$('#clear_all_list_bg').click(function(){
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الإزالة...'); 
    var target = $('#target_id_list_bg').val(); 
    
    var formData = new FormData();
    formData.append('target', target);
    formData.append('save_list_bg_action', 1);
    formData.append('token', utk);
    formData.append('c1', ''); formData.append('c2', '');
    formData.append('sType', 0); formData.append('sColor', '');
    formData.append('remove_img', 1);
    
    $.ajax({
        url: 'system/box/list_bg_edit.php', type: 'POST', data: formData, processData: false, contentType: false,
        success: function(response){
            if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
            else { alert('خطأ في الإزالة!'); $('#clear_all_list_bg').prop('disabled', false).html('<i class="fa fa-trash"></i> إزالة التأثير وتفريغ القائمة'); }
        }
    });
});

$('#save_btn_list_bg').click(function(){ 
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_list_bg').val(); 
    var c1_val = $('#l_bg_c1').val();
    if(c1_val == '#ffffff' && original_l_c1 == '') { c1_val = ''; } 
    
    var formData = new FormData();
    formData.append('target', target);
    formData.append('save_list_bg_action', 1);
    formData.append('token', utk);
    formData.append('c1', c1_val);
    formData.append('c2', is_l_c2_active ? $('#l_bg_c2').val() : '');
    formData.append('sType', $('#l_bg_s_type').val());
    formData.append('sColor', $('#l_bg_s_color').val());
    formData.append('remove_img', $('#remove_list_img').is(':checked') ? 1 : 0);
    
    var fileInput = $('#list_bg_file')[0].files[0];
    if(fileInput) { formData.append('list_bg_file', fileInput); }
    
    $.ajax({
        url: 'system/box/list_bg_edit.php', type: 'POST', data: formData, processData: false, contentType: false,
        success: function(response){
            if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
            else { alert('خطأ في الحفظ!'); $('#save_btn_list_bg').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ التعديلات'); }
        }
    });
});
</script>
<?php echo boomOverModal(clean()); ?>
EOD;




@file_put_contents($box_dir . 'list_bg_edit.php', $list_bg_code);


$name_bg_code = <<<'EOD'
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
EOD;
@file_put_contents($box_dir . 'name_bg_edit.php', $name_bg_code);

$font_box_code = <<<'EOD'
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
EOD;
@file_put_contents($box_dir . 'name_font_edit.php', $font_box_code);


$lock_box_code = <<<'EOD'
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
EOD;
@file_put_contents($box_dir . 'profile_lock_edit.php', $lock_box_code);

$badge_box_code = <<<'EOD'
<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;
$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$badge_dir = __DIR__ . '/../../vipaddons/admin_badge/';
if(!is_dir($badge_dir)){ @mkdir($badge_dir, 0777, true); }
?>
<div class="modal_content">
	<div id="form_admin_badge_v2">
	    <input type="hidden" id="target_id_admin_badge" value="<?php echo $target_id; ?>">
		<div class="preview_zone text_center">
            <p class="label" style="font-weight:bold;">معاينة الأوسمة</p>
            <p style="font-weight:bold; font-size:18px; text-align:center;">
                <?php echo $data['user_name']; ?> 
            </p>
            <div id="preview_badges_container" style="margin-top: 10px; min-height: 40px; display: flex; justify-content: center; align-items: center; gap: 5px; flex-wrap: wrap;">
            </div>
        </div>
		<div class="user_edit_color tpad15">
			<div class="setting_element">
				<p class="label">الأشكال</p>
				<div style="max-height: 180px; overflow-y: auto; text-align: center; background: rgba(0,0,0,0.1); border-radius: 10px; padding: 10px;">
				    <div class="btn_select_admin_badge" data-url="" style="display:inline-block; width:50px; height:50px; line-height:50px; background:#f14645; color:#fff; border-radius:8px; cursor:pointer; margin:5px; border: 2px solid transparent; font-size:12px; font-weight:bold;">إلغاء الكل</div>
					<?php
					$url = 'vipaddons/admin_badge/';
					if(is_dir($badge_dir)){ 
                        $files = array_diff(scandir($badge_dir), array('.', '..')); 
                        foreach($files as $file){ 
                            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); 
                            if(in_array($ext, ['jpg','jpeg','png','gif','webp','svg'])){ 
                                echo '<img src="'.$url.$file.'" class="btn_select_admin_badge" data-url="'.$url.$file.'" style="width:50px; height:50px; object-fit:contain; cursor:pointer; margin:5px; border-radius:8px; border: 2px solid transparent; transition: transform 0.1s;" onmousedown="this.style.transform=\'scale(0.9)\'" onmouseup="this.style.transform=\'scale(1)\'">'; 
                            } 
                        } 
                    }
					?>
				</div>
				<input type="hidden" id="input_admin_badge_url" value="">
			</div>
		</div>
	</div>
</div>
<div class="modal_control">
	<button id="save_btn_admin_badge_action" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
var selected_badges_array = [];

function updateBadgesPreview() {
    $('#preview_badges_container').empty();
    for(var i = 0; i < selected_badges_array.length; i++) {
        $('#preview_badges_container').append('<img src="' + selected_badges_array[i] + '" class="remove_badge_item" data-index="' + i + '" style="width:30px; height:30px; object-fit:contain; cursor:pointer; filter: drop-shadow(0 2px 3px rgba(0,0,0,0.2));" title="انقر للحذف">');
    }
    $('#input_admin_badge_url').val(selected_badges_array.join(','));
}

$('.btn_select_admin_badge').click(function(){ 
    var selected_url = $(this).attr('data-url'); 
    
    if(selected_url === '') {
        selected_badges_array = [];
    } else {
        if(selected_badges_array.length >= 5) {
            alert('الحد الأقصى هو 5 أوسمة فقط!');
            return;
        }
        selected_badges_array.push(selected_url);
    }
    updateBadgesPreview();
});

$('#preview_badges_container').on('click', '.remove_badge_item', function(){
    var indexToRemove = $(this).attr('data-index');
    selected_badges_array.splice(indexToRemove, 1);
    updateBadgesPreview();
});

$('#save_btn_admin_badge_action').click(function(){ 
    $(this).prop('disabled', true); 
    var val = $('#input_admin_badge_url').val(); 
    var target = $('#target_id_admin_badge').val(); 
    var postData = { target: target, token: utk }; 
    postData['user_admin_badge'] = val; 
    
    $.post('addons/name-color/system/action_user.php', postData, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
            
        } else { 
            alert('خطأ في الحفظ!'); 
            $('#save_btn_admin_badge_action').prop('disabled', false); 
        } 
    }); 
});
</script>
<?php echo boomOverModal(clean()); ?>
EOD;
@file_put_contents($box_dir . 'admin_badge_edit.php', $badge_box_code);

$likes_box_code = <<<'EOD'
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
EOD;
@file_put_contents($box_dir . 'add_likes_edit.php', $likes_box_code);



// البناء التلقائي لقاعدة البيانات الخاصة بالصورة المتحركة
$check_avatar_gif = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'n_avatar_gif'");
if($check_avatar_gif && $check_avatar_gif->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `n_avatar_gif` VARCHAR(255) NOT NULL DEFAULT ''");
}
$avatar_gif_dir = __DIR__ . '/../../vipaddons/avatar_gif/';
if (!is_dir($avatar_gif_dir)) { @mkdir($avatar_gif_dir, 0777, true); }



$avatar_gif_code = <<<'EOD'
<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

// بناء العمود في قاعدة البيانات إجبارياً عند فتح اللوحة
$check_avatar_gif = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'n_avatar_gif'");
if($check_avatar_gif && $check_avatar_gif->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `n_avatar_gif` VARCHAR(255) NOT NULL DEFAULT ''");
}

$avatar_gif_dir = __DIR__ . '/../../vipaddons/avatar_gif/';
if (!is_dir($avatar_gif_dir)) { @mkdir($avatar_gif_dir, 0777, true); }

if(isset($_POST['remove_avatar_gif'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    $mysqli->query("UPDATE boom_users_vip SET n_avatar_gif='' WHERE uid = '$target'");
    echo 1;
    die();
}

if(isset($_POST['save_avatar_gif'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    
    if(isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] == 0){
        $info = pathinfo($_FILES['avatar_file']['name']);
        $ext = strtolower($info['extension']);
        
        if(in_array($ext, ['png','gif','webp','jpg','jpeg'])){
            $new_name = 'avgif_' . $target . '_' . time() . '.' . $ext;
            if(move_uploaded_file($_FILES['avatar_file']['tmp_name'], $avatar_gif_dir . $new_name)){
                $eff_url = 'vipaddons/avatar_gif/' . $new_name;
                
                $check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target'");
                if($check->num_rows > 0){
                    $mysqli->query("UPDATE boom_users_vip SET n_avatar_gif='$eff_url' WHERE uid = '$target'");
                } else {
                    $mysqli->query("INSERT INTO boom_users_vip (uid, n_avatar_gif) VALUES ('$target', '$eff_url')");
                }
                echo 1;
                die();
            }
        }
    }
    echo 0;
    die();
}

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_eff = $mysqli->query("SELECT n_avatar_gif FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$eff = ($get_eff && $get_eff->num_rows > 0) ? $get_eff->fetch_assoc() : array('n_avatar_gif'=>'');
$current_avatar = $eff['n_avatar_gif'];
?>
<div class="modal_content">
    <div id="form_avatar_gif">
        <input type="hidden" id="target_id_avgif" value="<?php echo $target_id; ?>">
        
        <div class="preview_zone text_center">
            <h3 class="proicon" style="color:#2ecc71;"><i class="fa fa-user-circle"></i> صورة شخصية متحركة</h3>
            
            <div style="margin:20px auto; width:120px; height:120px; border-radius:50%; overflow:hidden; border:3px solid #2ecc71; box-shadow:0 4px 10px rgba(0,0,0,0.2);">
                <img id="live_avgif_preview" src="<?php echo $current_avatar ?: 'default_images/avatar/default_avatar.png'; ?>" style="width:100%; height:100%; object-fit:cover;">
            </div>
        </div>
        
        <div class="user_edit_color tpad15">
            <div class="setting_element">
                <p class="label">رفع صورة (GIF, WEBP, PNG, JPG)</p>
                <input type="file" id="avgif_file" accept="image/gif,image/webp,image/png,image/jpeg" class="full_input">
            </div>
            
            <div class="setting_element tpad15">
                <button id="clear_avatar_gif" class="reg_button delete_btn full_input"><i class="fa fa-trash"></i> إزالة واسترجاع الصورة الافتراضية</button>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_avatar_gif" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ الصورة</button>
</div>
<script>
$('#avgif_file').on('change', function(e) {
    if(e.target.files && e.target.files[0]) {
        var file = e.target.files[0];
        var url = URL.createObjectURL(file);
        $('#live_avgif_preview').attr('src', url);
    }
});

$('#clear_avatar_gif').click(function(){
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الإزالة...'); 
    var target = $('#target_id_avgif').val(); 
    
    $.post('system/box/avatar_gif_edit.php', { target: target, remove_avatar_gif: 1, token: utk }, function(response){
        if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
        else { alert('خطأ في الإزالة!'); $('#clear_avatar_gif').prop('disabled', false).html('<i class="fa fa-trash"></i> إزالة الصورة'); }
    });
});

$('#save_avatar_gif').click(function(){ 
    var fileInput = $('#avgif_file')[0].files[0];
    if(!fileInput) { alert('الرجاء اختيار صورة أولاً'); return; }
    
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_avgif').val(); 
    
    var formData = new FormData();
    formData.append('target', target);
    formData.append('save_avatar_gif', 1);
    formData.append('token', utk);
    formData.append('avatar_file', fileInput);
    
    $.ajax({
        url: 'system/box/avatar_gif_edit.php', type: 'POST', data: formData, processData: false, contentType: false,
        success: function(response){
            if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
            else { alert('خطأ في الحفظ!'); $('#save_avatar_gif').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ الصورة'); }
        }
    });
});
</script>
<?php echo boomOverModal(clean()); ?>
EOD;
@file_put_contents($box_dir . 'avatar_gif_edit.php', $avatar_gif_code);



$profile_effect_code = <<<'EOD'
<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

// البناء التلقائي لقاعدة البيانات
$check_effect = $mysqli->query("SHOW COLUMNS FROM boom_users_vip LIKE 'p_effect'");
if($check_effect && $check_effect->num_rows == 0) {
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_effect` VARCHAR(255) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_effect_type` VARCHAR(20) NOT NULL DEFAULT ''");
    $mysqli->query("ALTER TABLE `boom_users_vip` ADD `p_effect_opacity` VARCHAR(10) NOT NULL DEFAULT '0.5'");
}

$effect_dir = __DIR__ . '/../../vipaddons/profile_effects/';
if (!is_dir($effect_dir)) { @mkdir($effect_dir, 0777, true); }

if(isset($_POST['remove_effect_action'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    $mysqli->query("UPDATE boom_users_vip SET p_effect='', p_effect_type='', p_effect_opacity='0.5' WHERE uid = '$target'");
    echo 1;
    die();
}

if(isset($_POST['save_effect_action'])){
    $target = escape($_POST['target'], true);
    if($target == 0) { $target = $data['user_id']; }
    
    $opacity = escape($_POST['opacity']);
    $img_query = "";
    
    if(isset($_FILES['effect_file']) && $_FILES['effect_file']['error'] == 0){
        $info = pathinfo($_FILES['effect_file']['name']);
        $ext = strtolower($info['extension']);
        $type = in_array($ext, ['mp4', 'webm', 'ogg']) ? 'video' : 'image';
        
        if(in_array($ext, ['png','gif','webp','mp4','webm','ogg'])){
            $new_name = 'peff_' . $target . '_' . time() . '.' . $ext;
            if(move_uploaded_file($_FILES['effect_file']['tmp_name'], $effect_dir . $new_name)){
                $eff_url = 'vipaddons/profile_effects/' . $new_name;
                $img_query = ", p_effect='$eff_url', p_effect_type='$type'";
            }
        }
    }
    
    $check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target'");
    if($check->num_rows > 0){
        $mysqli->query("UPDATE boom_users_vip SET p_effect_opacity='$opacity' $img_query WHERE uid = '$target'");
    } else {
        $insert_cols = ""; $insert_vals = "";
        if($img_query != ""){
            preg_match("/p_effect='(.*?)', p_effect_type='(.*?)'/", $img_query, $matches);
            if(isset($matches[1]) && isset($matches[2])){
                $insert_cols = ", p_effect, p_effect_type";
                $insert_vals = ", '" . $matches[1] . "', '" . $matches[2] . "'";
            }
        }
        $mysqli->query("INSERT INTO boom_users_vip (uid, p_effect_opacity $insert_cols) VALUES ('$target', '$opacity' $insert_vals)");
    }
    echo 1;
    die();
}

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_eff = $mysqli->query("SELECT p_effect, p_effect_type, p_effect_opacity FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$eff = ($get_eff && $get_eff->num_rows > 0) ? $get_eff->fetch_assoc() : array('p_effect'=>'', 'p_effect_type'=>'', 'p_effect_opacity'=>'0.5');

$current_effect = $eff['p_effect'];
$current_type = $eff['p_effect_type'];
$current_opacity = $eff['p_effect_opacity'];
?>
<div class="modal_content">
    <div id="form_profile_effect">
        <input type="hidden" id="target_id_effect" value="<?php echo $target_id; ?>">
        
        <div class="preview_zone text_center">
            <h3 class="proicon" style="color:#ff007f;"><i class="fa fa-magic"></i> إيفكت البروفايل (تأثير متحرك)</h3>
            
            <div id="live_effect_container" style="margin:20px auto; padding:20px; background:linear-gradient(135deg, #2c3e50, #3498db); border-radius:10px; display:flex; justify-content:center; align-items:center; overflow:hidden; position:relative; width: 100%; max-width: 300px; height: 180px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                <div style="position:relative; z-index:2; text-align:center;">
                    <div style="width:60px; height:60px; border-radius:50%; background:#fff; margin:0 auto 10px;"></div>
                    <div style="font-weight:bold; font-size:16px; color:#fff; text-shadow:1px 1px 2px #000;"><?php echo $data['user_name']; ?></div>
                    <div style="font-size:12px; color:#ddd; text-shadow:1px 1px 2px #000;">معاينة الإيفكت الخاص بك</div>
                </div>
                
                <div id="live_effect_preview" style="position:absolute; top:0; left:0; width:100%; height:100%; z-index:5; pointer-events:none; opacity:<?php echo $current_opacity; ?>;">
                    <?php if($current_effect): ?>
                        <?php if($current_type == 'video'): ?>
                            <video autoplay loop muted playsinline style="width:100%; height:100%; object-fit:cover;"><source src="<?php echo $current_effect; ?>" type="video/mp4"></video>
                        <?php else: ?>
                            <img src="<?php echo $current_effect; ?>" style="width:100%; height:100%; object-fit:cover;">
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="user_edit_color tpad15">
            <div class="setting_element">
                <p class="label">رفع تأثير (صورة GIF أو فيديو MP4/WebM)</p>
                <input type="file" id="effect_file" accept="image/gif,image/png,image/webp,video/mp4,video/webm" class="full_input">
            </div>

            <div class="setting_element">
                <p class="label">مستوى الشفافية (Opacity): <span id="opacity_val_display"><?php echo $current_opacity; ?></span></p>
                <input type="range" id="effect_opacity" min="0.1" max="1.0" step="0.1" value="<?php echo $current_opacity; ?>" style="width: 100%; cursor: pointer;">
            </div>
            
            <div class="setting_element tpad15">
                <button id="clear_profile_effect" class="reg_button delete_btn full_input"><i class="fa fa-trash"></i> إزالة الإيفكت نهائياً</button>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_profile_effect" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('#effect_opacity').on('input', function() {
    var val = $(this).val();
    $('#opacity_val_display').text(val);
    $('#live_effect_preview').css('opacity', val);
});

$('#effect_file').on('change', function(e) {
    if(e.target.files && e.target.files[0]) {
        var file = e.target.files[0];
        var url = URL.createObjectURL(file);
        var isVideo = file.type.indexOf('video') !== -1;
        
        $('#live_effect_preview').empty();
        if(isVideo) {
            $('#live_effect_preview').html('<video autoplay loop muted playsinline style="width:100%; height:100%; object-fit:cover;"><source src="'+url+'" type="'+file.type+'"></video>');
        } else {
            $('#live_effect_preview').html('<img src="'+url+'" style="width:100%; height:100%; object-fit:cover;">');
        }
    }
});

$('#clear_profile_effect').click(function(){
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الإزالة...'); 
    var target = $('#target_id_effect').val(); 
    
    $.post('system/box/profile_effect_edit.php', { target: target, remove_effect_action: 1, token: utk }, function(response){
        if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
        else { alert('خطأ في الإزالة!'); $('#clear_profile_effect').prop('disabled', false).html('<i class="fa fa-trash"></i> إزالة الإيفكت نهائياً'); }
    });
});

$('#save_profile_effect').click(function(){ 
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_effect').val(); 
    var opacity = $('#effect_opacity').val();
    
    var formData = new FormData();
    formData.append('target', target);
    formData.append('save_effect_action', 1);
    formData.append('token', utk);
    formData.append('opacity', opacity);
    
    var fileInput = $('#effect_file')[0].files[0];
    if(fileInput) { formData.append('effect_file', fileInput); }
    
    $.ajax({
        url: 'system/box/profile_effect_edit.php', type: 'POST', data: formData, processData: false, contentType: false,
        success: function(response){
            if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } }
            else { alert('خطأ في الحفظ!'); $('#save_profile_effect').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ التعديلات'); }
        }
    });
});
</script>
<?php echo boomOverModal(clean()); ?>
EOD;
@file_put_contents($box_dir . 'profile_effect_edit.php', $profile_effect_code);



$profile_bg_code = <<<'EOD'
<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

$check_col = $mysqli->query("SHOW COLUMNS FROM boom_users LIKE 'user_cover_type'");
if ($check_col && $check_col->num_rows == 0) {
    $mysqli->query("ALTER TABLE boom_users ADD user_cover_type VARCHAR(10) DEFAULT 'image' AFTER user_cover");
}

function processCover(){
	global $mysqli, $data;
	if (!canCover()){ return boomError('error'); }
	if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0){ return; }
	session_write_close();
	ini_set('memory_limit', '128M');
	$info = pathinfo($_FILES['file']['name']);
	$extension = strtolower($info['extension']);
	
	if (fileError(3)){ return boomError('wrong_file'); }

    $is_video = in_array($extension, ['mp4', 'webm', 'ogg']);
    $is_image = isCoverImage($extension);

	if (!$is_image && !$is_video){ return boomError('wrong_file'); }

    $fname = encodeFileTumb($extension, $data);
	$file_name = $fname['full'];
	$file_tumb = $fname['tumb'];

    if ($is_video) {
        boomMoveFile('cover/' . $file_name);
        if (blockedImage('cover/' . $file_name)){ return boomError('file_blocked'); }
        
        unlinkCover($data['user_cover']);
        $mysqli->query("UPDATE boom_users SET user_cover = '$file_name', user_cover_type = 'video' WHERE user_id = '{$data['user_id']}'");
        redisUpdateUser($data['user_id']);
        return batch(batchSuccess('action_complete'));
    } 
    else {
        $imginfo = getimagesize($_FILES['file']['tmp_name']);
        if ($imginfo === false){ return boomError('wrong_file'); }
        $type = $imginfo['mime'];
        boomMoveFile('cover/' . $file_name);
        if (blockedImage('cover/' . $file_name)){ return boomError('file_blocked'); }
        $source = 'cover/' . $file_name;
        $tumb = 'cover/' . $file_tumb;
        if (!canGifCover()){ $create = imageTumb($source, $tumb, $type, 500); } else { $create = imageTumbGif($source, $tumb, $type, 500); }
        
        if (sourceExist($source) && sourceExist($tumb)){
            unlinkCover($file_name); unlinkCover($data['user_cover']);
            $mysqli->query("UPDATE boom_users SET user_cover = '$file_tumb', user_cover_type = 'image' WHERE user_id = '{$data['user_id']}'");
            redisUpdateUser($data['user_id']);
            return batch(batchSuccess('action_complete'));
        }
        else if (sourceExist($source)){
            if (!canGifCover()){ unlinkCover($file_name); return boomError('wrong_file'); }
            else {
                unlinkCover($data['user_cover']);
                $mysqli->query("UPDATE boom_users SET user_cover = '$file_name', user_cover_type = 'image' WHERE user_id = '{$data['user_id']}'");
                redisUpdateUser($data['user_id']);
                return batch(batchSuccess('action_complete'));
            }
        }
    }
	return boomError('error');
}

function staffAddCover(){
	global $mysqli, $data;
	if (!isset($_POST['target'])){ return; }
	$target = escape($_POST['target'], true);
	$user = userDetails($target);
	if (empty($user) || !canModifyCover($user)){ return boomError('error'); }
	if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0){ return; }
	ini_set('memory_limit', '128M');
	$info = pathinfo($_FILES['file']['name']);
	$extension = strtolower($info['extension']);
	
	if (fileError(3)){ return boomError('wrong_file'); }
	
    $is_video = in_array($extension, ['mp4', 'webm', 'ogg']);
    $is_image = isCoverImage($extension);

	if (!$is_image && !$is_video){ return boomError('wrong_file'); }
    
    $fname = encodeFileTumb($extension, $user);
	$file_name = $fname['full'];
	$file_tumb = $fname['tumb'];

    if ($is_video) {
        boomMoveFile('cover/' . $file_name);
        if (blockedImage('cover/' . $file_name)){ return boomError('file_blocked'); }
        unlinkCover($user['user_cover']);
        $mysqli->query("UPDATE boom_users SET user_cover = '$file_name', user_cover_type = 'video' WHERE user_id = '{$user['user_id']}'");
        redisUpdateUser($user['user_id']);
        return batch(batchSuccess('action_complete'));
    }
    else {
        $imginfo = getimagesize($_FILES['file']['tmp_name']);
        if ($imginfo === false){ return boomError('wrong_file'); }
        $type = $imginfo['mime'];
        boomMoveFile('cover/' . $file_name);
        if (blockedImage('cover/' . $file_name)){ return boomError('file_blocked'); }
        $source = 'cover/' . $file_name;
        $tumb = 'cover/' . $file_tumb;
        if (!canGifCover()){ $create = imageTumb($source, $tumb, $type, 500); } else { $create = imageTumbGif($source, $tumb, $type, 500); }
        
        if (sourceExist($source) && sourceExist($tumb)){
            unlinkCover($file_name); unlinkCover($user['user_cover']);
            $mysqli->query("UPDATE boom_users SET user_cover = '$file_tumb', user_cover_type = 'image' WHERE user_id = '{$user['user_id']}'");
            redisUpdateUser($user['user_id']);
            return batch(batchSuccess('action_complete'));
        }
        else if (sourceExist($source)){
            if (!canGifCover()){ unlinkCover($file_name); return boomError('wrong_file'); }
            else {
                unlinkCover($user['user_cover']);
                $mysqli->query("UPDATE boom_users SET user_cover = '$file_name', user_cover_type = 'image' WHERE user_id = '{$user['user_id']}'");
                redisUpdateUser($user['user_id']);
                return batch(batchSuccess('action_complete'));
            }
        }
    }
	return boomError('error');
}

function deleteCover(){
	global $mysqli, $data;
	if ($data['user_cover'] != ''){ unlinkCover($data['user_cover']); }
	$mysqli->query("UPDATE boom_users SET user_cover = '', user_cover_type = 'image' WHERE user_id = '{$data['user_id']}'");
	redisUpdateUser($data['user_id']);
	return batch(batchSuccess('action_complete'));
}

function staffRemoveCover(){
	global $mysqli, $data;
	if (!setPost('target')){ return; }
	$target = escape($_POST['target'], true);
	$user = userDetails($target);
	if (empty($user) || !canModifyCover($user)){ return boomError('error'); }
	resetCover($user);
    $mysqli->query("UPDATE boom_users SET user_cover = '', user_cover_type = 'image' WHERE user_id = '{$user['user_id']}'");
	redisUpdateUser($user['user_id']);
	return batch(batchSuccess('action_complete'));
}

if (isset($_FILES['file']) && isset($_POST['acu_cover'])){ echo processCover(); die(); }
else if (isset($_FILES['file']) && isset($_POST['acs_cover'])){ echo staffAddCover(); die(); }
else if (isset($_POST['acu_del_cover'])){ echo deleteCover(); die(); }
else if (isset($_POST['acs_del_cover'])){ echo staffRemoveCover(); die(); }

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : $data['user_id'];
$is_staff = ($target_id != $data['user_id']);
?>
<div class="modal_content">
    <div class="pad15">
        <h3 class="text_center" style="color: #9c27b0; margin-bottom: 15px;"><i class="fa fa-image"></i> خلفية البروفايل (صورة / فيديو)</h3>
        <div class="tpad15 text_center">
            <form id="profile_bg_form" enctype="multipart/form-data">
                <input type="hidden" name="target" value="<?php echo $target_id; ?>">
                <?php if($is_staff): ?>
                    <input type="hidden" name="acs_cover" value="1">
                <?php else: ?>
                    <input type="hidden" name="acu_cover" value="1">
                <?php endif; ?>
                
                <div class="setting_element">
                    <p class="label">اختيار ملف</p>
                    <input type="file" name="file" accept="image/*,video/mp4,video/webm,video/ogg" class="full_input" id="bg_file_input">
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_bg_btn" class="reg_button theme_btn"><i class="fa fa-upload"></i> رفع وتعيين</button>
    <button id="del_bg_btn" class="reg_button delete_btn"><i class="fa fa-trash"></i> إزالة الخلفية</button>
</div>

<script>
$('#save_bg_btn').click(function(){
    if($('#bg_file_input').val() == '') {
        alert('يرجى اختيار ملف أولاً.');
        return;
    }
    
    var btn = $(this);
    var originalText = btn.html();
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الرفع...');
    
    var formData = new FormData($('#profile_bg_form')[0]);
    formData.append('token', utk);
    
    $.ajax({
        url: 'system/box/profile_bg_edit.php', 
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response){
            $('body').append(response);
            hideModal();
            
        },
        error: function(){ 
            btn.prop('disabled', false).html(originalText);
            alert('حدث خطأ أثناء الرفع، يرجى المحاولة لاحقاً.');
        }
    });
});

$('#del_bg_btn').click(function(){
    var btn = $(this);
    var originalText = btn.html();
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الإزالة...');
    
    var is_staff = <?php echo $is_staff ? 'true' : 'false'; ?>;
    var target = <?php echo $target_id; ?>;
    var postData = { token: utk, target: target };
    if(is_staff) { postData['acs_del_cover'] = 1; } else { postData['acu_del_cover'] = 1; }
    
    $.post('system/box/profile_bg_edit.php', postData, function(response){
        $('body').append(response);
        hideModal();
        
    }).fail(function() {
        btn.prop('disabled', false).html(originalText);
        alert('حدث خطأ أثناء الإزالة، يرجى المحاولة لاحقاً.');
    });
});
</script>
<?php echo boomOverModal(clean()); ?>
EOD;
@file_put_contents($box_dir . 'profile_bg_edit.php', $profile_bg_code);
















$name_color_code = <<<'EOD'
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
EOD;
@file_put_contents($box_dir . 'name_color_edit.php', $name_color_code);


























$profile_color_code = <<<'EOD'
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
EOD;
@file_put_contents($box_dir . 'profile_color_edit_v3.php', $profile_color_code);




// 1. كود توليد لوحة إطار الصورة (Avatar Frame)
$frame_box_code = <<<'EOD'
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
EOD;
@file_put_contents($box_dir . 'avatar_frame_edit.php', $frame_box_code);

// 2. كود توليد لوحة شكل الصورة (Avatar Shape)
$shape_box_code = <<<'EOD'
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
EOD;
@file_put_contents($box_dir . 'avatar_shape_edit.php', $shape_box_code);

// 3. كود توليد لوحة الايموشن (User Emo)
$emo_box_code = <<<'EOD'
<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;
$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$get_e = $mysqli->query("SELECT n_emo FROM boom_users_vip WHERE uid = '$target_id' LIMIT 1");
$e = ($get_e && $get_e->num_rows > 0) ? $get_e->fetch_assoc() : array('n_emo'=>'');
$current_emo = $e['n_emo'];

$emo_dir = __DIR__ . '/../../vipaddons/user_emo/';
if(!is_dir($emo_dir)){ @mkdir($emo_dir, 0777, true); }
?>
<div class="modal_content">
    <div id="form_user_emo">
        <input type="hidden" id="target_id_emo" value="<?php echo $target_id; ?>">
        <div class="preview_zone text_center">
            <h3 class="proicon"><i class="fa fa-smile-wink"></i> اختيار ايموشن بجانب الاسم</h3>
        </div>
        <div class="user_edit_color tpad15">
            <input type="hidden" id="input_emo_val" value="<?php echo $current_emo; ?>">
            <div style="max-height: 180px; overflow-y: auto; text-align: center; background: rgba(0,0,0,0.05); border-radius: 10px; padding: 10px;">
                <div class="btn_select_emo" data-url="" style="display:inline-block; width:40px; height:40px; line-height:40px; background:#f14645; color:#fff; border-radius:8px; cursor:pointer; margin:5px; font-size:12px; font-weight:bold;">إلغاء</div>
                <?php
                $url = 'vipaddons/user_emo/';
                if(is_dir($emo_dir)){ 
                    $files = array_diff(scandir($emo_dir), array('.', '..')); 
                    foreach($files as $file){ 
                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); 
                        if(in_array($ext, ['png','gif','webp','svg'])){ 
                            $border = ($current_emo == $url.$file) ? 'border: 2px solid #00ccff;' : 'border: 2px solid transparent;';
                            echo '<img src="'.$url.$file.'" class="btn_select_emo" data-url="'.$url.$file.'" style="width:40px; height:40px; object-fit:contain; cursor:pointer; margin:5px; border-radius:8px; '.$border.' transition: 0.2s;">'; 
                        } 
                    } 
                }
                ?>
            </div>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_btn_emo" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('.btn_select_emo').click(function(){ 
    var selected_url = $(this).attr('data-url'); 
    $('#input_emo_val').val(selected_url);
    $('.btn_select_emo').css('border', '2px solid transparent');
    $(this).css('border', '2px solid #00ccff');
});

$('#save_btn_emo').click(function(){ 
    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...'); 
    var target = $('#target_id_emo').val(); 
    var val = $('#input_emo_val').val(); 
    $.post('addons/name-color/system/action_user.php', { target: target, user_emo_icon: val, token: utk }, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
            
        } else { 
            alert('خطأ في الحفظ!'); 
            $('#save_btn_emo').prop('disabled', false).html('<i class="fa fa-save"></i> حفظ التعديلات'); 
        } 
    }); 
});
</script>
<?php echo boomOverModal(clean()); ?>
EOD;
@file_put_contents($box_dir . 'user_emo_edit.php', $emo_box_code);

// 4. كود توليد لوحة التوثيق (User Verify)
$verify_box_code = <<<'EOD'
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
EOD;
@file_put_contents($box_dir . 'user_verify_edit.php', $verify_box_code);




$nc_set = addonsDetails('name-color');

if(!empty($nc_set) && $nc_set['custom1'] == '1'){
    
    $vip_data = array();
    $get_vip = $mysqli->query("SELECT boom_users_vip.*, boom_users.user_name, boom_users.user_cover, boom_users.user_cover_type FROM boom_users_vip LEFT JOIN boom_users ON boom_users_vip.uid = boom_users.user_id");
    
    if($get_vip && $get_vip->num_rows > 0){
        while($v = $get_vip->fetch_assoc()){
            if(!empty($v['user_name'])){
                $vip_data[$v['user_name']] = array(
                    'uid'           => (int)$v['uid'],
                    'color'         => $v['n_color'], 
                    'frame'         => $v['n_frame'], 
                    'emo'           => $v['n_emo'], 
                    'verify'        => (string)$v['n_verify'], 
                    'shape'         => isset($v['n_shape']) ? (string)$v['n_shape'] : '',
                    'p_icon'        => isset($v['p_icon']) ? $v['p_icon'] : '',
                    'p_text'        => isset($v['p_text']) ? $v['p_text'] : '',
                    'p_btn'         => isset($v['p_btn'])  ? $v['p_btn']  : '',
                    'p_font'        => isset($v['p_font']) ? $v['p_font'] : '',
                    'p_size'        => isset($v['p_size']) ? $v['p_size'] : '',
                    'p_weight'      => isset($v['p_weight']) ? $v['p_weight'] : '',
                    'c_likes'       => isset($v['custom_likes']) ? (int)$v['custom_likes'] : 0,
                    'admin_badge'   => isset($v['admin_badge']) ? (string)$v['admin_badge'] : '',
                    'cover'         => isset($v['user_cover']) ? $v['user_cover'] : '',
                    'cover_type'    => isset($v['user_cover_type']) ? $v['user_cover_type'] : 'image',
                    'p_lock'        => isset($v['profile_lock']) ? (int)$v['profile_lock'] : 0,
                    'p_lock_rank'   => isset($v['profile_lock_rank']) ? (int)$v['profile_lock_rank'] : 0,
                    'n_font'        => isset($v['n_font']) ? (string)$v['n_font'] : '',
                    'n_bg_c1'       => isset($v['n_bg_c1']) ? (string)$v['n_bg_c1'] : '',
                    'n_bg_c2'       => isset($v['n_bg_c2']) ? (string)$v['n_bg_c2'] : '',
                    'n_bg_s_type'   => isset($v['n_bg_s_type']) ? (int)$v['n_bg_s_type'] : 0,
                    'n_bg_s_color'  => isset($v['n_bg_s_color']) ? (string)$v['n_bg_s_color'] : '',
                    'l_bg_c1'       => isset($v['l_bg_c1']) ? (string)$v['l_bg_c1'] : '',
                    'l_bg_c2'       => isset($v['l_bg_c2']) ? (string)$v['l_bg_c2'] : '',
                    'l_bg_img'      => isset($v['l_bg_img']) ? (string)$v['l_bg_img'] : '',
                    
                    'n_avatar_gif'  => isset($v['n_avatar_gif']) ? (string)$v['n_avatar_gif'] : '',
                    'l_bg_s_type'   => isset($v['l_bg_s_type']) ? (int)$v['l_bg_s_type'] : 0,
                    'l_bg_s_color'  => isset($v['l_bg_s_color']) ? (string)$v['l_bg_s_color'] : '',
                    
                'chat_t_c1'   => isset($v['chat_t_c1']) ? (string)$v['chat_t_c1'] : '',
                'chat_t_c2'   => isset($v['chat_t_c2']) ? (string)$v['chat_t_c2'] : '',
                'chat_t_type' => isset($v['chat_t_type']) ? (int)$v['chat_t_type'] : 0,
                'chat_t_eff'  => isset($v['chat_t_eff']) ? (int)$v['chat_t_eff'] : 0,
                'chat_font'   => isset($v['chat_font']) ? (string)$v['chat_font'] : '',
                'chat_size'   => isset($v['chat_size']) ? (string)$v['chat_size'] : '14px',
                'chat_b_c1'   => isset($v['chat_b_c1']) ? (string)$v['chat_b_c1'] : '',
                'chat_b_c2'   => isset($v['chat_b_c2']) ? (string)$v['chat_b_c2'] : '',
                'chat_b_type' => isset($v['chat_b_type']) ? (int)$v['chat_b_type'] : 0,
                'chat_b_eff'  => isset($v['chat_b_eff']) ? (int)$v['chat_b_eff'] : 0,
                'chat_anim'   => isset($v['chat_anim']) ? (int)$v['chat_anim'] : 0,

            
                    
                                        'p_effect'         => isset($v['p_effect']) ? (string)$v['p_effect'] : '',
                    'p_effect_type'    => isset($v['p_effect_type']) ? (string)$v['p_effect_type'] : '',
                    'p_effect_opacity' => isset($v['p_effect_opacity']) ? (string)$v['p_effect_opacity'] : '0.5'

                    
                    
                );
            }
        }
    }

    $c2_data = isset($nc_set['custom2']) ? explode(',', $nc_set['custom2']) : ['1', '0', '1', '0', '1', '0'];
    $c3_data = isset($nc_set['custom3']) ? explode(',', $nc_set['custom3']) : ['1', '0', '1', '0'];
    $c4_data = isset($nc_set['custom4']) ? explode(',', $nc_set['custom4']) : ['1', '0', '0', '0'];
    $c5_data = isset($nc_set['custom5']) ? explode(',', $nc_set['custom5']) : ['1', '0', '1', '0'];
    $c6_data = isset($nc_set['custom6']) ? explode(',', $nc_set['custom6']) : ['1', '0'];
    $c7_data = isset($nc_set['custom7']) ? explode(',', $nc_set['custom7']) : ['0', '0', '1', '0'];
    $c8_data = isset($nc_set['custom8']) ? explode(',', $nc_set['custom8']) : ['0', '0', '0', '0', '0', '0']; 
    $c9_data = isset($nc_set['custom9']) ? explode(',', $nc_set['custom9']) : ['1', '40', '70'];

    
    $rank_name_p   = isset($c2_data[0]) ? (int)$c2_data[0] : 1;
    $rank_font_p   = isset($c2_data[2]) ? (int)$c2_data[2] : 1;
    $rank_namebg_p = isset($c2_data[4]) ? (int)$c2_data[4] : 1;
    
    $rank_frame_p  = isset($c3_data[0]) ? (int)$c3_data[0] : 1;
    $rank_listbg_p = isset($c3_data[2]) ? (int)$c3_data[2] : 1;
    
    $rank_emo_p    = isset($c4_data[0]) ? (int)$c4_data[0] : 1;
    $rank_badge_p  = isset($c4_data[2]) ? (int)$c4_data[2] : 0;
    
    $rank_verify_p = isset($c5_data[0]) ? (int)$c5_data[0] : 1;
    $rank_shape_p  = isset($c5_data[2]) ? (int)$c5_data[2] : 1;
    
    $rank_color_p  = isset($c6_data[0]) ? (int)$c6_data[0] : 1;
    
    $rank_likes_p  = isset($c7_data[0]) ? (int)$c7_data[0] : 0;
    $rank_lock_p   = isset($c7_data[2]) ? (int)$c7_data[2] : 1;
    
    $rank_bg_p     = isset($c8_data[0]) ? (int)$c8_data[0] : 0;
    
    $user_rank = isset($data['user_rank']) ? (int)$data['user_rank'] : 0;
?>


















<script>
$(document).ready(function(){
    if($('link[href*="fonts.googleapis.com/css2?family=Almarai"]').length === 0){
        $('head').append('<link href="https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&family=Amiri:ital,wght@0,400;0,700;1,400&family=Aref+Ruqaa:wght@400;700&family=Cairo:wght@400;700;900&family=Caveat:wght@400;700&family=Changa:wght@400;700&family=Dancing+Script:wght@400;700&family=El+Messiri:wght@400;700&family=Katibeh&family=Lalezar&family=Lateef:wght@400;700&family=Lemonada:wght@400;700&family=Lobster&family=Mada:wght@400;700&family=Oswald:wght@400;700&family=Pacifico&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Rakkas&family=Reem+Kufi:wght@400;700&family=Righteous&family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">');
    }
});
</script>

<script>
var allVipData = <?php echo json_encode($vip_data); ?>;
var myLoggedName = "<?php echo $data['user_name']; ?>";


// إضافة كود الأنيميشن العام مرة واحدة
if ($('#nc_chat_animations').length === 0) {
    $('head').append('<style id="nc_chat_animations">@keyframes t_shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-2px); } 75% { transform: translateX(2px); } } @keyframes t_zoom { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }</style>');
}

// نظام الحقن الذكي لتنسيق المحادثة (النسخة النهائية لإصلاح الأسطر)
function updateGlobalChatStyles() {
    var cssRules = '<style id="vip_chat_global_styles">';
    for (var uName in allVipData) {
        var u = allVipData[uName];
        
        if (u && (u.chat_t_c1 || u.chat_b_type > 0 || u.chat_font || u.chat_anim > 0)) {
            var safeName = uName.replace(/"/g, '\\"');
            var pubSel = '.chat_log .avtrig[data-name="' + safeName + '"] ~ .my_text ';
            var privSel = '.privlog[data-name="' + safeName + '"] ';
            
            // 1. تنسيق النص (تم إرجاعه إلى inline لمنع تكسر الأسطر)
            var textCSS = 'font-size: ' + (u.chat_size || '14px') + ' !important; display: inline !important; ';
            
            if(u.chat_font) textCSS += 'font-family: "' + u.chat_font + '", sans-serif !important; ';
            
            // لون وتدريج النص
            if(u.chat_t_type == 1) textCSS += 'background: linear-gradient(to bottom, '+u.chat_t_c1+', '+u.chat_t_c2+') !important; -webkit-background-clip: text !important; color: transparent !important; ';
            else if(u.chat_t_type == 2) textCSS += 'background: linear-gradient(to left, '+u.chat_t_c1+', '+u.chat_t_c2+') !important; -webkit-background-clip: text !important; color: transparent !important; ';
            else if(u.chat_t_c1) textCSS += 'color: ' + u.chat_t_c1 + ' !important; ';
            
            // تأثيرات النص
            if(u.chat_t_eff == 1) textCSS += 'text-shadow: 1px 1px 2px rgba(0,0,0,0.5) !important; ';
            else if(u.chat_t_eff == 2) textCSS += 'text-shadow: 0 0 5px '+u.chat_t_c1+', 0 0 10px '+u.chat_t_c1+' !important; ';
            else if(u.chat_t_eff == 3) textCSS += 'text-shadow: 1px 1px 0 #888, 2px 2px 0 #777, 3px 3px 0 #666 !important; ';
            
            // 2. تنسيق الحاوية (الفقاعة + الأنيميشن يتم تطبيقهم هنا)
            var wrapCSS = 'max-width: 100% !important; word-wrap: break-word !important; ';
            
            // نجعل الحاوية inline-block لتعمل عليها الحركات وخلفية الفقاعة
            if(u.chat_b_type > 0 || u.chat_anim > 0) {
                wrapCSS += 'display: inline-block !important; margin-top: 4px !important; ';
            }
            
            // 🚀 الأنيميشن (نقلناه للحاوية)
            if(u.chat_anim == 1) wrapCSS += 'animation: t_shake 0.4s infinite !important; ';
            else if(u.chat_anim == 2) wrapCSS += 'animation: t_zoom 1.5s infinite !important; ';
            
            if(u.chat_b_type > 0) {
                wrapCSS += 'padding: 6px 14px !important; border-radius: 12px !important; ';
                if(u.chat_b_type == 1) wrapCSS += 'background: ' + u.chat_b_c1 + ' !important; ';
                else if(u.chat_b_type == 2) wrapCSS += 'background: linear-gradient(to bottom, '+u.chat_b_c1+', '+u.chat_b_c2+') !important; ';
                else if(u.chat_b_type == 3) wrapCSS += 'background: linear-gradient(to left, '+u.chat_b_c1+', '+u.chat_b_c2+') !important; ';
                
                if(u.chat_b_eff == 1) wrapCSS += 'box-shadow: 2px 2px 5px rgba(0,0,0,0.3) !important; ';
                else if(u.chat_b_eff == 2) wrapCSS += 'box-shadow: 0 0 8px ' + u.chat_b_c1 + ' !important; ';
                else wrapCSS += 'box-shadow: 0 1px 3px rgba(0,0,0,0.1) !important; ';
            }
            
            cssRules += pubSel + '.chat_message, ' + privSel + '.hunter_private, ' + privSel + '.target_private { ' + wrapCSS + '} ';
            cssRules += pubSel + '.chat_tmessage, ' + pubSel + '.mbubble, ' + pubSel + '.bubble { ' + textCSS + '} ';
        }
    }
    cssRules += '</style>';
    $('#vip_chat_global_styles').remove();
    $('head').append(cssRules);
}


// رادار المزامنة الحية (يعمل بصمت ولا يعتمد على الكاش)
setInterval(function(){
    $.post('addons/name-color/system/get_vip_data.php', { check_live: 1 }, function(data){
        if(data) {
            try {
                var newData = JSON.parse(data);
                // إذا تم اكتشاف أي تعديل جديد في قاعدة البيانات
                if(JSON.stringify(newData) !== JSON.stringify(allVipData)) {
                    allVipData = newData;
                    
                    // مسح التأثيرات القديمة لضمان عدم التكرار
                    $('.nc_pro_frame').remove();
                    $('.nc_profile_custom_css').remove();
                    $('.custom_admin_badge_wrap').remove();
                    $('.modern_like_wrapper_div').remove();
                    $('.locked_profile_overlay').remove();
                    $('.profile_video_bg').remove();
                    $('.nc_profile_effect_overlay').remove();

                    // إزالة فئات التطبيق لكي يقبلها من جديد
                    $('.frame_applied').removeClass('frame_applied');
                    $('.full_video_bg_active').removeClass('full_video_bg_active');
                    $('.vip_applied').removeClass('vip_applied');
                    
                    // تصفير خلفيات القوائم استعداداً للألوان الجديدة
                    $('.user_item, .chat_log, .priv_item').css({
                        'background':'', 'box-shadow':'', 'border':'', 
                        'margin-top':'', 'margin-bottom':'', 'border-radius':''
                    });

                    // إعادة طلاء وتطبيق التأثيرات الجديدة فوراً وبدون رفرش
                    var nameSelectors = '.username, .pro_name, .chat_name, .bname, .c_name, .logs_name, .user_name, .sub_list_name, .priv_name, .menuname';
                    $(nameSelectors).each(function(){ applyVipEffects($(this)); }); 
                    applyLoggedUserFrames();
                    updateGlobalChatStyles();

                    $('#profile_like').show(); // إظهار زر اللايك الأساسي للضمان
                }
            } catch(e){}
        }
    });
}, 6000); 


$(document).ready(function(){
    if ($('#nc_dynamic_img_shapes').length === 0) {
        var styleCSS = '<style id="nc_dynamic_img_shapes">';
        styleCSS += '@import url("https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&family=Amiri:ital,wght@0,400;0,700;1,400&family=Aref+Ruqaa:wght@400;700&family=Cairo:wght@400;700;900&family=Caveat:wght@400;700&family=Changa:wght@400;700&family=Dancing+Script:wght@400;700&family=El+Messiri:wght@400;700&family=Katibeh&family=Lalezar&family=Lateef:wght@400;700&family=Lemonada:wght@400;700&family=Lobster&family=Mada:wght@400;700&family=Oswald:wght@400;700&family=Pacifico&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Rakkas&family=Reem+Kufi:wght@400;700&family=Righteous&family=Tajawal:wght@400;700;900&display=swap");';
        
        styleCSS += '.modern_like_container { display: inline-flex; align-items: center; margin-top: 8px; direction: ltr; }';
        styleCSS += '.modern_like_btn { background: #f2f2f2; border: 1px solid #dcdcdc; border-radius: 6px; padding: 4px 10px; display: flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 2px rgba(0,0,0,0.05); transition: 0.2s; height: 28px; }';
        styleCSS += '.modern_like_btn:hover { background: #e8e8e8; }';
        styleCSS += '.modern_like_btn i { color: #ff3b30; font-size: 14px; transition: 0.2s;}';
        styleCSS += '.modern_like_btn span { color: #666; font-family: Arial, sans-serif; font-weight: bold; font-size: 13px; transition: 0.2s;}';
        styleCSS += '.modern_like_btn.liked_active { background: #f14645 !important; border: 1px solid #e03535 !important; }';
        styleCSS += '.modern_like_btn.liked_active i { color: #ffffff !important; }';
        styleCSS += '.modern_like_btn.liked_active span { color: #ffffff !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.1); }';
        styleCSS += '.modern_like_count { background: #f2f2f2; border: 1px solid #dcdcdc; border-radius: 6px; padding: 0 10px; margin-left: 8px; position: relative; display: flex; align-items: center; justify-content: center; height: 28px; font-family: "Arial Black", Impact, sans-serif; font-weight: 900; color: #111; font-size: 13px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }';
        styleCSS += '.modern_like_count::before { content: ""; position: absolute; left: -5px; top: 50%; transform: translateY(-50%) rotate(45deg); width: 8px; height: 8px; background: #f2f2f2; border-bottom: 1px solid #dcdcdc; border-left: 1px solid #dcdcdc; }';

        styleCSS += '.profile_video_bg { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; pointer-events: none; opacity: 1 !important; }';
        styleCSS += '.profile_background { position: relative; overflow: hidden; background-color: transparent !important; }';
        
        styleCSS += '.full_video_bg_active { position: relative !important; overflow: hidden !important; background: transparent !important; }';
        styleCSS += '.full_video_bg_active > *:not(.profile_video_bg) { position: relative; z-index: 2; }';
        styleCSS += '.full_video_bg_active .modal_top, .full_video_bg_active .pro_top, .full_video_bg_active .modal_bot, .full_video_bg_active .pro_bot, .full_video_bg_active .pad_box { background: transparent !important; box-shadow: none !important; border: none !important; }';
        styleCSS += '.profile_content_above, .modal_wrap_top.pro_top .btable, .modal_wrap_top.pro_top .avatar_text_wrapper { position: relative; z-index: 2; }';

        var p = 'html body ';
        styleCSS += p + '.nc_shape_square img.cavatar, ' + p + '.nc_shape_square img.avav, ' + p + '.nc_shape_square .chat_avatar, ' + p + '.nc_shape_square .user_item_avatar, ' + p + '.nc_shape_square .private_avatar, ' + p + '.nc_shape_square .avatar_spin, ' + p + '.nc_shape_square .profile_avatar { border-radius: 0px !important; }';
        styleCSS += p + '.nc_shape_rounded img.cavatar, ' + p + '.nc_shape_rounded img.avav, ' + p + '.nc_shape_rounded .chat_avatar, ' + p + '.nc_shape_rounded .user_item_avatar, ' + p + '.nc_shape_rounded .private_avatar, ' + p + '.nc_shape_rounded .avatar_spin, ' + p + '.nc_shape_rounded .profile_avatar { border-radius: 12px !important; }';
        styleCSS += p + '.nc_shape_circle img.cavatar, ' + p + '.nc_shape_circle img.avav, ' + p + '.nc_shape_circle .chat_avatar, ' + p + '.nc_shape_circle .user_item_avatar, ' + p + '.nc_shape_circle .private_avatar, ' + p + '.nc_shape_circle .avatar_spin, ' + p + '.nc_shape_circle .profile_avatar { border-radius: 50% !important; }';
        styleCSS += '</style>';
        $('head').append(styleCSS);
    }
});

function applyVipEffects($element) {
    if ($element.hasClass('vip_applied')) return;
    $element.addClass('vip_applied'); 

    var userName = $element.text().trim();
    var uData = allVipData[userName];
    var $container = $element.closest('.user_item, .chat_log, .avtrig, .cavatar, .profile_wrap, .chat_message, .log_item, .bbackhover, .system_log, .priv_item, .conversation_item, .btable, .float_ctop');
    
    // ======== [الإصلاح]: إخراج كود الصورة المتحركة ليعمل دائماً وبدون شروط ========
    if (uData && uData.n_avatar_gif && uData.n_avatar_gif !== "") {
        var $wrapper = $element.closest('.avatar_text_wrapper, .modal_content, .pad_box, .chat_log, .user_item, .priv_item, .conversation_item, .float_ctop, .profile_wrap');
        if ($wrapper.length > 0) {
            $wrapper.find('.avatar_profile, .profile_avatar img, img.cavatar, img.avav, .chat_avatar img, img.avatar_private, .sys_avatar').each(function() {
                if ($(this).attr('src') !== uData.n_avatar_gif) {
                    $(this).attr('src', uData.n_avatar_gif);
                    if($(this).attr('href')) { $(this).attr('href', uData.n_avatar_gif); }
                }
            });
        }
    }

    // [الإصلاح]: إضافة شرط التأكد من وجود العضو لمنع توقف الجافاسكربت
    if (allVipData[myLoggedName] && allVipData[myLoggedName].n_avatar_gif && allVipData[myLoggedName].n_avatar_gif !== "") {
         $('#main_mob_menu .avatar_menu, .float_ctop .glob_av, .avmmenu .glob_av').each(function(){
             if ($(this).attr('src') !== allVipData[myLoggedName].n_avatar_gif) {
                 $(this).attr('src', allVipData[myLoggedName].n_avatar_gif);
             }
         });
    }
    // ===========================================================================


    // =========================================================
    // كود تطبيق تنسيق المحادثة (الفقاعة، لون النص، نوع الخط)
    // =========================================================
    if ($container.hasClass('chat_log') && $element.hasClass('username')) {
        if (uData) { // إضافة حماية: لا تنفذ الكود إلا إذا كان العضو يمتلك بيانات محفوظة
            var $msgWrap = $container.find('.chat_message');
            var $msgText = $container.find('.chat_tmessage');

            if ($msgWrap.length > 0) {
                // 1. تطبيق لون النص
                if (uData.chat_color && uData.chat_color !== "") {
                    $msgWrap[0].style.setProperty('color', uData.chat_color, 'important');
                    if($msgText.length > 0) $msgText[0].style.setProperty('color', uData.chat_color, 'important');
                }
                
                // 2. تطبيق نوع الخط
                if (uData.chat_font && uData.chat_font !== "") {
                    $msgWrap[0].style.setProperty('font-family', '"' + uData.chat_font + '", sans-serif', 'important');
                    if($msgText.length > 0) $msgText[0].style.setProperty('font-family', '"' + uData.chat_font + '", sans-serif', 'important');
                }
                
                // 3. تطبيق خلفية الرسالة (الفقاعة)
                if (uData.chat_bg && uData.chat_bg !== "") {
                    $msgWrap[0].style.setProperty('background', uData.chat_bg, 'important');
                    $msgWrap[0].style.setProperty('padding', '4px 12px', 'important');
                    $msgWrap[0].style.setProperty('border-radius', '12px', 'important');
                    $msgWrap[0].style.setProperty('display', 'inline-block', 'important');
                    $msgWrap[0].style.setProperty('box-shadow', '0 1px 2px rgba(0,0,0,0.1)', 'important');
                    $msgWrap[0].style.setProperty('margin-top', '3px', 'important');
                }
            }
        }
    }



    if ($container.length > 0 && ($container.hasClass('user_item') || $container.hasClass('priv_item') || $container.hasClass('chat_log'))) {
        var hasListBg = false;
        var lBgStyle = "";
        
        // الأولوية لظهور الصورة كخلفية إذا كانت موجودة
        if (uData && uData.l_bg_img && uData.l_bg_img !== "") {
            lBgStyle = 'url(' + uData.l_bg_img + ') center/cover no-repeat';
            hasListBg = true;
        } else if (uData && uData.l_bg_c1 && uData.l_bg_c1 !== "") {
            lBgStyle = uData.l_bg_c1;
            if (uData.l_bg_c2 && uData.l_bg_c2 !== "") {
                lBgStyle = 'linear-gradient(to bottom, ' + uData.l_bg_c1 + ', ' + uData.l_bg_c2 + ')';
            }
            hasListBg = true;
        }

        if (hasListBg) {
            $container[0].style.setProperty('background', lBgStyle, 'important');
            // تأكيد حجم وموضع الصورة لكي تغطي القائمة بشكل متناسق
            if(uData.l_bg_img && uData.l_bg_img !== ""){
                $container[0].style.setProperty('background-size', 'cover', 'important');
                $container[0].style.setProperty('background-position', 'center center', 'important');
            }
            $container[0].style.setProperty('border-radius', '12px', 'important');
            $container[0].style.setProperty('margin-top', '5px', 'important');
            $container[0].style.setProperty('margin-bottom', '5px', 'important');
            $container[0].style.setProperty('border', 'none', 'important');
            
            if (uData.l_bg_s_type == 1 && uData.l_bg_s_color !== "") {
                $container[0].style.setProperty('box-shadow', '2px 2px 5px ' + uData.l_bg_s_color, 'important');
            } else if (uData.l_bg_s_type == 2 && uData.l_bg_s_color !== "") {
                $container[0].style.setProperty('box-shadow', '0 0 8px ' + uData.l_bg_s_color + ', 0 0 15px ' + uData.l_bg_s_color, 'important');
            } else {
                $container[0].style.setProperty('box-shadow', 'none', 'important');
            }
        }
    }

    if ($container.length > 0 && $container.hasClass('profile_wrap')) {
        var uniqueId = $container.attr('id');
        if(!uniqueId) { uniqueId = 'pro_wrap_' + Math.floor(Math.random() * 10000); $container.attr('id', uniqueId); }
        
        if(uData && uData.p_effect && uData.p_effect !== "") {
            if($container.find('.nc_profile_effect_overlay').length === 0) {
                var overlayHtml = '';
                var zIndexVal = 998; // رقم عالي لضمان ظهوره فوق الخلفية وكل شيء آخر
                
                if(uData.p_effect_type === 'video') {
                    overlayHtml = '<video class="nc_profile_effect_overlay" autoplay loop muted playsinline style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:'+zIndexVal+'; pointer-events:none; opacity:'+uData.p_effect_opacity+';"><source src="'+uData.p_effect+'" type="video/mp4"></video>';
                } else {
                    overlayHtml = '<img class="nc_profile_effect_overlay" src="'+uData.p_effect+'" style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:'+zIndexVal+'; pointer-events:none; opacity:'+uData.p_effect_opacity+';">';
                }
                
                $container.append(overlayHtml);
                $container.css({'position':'relative', 'overflow':'hidden'});
            }
        } else {
            $container.find('.nc_profile_effect_overlay').remove();
        }

        if (uData && uData.p_lock === 1 && userName !== myLoggedName) {
            var myRank = parseInt($('body').attr('data-rank')) || 0; // تأكد أن الرتبة تُسحب بشكل صحيح هنا
            var requiredRank = uData.p_lock_rank ? uData.p_lock_rank : 0;
            
            if (myRank < requiredRank) {
                if ($container.find('.nc_profile_lock_css').length === 0) {
                    var lockCss = '<style class="nc_profile_lock_css">';
                    var sel = 'html body #' + $container.attr('id') + ' ';
                    lockCss += sel + '.pro_menu_wrap, ' + sel + '.modal_menu_wrap, ' + sel + '.bmenu, ';
                    lockCss += sel + '.modal_top_right, ' + sel + '.pro_top_right, ' + sel + '.pro_action, ';
                    lockCss += sel + '.modal_zone, ' + sel + '.pro_zone, ' + sel + '.pro_bot, ' + sel + '.modal_bot, ' + sel + '.profile_info_box { display: none !important; } ';
                    lockCss += '</style>';
                    $container.append(lockCss);
                }

                if ($container.find('.locked_profile_overlay').length === 0) {
                    $container.append(
                        '<div class="locked_profile_overlay" style="position: relative; z-index: 9999999; display:flex; flex-direction:column; align-items:center; justify-content:center; padding: 50px 20px; text-align:center; width: 100%; min-height: 250px;">' +
                            '<div style="margin-bottom:15px;">' +
                                '<i class="fa fa-lock proicon" style="font-size:80px; opacity:0.9; text-shadow: 0px 2px 5px rgba(0,0,0,0.2);"></i>' +
                            '</div>' +
                            '<div class="pdetails_text" style="line-height:1.5; font-size:18px; font-weight:bold;">هذا البروفايل مقفول حاليا</div>' +
                        '</div>'
                    );
                }
            }
        }

        if(uData && uData.cover && uData.cover_type === 'video') {
            if($container.find('.profile_video_bg').length === 0) {
                $container.addClass('full_video_bg_active');
                $container.find('.profile_background').css('background-image', 'none');
                
                var videoHTML = '<video class="profile_video_bg" autoplay loop playsinline><source src="cover/' + uData.cover + '" type="video/mp4"></video>';

                $container.prepend(videoHTML);
                
                setTimeout(function(){
                    var vid = $container.find('video.profile_video_bg')[0];
                    if(vid) { vid.load(); vid.play(); }
                }, 100);
            }
        }

        if($container.find('.modern_like_wrapper_div').length === 0 && $container.find('#profile_like').length > 0) {
            var defaultLikeBtn = $container.find('#profile_like');
            var htmlContent = defaultLikeBtn.html() || '';
            var isLiked = defaultLikeBtn.find('.plike_active, .liked_active, .liked').length > 0 || htmlContent.includes('unlike') || htmlContent.includes('fa-heart') || htmlContent.includes('proliked');
            
            var realLikesElem = defaultLikeBtn.find('.plike_count');
            var rLikes = 0;
            if(realLikesElem.length > 0) {
                rLikes = parseInt(realLikesElem.text().replace(/[^0-9]/g, '')) || 0;
            } else {
                rLikes = parseInt(defaultLikeBtn.text().replace(/[^0-9]/g, '')) || 0;
            }
            
            var cLikes = (uData && uData.c_likes) ? parseInt(uData.c_likes) : 0;
            var tLikes = rLikes + cLikes;
            var fLikes = tLikes;
            
            if(tLikes >= 1000000) { fLikes = (tLikes/1000000).toFixed(1) + 'M'; }
            else if(tLikes >= 1000) { fLikes = (tLikes/1000).toFixed(1) + 'K'; }
            
            defaultLikeBtn.hide(); 
            
            var targetUid = (uData && uData.uid) ? uData.uid : '';
            if (!targetUid) {
                var actionBtn = $container.find('.boom_request[data-target]').first();
                targetUid = actionBtn.attr('data-target') || '';
            }
            
            var likeHtml = '<div class="pdetails modern_like_wrapper_div" style="position:relative; z-index:3;"><div class="modern_like_container"><div class="modern_like_btn '+(isLiked ? 'liked_active' : '')+'" data-target="'+targetUid+'"><i class="fa fa-heart"></i><span>Like</span></div><div class="modern_like_count">'+fLikes+'</div></div></div>';
            
            if($container.find('.pro_mood').length > 0) {
                $container.find('.pro_mood').closest('.pdetails').after(likeHtml);
            } else {
                $container.find('.pro_name').closest('.pdetails').after(likeHtml);
            }

            $container.off('click', '.modern_like_btn').on('click', '.modern_like_btn', function(e) {
                e.preventDefault();
                var $customBtn = $(this);
                defaultLikeBtn.trigger('click');
                $customBtn.toggleClass('liked_active');
                setTimeout(function() {
                    var updatedRealLikesElem = defaultLikeBtn.find('.plike_count');
                    var updatedRLikes = 0;
                    if(updatedRealLikesElem.length > 0) {
                        updatedRLikes = parseInt(updatedRealLikesElem.text().replace(/[^0-9]/g, '')) || 0;
                    } else {
                        updatedRLikes = parseInt(defaultLikeBtn.text().replace(/[^0-9]/g, '')) || 0;
                    }
                    var updatedTLikes = updatedRLikes + cLikes;
                    var updatedFLikes = updatedTLikes;
                    if(updatedTLikes >= 1000000) { updatedFLikes = (updatedTLikes/1000000).toFixed(1) + 'M'; }
                    else if(updatedTLikes >= 1000) { updatedFLikes = (updatedTLikes/1000).toFixed(1) + 'K'; }
                    $customBtn.siblings('.modern_like_count').text(updatedFLikes);
                }, 600); 
            });
        }
        
        if(uData && uData.admin_badge && uData.admin_badge !== '') {
            if($container.find('.custom_admin_badge_wrap').length === 0) {
                var badgesArr = uData.admin_badge.split(',');
                var badgesHtml = '';
                
                for(var i=0; i<badgesArr.length; i++) {
                    var bUrl = badgesArr[i].trim();
                    if(bUrl !== '') {
                        badgesHtml += '<img src="' + bUrl + '" style="width:25px; height:25px; margin: 0 3px; object-fit:contain; filter: drop-shadow(0 1px 2px rgba(0,0,0,0.2)); transition: transform 0.2s;" onmouseover="this.style.transform=\'scale(1.15)\'" onmouseout="this.style.transform=\'scale(1)\'">';
                    }
                }
                
                if(badgesHtml !== '') {
                    var adminBadgeBox = '<div class="custom_admin_badge_wrap" style="position:relative; z-index:3; margin-top:5px; text-align:center; display: flex; justify-content: center;">' +
                        '<div style="display:inline-flex; flex-wrap:wrap; justify-content:center; align-items:center; background: rgba(128, 128, 128, 0.25); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 8px; padding: 4px 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">' + 
                        badgesHtml + 
                        '</div></div>';
                    
                    if($container.find('.modern_like_wrapper_div').length > 0) {
                        $container.find('.modern_like_wrapper_div').after(adminBadgeBox);
                    } else if($container.find('#profile_like').closest('.pdetails').length > 0) {
                        $container.find('#profile_like').closest('.pdetails').after(adminBadgeBox);
                    } else if($container.find('.pro_mood').length > 0) {
                        $container.find('.pro_mood').closest('.pdetails').after(adminBadgeBox);
                    } else {
                        $container.find('.pro_name').closest('.pdetails').after(adminBadgeBox);
                    }
                }
            }
        }
    }

    if (uData) {
        $element.empty(); 
        var $textSpan = $('<span class="nc_colored_text"></span>').text(userName);
        
        if (uData.color !== "") {
            if (uData.color.indexOf('#') === 0) {
                $textSpan.css({
                    'color': uData.color, 
                    'font-weight': 'bold', 
                    'display': 'inline-block'
                });
            } else {
                $textSpan.css({
                    'background-image': 'url(' + uData.color + ')', 
                    'background-size': 'cover', 
                    'background-position': 'center center', 
                    '-webkit-background-clip': 'text', 
                    'background-clip': 'text', 
                    'color': 'transparent', 
                    '-webkit-text-fill-color': 'transparent', 
                    'font-weight': 'bold', 
                    'display': 'inline-block'
                });
            }
        }

        if (uData.n_font && uData.n_font !== "") {
            $textSpan[0].style.setProperty('font-family', '"' + uData.n_font + '", sans-serif', 'important');
        }
        
        var hasBg = (uData.n_bg_c1 && uData.n_bg_c1 !== "");
        
        if (hasBg) {
            var $badge = $('<span class="nc_name_badge"></span>');
            
            var bgStyle = uData.n_bg_c1;
            if (uData.n_bg_c2 && uData.n_bg_c2 !== "") {
                bgStyle = 'linear-gradient(to bottom, ' + uData.n_bg_c1 + ', ' + uData.n_bg_c2 + ')';
            }
            
            $badge[0].style.setProperty('display', 'inline-flex', 'important');
            $badge[0].style.setProperty('align-items', 'center', 'important');
            $badge[0].style.setProperty('justify-content', 'center', 'important');
            $badge[0].style.setProperty('padding', '2px 8px', 'important');
            $badge[0].style.setProperty('margin', '0 3px', 'important');
            $badge[0].style.setProperty('border-radius', '8px', 'important');
            $badge[0].style.setProperty('white-space', 'nowrap', 'important');
            $badge[0].style.setProperty('background', bgStyle, 'important');
            
            if (uData.n_bg_s_type == 1 && uData.n_bg_s_color !== "") {
                $badge[0].style.setProperty('box-shadow', '2px 2px 5px ' + uData.n_bg_s_color, 'important');
            } else if (uData.n_bg_s_type == 2 && uData.n_bg_s_color !== "") {
                $badge[0].style.setProperty('box-shadow', '0 0 8px ' + uData.n_bg_s_color + ', 0 0 15px ' + uData.n_bg_s_color, 'important');
            }
            
            if ($element.hasClass('pro_name')) {
                if (uData.verify !== "" && uData.verify !== "0") { $badge.append('<img class="nc_pro_verify" src="' + uData.verify + '" style="width:20px; height:20px; margin-left:5px; object-fit:contain;">'); }
                $badge.append($textSpan);
                if (uData.emo !== "") { $badge.append('<img class="nc_pro_emo" src="' + uData.emo + '" style="width:20px; height:20px; margin-right:5px; object-fit:contain;">'); }
            } else {
                $badge.append($textSpan);
                if (uData.emo !== "") { $badge.append('<img class="nc_pro_emo" src="' + uData.emo + '" style="width:20px; height:20px; margin-right:5px; object-fit:contain;">'); }
            }
            
            $element.append($badge);
            
        } else {
            if ($element.hasClass('pro_name')) {
                if (uData.verify !== "" && uData.verify !== "0") { $element.append('<img class="nc_pro_verify" src="' + uData.verify + '" style="width:20px; height:20px; vertical-align:middle; margin-left:5px; object-fit:contain;">'); }
                $element.append($textSpan);
                if (uData.emo !== "") { $element.append('<img class="nc_pro_emo" src="' + uData.emo + '" style="width:20px; height:20px; vertical-align:middle; margin-right:5px; object-fit:contain;">'); }
            } else {
                $element.append($textSpan);
                if (uData.emo !== "") { $element.append('<img class="nc_pro_emo" src="' + uData.emo + '" style="width:20px; height:20px; vertical-align:middle; margin-right:5px; object-fit:contain;">'); }
            }
        }

        if ($container.length > 0) {
            var isProfile = $container.hasClass('profile_wrap');
            if (isProfile) {
                $container.find('.nc_profile_custom_css').remove();
                if(uData.p_icon !== "" || uData.p_text !== "" || uData.p_btn !== "" || uData.p_font !== "" || uData.p_size !== "" || uData.p_weight !== "") {
                    var pCss = '<style class="nc_profile_custom_css">';
                    var s = 'html body #' + $container.attr('id') + ' ';
                    
                    if(uData.p_icon !== "") pCss += s + '.proicon, ' + s + '.modal_top_item i, ' + s + '.profile_info_box i, ' + s + '.fa, ' + s + '.fas { color: ' + uData.p_icon + ' !important; } ';
                    if(uData.p_btn !== "")  pCss += s + '.modal_selected, ' + s + '.theme_btn { background: ' + uData.p_btn + ' !important; color: #fff !important; border-color: ' + uData.p_btn + ' !important; } ';
                    if(uData.p_text !== "" || uData.p_font !== "" || uData.p_size !== "" || uData.p_weight !== "") {
                        pCss += s + '.pdetails_text, ' + s + '.bcell_mid.bold, ' + s + '.prodata, ' + s + '.modal_menu_item, ' + s + '.sub_text, ' + s + '.pro_name, ' + s + '.pro_mood, ' + s + '.pro_rank, ' + s + '.locked_profile_overlay .pdetails_text { ';
                        if(uData.p_text !== "")   pCss += 'color: ' + uData.p_text + ' !important; ';
                        if(uData.p_font !== "")   pCss += 'font-family: "' + uData.p_font + '", sans-serif !important; ';
                        if(uData.p_size !== "")   pCss += 'font-size: ' + uData.p_size + ' !important; ';
                        if(uData.p_weight === 'italic') { pCss += 'font-style: italic !important; '; } else if(uData.p_weight !== "") { pCss += 'font-weight: ' + uData.p_weight + ' !important; '; }
                        pCss += '} ';
                    }
                    pCss += '</style>';
                    $container.append(pCss);
                }
            }

            if (uData.shape !== "") {
                var radius = (uData.shape === 'square') ? '0px' : (uData.shape === 'rounded') ? '12px' : '50%';
                var shapeClass = 'nc_shape_' + uData.shape;
                var $chatRow = $element.closest('.chat_log');
                if($chatRow.length > 0) {
                    $chatRow.removeClass('nc_shape_square nc_shape_rounded nc_shape_circle').addClass(shapeClass);
                    $chatRow.find('img.cavatar, img.avav').each(function(){ this.style.setProperty('border-radius', radius, 'important'); });
                    $chatRow.find('.chat_avatar').each(function(){ this.style.setProperty('border-radius', radius, 'important'); });
                }
                $container.removeClass('nc_shape_square nc_shape_rounded nc_shape_circle').addClass(shapeClass);
                $container.find('img.avtrig, img.cavatar, img.avav, img.avatar_profile, img.glob_av, img.avatar_private, img.sys_avatar').each(function(){ this.style.setProperty('border-radius', radius, 'important'); });
                $container.find('.chat_avatar, .user_item_avatar, .private_avatar, .avatar_spin, .profile_avatar').each(function(){ this.style.setProperty('border-radius', radius, 'important'); });
            }
            
            if (uData.frame !== "") {
                if (isProfile) {
                    var $spin = $container.find('.avatar_spin').first();
                    if ($spin.length > 0 && !$spin.hasClass('frame_applied')) {
                        $spin.addClass('frame_applied'); $spin.css('position', 'relative'); $spin[0].style.setProperty('overflow', 'visible', 'important');
                        if ($spin.find('.nc_pro_frame').length === 0) { $spin.append('<img class="nc_pro_frame" src="' + uData.frame + '" style="position:absolute; top:-5%; left:-5%; width:110%; height:110%; pointer-events:none; z-index:90;">'); }
                    }
                } else {
                    var $row = $element.closest('.chat_log, .user_item, .priv_item, .conversation_item');
                    if ($row.length > 0) {
                        var $avatarBox = $row.find('.chat_avatar, .user_item_avatar, .private_avatar').first();
                        if ($avatarBox.length > 0 && !$avatarBox.hasClass('frame_applied')) {
                            $avatarBox.addClass('frame_applied'); $avatarBox.css('overflow', 'visible'); $avatarBox[0].style.setProperty('overflow', 'visible', 'important');
                            var $img = $avatarBox.find('img.cavatar, img.avav, img.avatar_private').first();
                            if($img.length > 0){
                                if(!$img.parent().hasClass('nc_frame_wrap')){ $img.wrap('<div class="nc_frame_wrap" style="position:relative; display:inline-block; line-height:0; vertical-align:middle;"></div>'); }
                                $img.parent().append('<img class="nc_pro_frame" src="' + uData.frame + '" style="position:absolute; top:-15%; left:-15%; width:130%; height:130%; pointer-events:none; z-index:90;">');
                            }
                        }
                    }
                }
            }
        }
    }
}


function applyLoggedUserFrames() {
    if (allVipData[myLoggedName]) {
        if (allVipData[myLoggedName].shape !== "") {
            var rRadius = (allVipData[myLoggedName].shape === 'square') ? '0px' : (allVipData[myLoggedName].shape === 'rounded') ? '12px' : '50%';
            var shapeClass = 'nc_shape_' + allVipData[myLoggedName].shape;
            $('#main_mob_menu, .float_ctop, .avmmenu').addClass(shapeClass);
            $('#main_mob_menu .avatar_menu, .float_ctop .glob_av, .avmmenu .glob_av').each(function(){ this.style.setProperty('border-radius', rRadius, 'important'); $(this).parent()[0].style.setProperty('border-radius', rRadius, 'important'); });
        }
        if (allVipData[myLoggedName].frame !== "") {
            $('#main_mob_menu .avatar_menu, .float_ctop .glob_av, .avmmenu .glob_av').each(function(){
                var $av = $(this);
                if (!$av.hasClass('frame_applied')) {
                    $av.addClass('frame_applied'); $av.parents('.show_menu, .menutrig, .float_ctop, .avmmenu, .bcell_mid').each(function(){ this.style.setProperty('overflow', 'visible', 'important'); });
                    if(!$av.parent().hasClass('nc_frame_wrap')){ $av.wrap('<div class="nc_frame_wrap" style="position:relative; display:inline-block; line-height:0; vertical-align:middle;"></div>'); }
                    $av.parent().append('<img class="nc_pro_frame" src="' + allVipData[myLoggedName].frame + '" style="position:absolute; top:-15%; left:-15%; width:130%; height:130%; pointer-events:none; z-index:90;">');
                }
            });
        }
    }
}


// تخزين معرف العضو المستهدف للإدارة
window.current_profile_id = 0;
$(document).on('click', '.get_profile, .drop_user', function() {
    window.current_profile_id = $(this).attr('data-id') || $(this).attr('data') || window.current_profile_id;
});



$(document).ready(function(){


var extra_box = $('#main_input_extra');
if (extra_box.length > 0 && extra_box.find('#btn_chat_style_extra').length === 0) {
    extra_box.append('<div id="btn_chat_style_extra" class="sub_options boom_request" data-boom="box/chat_style_edit" style="cursor:pointer;" title="تنسيق المحادثة"><i class="fa fa-paint-brush" style="font-size: 20px; color: #3498db; line-height: 32px;"></i></div>');
}



    // تفعيل التأثيرات الخاصة بك بشكل طبيعي
    var nameSelectors = '.username, .pro_name, .chat_name, .bname, .c_name, .logs_name, .user_name, .sub_list_name, .priv_name, .menuname';
    $(nameSelectors).each(function(){ applyVipEffects($(this)); }); applyLoggedUserFrames(); 
   updateGlobalChatStyles();


    var nc_observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.addedNodes) {
                $(mutation.addedNodes).each(function() {
                    var $node = $(this);
                    
                    if ($node.hasClass('chat_log') || $node.find('.chat_log').length > 0) {
                        var $logs = $node.hasClass('chat_log') ? $node : $node.find('.chat_log');
                        $logs.each(function(){
                            var $uname = $(this).find('.username');
                            if($uname.length > 0) {
                                var uNameText = $uname.text().trim();
                                if(allVipData[uNameText] && allVipData[uNameText].shape !== "") {
                                    var shape = allVipData[uNameText].shape; var rad = (shape === 'square') ? '0px' : (shape === 'rounded') ? '12px' : '50%';
                                    $(this).addClass('nc_shape_' + shape);
                                    $(this).find('.chat_avatar, img.cavatar, img.avav').each(function(){ this.style.setProperty('border-radius', rad, 'important'); });
                                }
                            }
                        });
                    }

                    if ($node.is(nameSelectors)) { applyVipEffects($node); } else if ($node.find(nameSelectors).length > 0) { $node.find(nameSelectors).each(function(){ applyVipEffects($(this)); }); }
                    
                    // --- سحب وتطبيق ألوان البروفايل (بشكل ذكي يتعرف على صاحب اللوحة المفتوحة) ---
                    if ($node.find('#meditprofile').length > 0 || $node.attr('id') === 'meditprofile' || $node.find('#madminuser').length > 0 || $node.attr('id') === 'madminuser') {
                        
                        // جلب اسم العضو صاحب اللوحة لتطبيق ألوانه الخاصة
                        var targetNameForStyle = myLoggedName;
                        if($node.find('#pro_admin_name').length > 0) {
                            targetNameForStyle = $node.find('#pro_admin_name').text().trim();
                        } else if($node.find('#pro_name').length > 0) {
                            targetNameForStyle = $node.find('#pro_name').text().trim();
                        }

                        if(allVipData[targetNameForStyle]) {
                            var myColors = allVipData[targetNameForStyle];
                            var setCss = '<style class="nc_settings_css">';
                            
                            function makeRule(targetClass, rules) {
                                return 'html body #meditprofile ' + targetClass + ', html body #madminuser ' + targetClass + ' { ' + rules + ' } ';
                            }
                            
                            setCss += makeRule('.modal_zone', 'background: transparent !important; box-shadow: none !important;');
                            setCss += makeRule('.btable.blisting.proitem', 'background: transparent !important;');
                            
                            if(myColors.p_btn !== "")  { setCss += makeRule('.btable.blisting.proitem', 'border: 1px solid ' + myColors.p_btn + ' !important;'); }
                            if(myColors.p_text !== "") { setCss += makeRule('.bcell_mid', 'color: ' + myColors.p_text + ' !important;'); }
                            if(myColors.p_icon !== "") { setCss += makeRule('.proicon', 'color: ' + myColors.p_icon + ' !important;'); }
                            if(myColors.p_font !== "") { setCss += makeRule('.bcell_mid', 'font-family: "' + myColors.p_font + '", sans-serif !important;'); }
                            
                            setCss += '</style>';
                            
                            var targetNode = $node.attr('id') === 'meditprofile' || $node.attr('id') === 'madminuser' ? $node : $node.find('#meditprofile, #madminuser');
                            if(targetNode.find('.nc_settings_css').length === 0) {
                                targetNode.append(setCss);
                            }
                        }
                    }
                    
                    // --- 1. زرع الأزرار في البروفايل الشخصي (للعضو نفسه) ---
                    if ($node.find('#meditprofile').length > 0 || $node.attr('id') === 'meditprofile') {
                        var myUserRank    = <?php echo isset($data['user_rank']) ? (int)$data['user_rank'] : 0; ?>;
                        var btnNameRank   = <?php echo isset($c2_data[0]) ? (int)$c2_data[0] : 1; ?>;
                        var btnFontRank   = <?php echo isset($c2_data[2]) ? (int)$c2_data[2] : 1; ?>;
                        var btnNameBgRank = <?php echo isset($c2_data[4]) ? (int)$c2_data[4] : 1; ?>;
                        var btnFrameRank  = <?php echo isset($c3_data[0]) ? (int)$c3_data[0] : 1; ?>;
                        var btnListBgRank = <?php echo isset($c3_data[2]) ? (int)$c3_data[2] : 1; ?>;
                        var btnEmoRank    = <?php echo isset($c4_data[0]) ? (int)$c4_data[0] : 1; ?>;
                        var btnBadgeRank  = <?php echo isset($c4_data[2]) ? (int)$c4_data[2] : 0; ?>;
                        var btnVerifyRank = <?php echo isset($c5_data[0]) ? (int)$c5_data[0] : 1; ?>;
                        var btnShapeRank  = <?php echo isset($c5_data[2]) ? (int)$c5_data[2] : 1; ?>;
                        var btnColorRank  = <?php echo isset($c6_data[0]) ? (int)$c6_data[0] : 1; ?>;
                        var btnLikesRank  = <?php echo isset($c7_data[0]) ? (int)$c7_data[0] : 0; ?>;
                        var btnLockRank   = <?php echo isset($c7_data[2]) ? (int)$c7_data[2] : 1; ?>;
                        var btnBgRank     = <?php echo isset($c8_data[0]) ? (int)$c8_data[0] : 0; ?>; // خلفية البروفايل
var btnEffectRank = <?php echo isset($c8_data[2]) ? (int)$c8_data[2] : 0; ?>; // إيفكت البروفايل
var btnGifRank    = <?php echo isset($c8_data[4]) ? (int)$c8_data[4] : 0; ?>; // الصورة المتحركة
var btnChatMemberRank = <?php echo isset($c9_data[0]) ? (int)$c9_data[0] : 1; ?>;

                        
                        if ($('.pro_menu_wrap ul').find('#personal_addons_tab').length === 0) {
                            $('.pro_menu_wrap ul').append('<li id="personal_addons_tab" class="modal_menu_item" data="meditprofile" data-z="personal_addons">إضافات</li>');
                            $('#meditprofile').append('<div class="modal_zone hide_zone pad25 tpad15" id="personal_addons"></div>');
                        }
                        var addons_container = $('#personal_addons');
                       
                        if(myUserRank >= btnGifRank && addons_container.find('#btn_avatar_gif').length === 0) { addons_container.append('<div id="btn_avatar_gif" class="btable blisting proitem boom_request" data-boom="box/avatar_gif_edit"><div class="bcell_mid"><i class="fa fa-user-circle proicon" style="color: #2ecc71;"></i>صورة شخصية متحركة</div></div>'); }

if(myUserRank >= btnBgRank && addons_container.find('#btn_profile_bg').length === 0) { addons_container.append('<div id="btn_profile_bg" class="btable blisting proitem boom_request" data-boom="box/profile_bg_edit"><div class="bcell_mid"><i class="fa fa-image proicon" style="color: #9c27b0;"></i>خلفية البروفايل</div></div>'); }
if(myUserRank >= btnEffectRank && addons_container.find('#btn_profile_effect').length === 0) { addons_container.append('<div id="btn_profile_effect" class="btable blisting proitem boom_request" data-boom="box/profile_effect_edit"><div class="bcell_mid"><i class="fa fa-magic proicon" style="color: #ff007f;"></i>إيفكت البروفايل</div></div>'); }


                        
                        if(myUserRank >= btnNameRank && addons_container.find('#btn_name_color').length === 0) { addons_container.append('<div id="btn_name_color" class="btable blisting proitem boom_request" data-boom="box/name_color_edit"><div class="bcell_mid"><i class="fa fa-paint-brush proicon"></i>تلوين الاسم</div></div>'); }
                        if(myUserRank >= btnFontRank && addons_container.find('#btn_name_font').length === 0) { addons_container.append('<div id="btn_name_font" class="btable blisting proitem boom_request" data-boom="box/name_font_edit"><div class="bcell_mid"><i class="fa fa-font proicon"></i>خط الاسم</div></div>'); }
                        
                       if(myUserRank >= btnChatMemberRank && addons_container.find('#btn_chat_style').length === 0) { 
    addons_container.append('<div id="btn_chat_style" class="btable blisting proitem boom_request" data-boom="box/chat_style_edit"><div class="bcell_mid"><i class="fa fa-comment-dots proicon" style="color: #3498db;"></i>تنسيق المحادثة</div></div>'); 
}

                        
                        if(myUserRank >= btnNameBgRank && addons_container.find('#btn_name_bg').length === 0) { addons_container.append('<div id="btn_name_bg" class="btable blisting proitem boom_request" data-boom="box/name_bg_edit"><div class="bcell_mid"><i class="fa fa-fill-drip proicon"></i>حاوية الاسم الملونة</div></div>'); }
                        if(myUserRank >= btnListBgRank && addons_container.find('#btn_list_bg').length === 0) { addons_container.append('<div id="btn_list_bg" class="btable blisting proitem boom_request" data-boom="box/list_bg_edit"><div class="bcell_mid"><i class="fa fa-list-alt proicon"></i>خلفية القائمة</div></div>'); }
                        if(myUserRank >= btnFrameRank && addons_container.find('#btn_avatar_frame').length === 0) { addons_container.append('<div id="btn_avatar_frame" class="btable blisting proitem boom_request" data-boom="box/avatar_frame_edit"><div class="bcell_mid"><i class="fa fa-crop proicon"></i>إطار لصورتي</div></div>'); }
                        if(myUserRank >= btnShapeRank && addons_container.find('#btn_avatar_shape').length === 0) { addons_container.append('<div id="btn_avatar_shape" class="btable blisting proitem boom_request" data-boom="box/avatar_shape_edit"><div class="bcell_mid"><i class="fa fa-user-circle proicon"></i>شكل الصورة</div></div>'); }
                        if(myUserRank >= btnEmoRank && addons_container.find('#btn_user_emo').length === 0) { addons_container.append('<div id="btn_user_emo" class="btable blisting proitem boom_request" data-boom="box/user_emo_edit"><div class="bcell_mid"><i class="fa fa-smile-wink proicon"></i>ايموشن</div></div>'); }
                        if(myUserRank >= btnVerifyRank && addons_container.find('#btn_user_verify').length === 0) { addons_container.append('<div id="btn_user_verify" class="btable blisting proitem boom_request" data-boom="box/user_verify_edit"><div class="bcell_mid"><i class="fa fa-check-circle proicon" style="color: #1da1f2;"></i>توثيق الحساب</div></div>'); }
                        if(myUserRank >= btnColorRank && addons_container.find('#btn_profile_color').length === 0) { addons_container.append('<div id="btn_profile_color" class="btable blisting proitem boom_request" data-boom="box/profile_color_edit_v3"><div class="bcell_mid"><i class="fa fa-palette proicon" style="color: #00ccff;"></i>تلوين البروفايل</div></div>'); }
                        if(myUserRank >= btnLikesRank && addons_container.find('#btn_add_likes').length === 0) { addons_container.append('<div id="btn_add_likes" class="btable blisting proitem boom_request" data-boom="box/add_likes_edit"><div class="bcell_mid"><i class="fa fa-heart proicon" style="color: #ff3b30;"></i>زيادة اللايكات</div></div>'); }
                        
                        if(myUserRank >= btnLockRank && addons_container.find('#btn_profile_lock').length === 0) { addons_container.append('<div id="btn_profile_lock" class="btable blisting proitem boom_request" data-boom="box/profile_lock_edit"><div class="bcell_mid"><i class="fa fa-lock proicon" style="color: #e74c3c;"></i>قفل البروفايل</div></div>'); }
                        if(myUserRank >= btnBadgeRank && addons_container.find('#btn_admin_badge').length === 0) { addons_container.append('<div id="btn_admin_badge" class="btable blisting proitem boom_request" data-boom="box/admin_badge_edit"><div class="bcell_mid"><i class="fa fa-medal proicon" style="color: #ffd700;"></i>أوسمة إدارية</div></div>'); }
                        

                    }
                    
                    // --- 2. زرع الأزرار في لوحة الإدارة (admin_user.php) ---
                    if ($node.find('#madminuser').length > 0 || $node.attr('id') === 'madminuser') {
                        
                        // 🔥 الإصلاح السحري: سحب الأيدي (ID) الصحيح من أزرار اللوحة المفتوحة بدلاً من المتغير العام
                        var adminNode = $node.find('#madminuser').length > 0 ? $node.find('#madminuser') : $node;
                        var targetUserUid = adminNode.find('.boom_request[data-target]').first().attr('data-target');
                        
                        var admin_container = adminNode.find('#admin_pro_details').length ? adminNode.find('#admin_pro_details') : adminNode;
                        var myUserRank = <?php echo isset($data['user_rank']) ? (int)$data['user_rank'] : 0; ?>;
                        
                        var btnNameAdmin   = <?php echo isset($c2_data[1]) ? (int)$c2_data[1] : 0; ?>;
                        var btnFontAdmin   = <?php echo isset($c2_data[3]) ? (int)$c2_data[3] : 0; ?>;
                        var btnNameBgAdmin = <?php echo isset($c2_data[5]) ? (int)$c2_data[5] : 0; ?>;
                        var btnFrameAdmin  = <?php echo isset($c3_data[1]) ? (int)$c3_data[1] : 0; ?>;
                        var btnListBgAdmin = <?php echo isset($c3_data[3]) ? (int)$c3_data[3] : 0; ?>;
                        var btnEmoAdmin    = <?php echo isset($c4_data[1]) ? (int)$c4_data[1] : 0; ?>;
                        var btnBadgeAdmin  = <?php echo isset($c4_data[3]) ? (int)$c4_data[3] : 0; ?>;
                        var btnVerifyAdmin = <?php echo isset($c5_data[1]) ? (int)$c5_data[1] : 0; ?>;
                        var btnShapeAdmin  = <?php echo isset($c5_data[3]) ? (int)$c5_data[3] : 0; ?>;
                        var btnColorAdmin  = <?php echo isset($c6_data[1]) ? (int)$c6_data[1] : 0; ?>;
                        var btnLikesAdmin  = <?php echo isset($c7_data[1]) ? (int)$c7_data[1] : 0; ?>;
                        var btnLockAdmin   = <?php echo isset($c7_data[3]) ? (int)$c7_data[3] : 0; ?>;
                        var btnBgAdmin     = <?php echo isset($c8_data[1]) ? (int)$c8_data[1] : 0; ?>; // خلفية البروفايل للإدارة
var btnEffectAdmin = <?php echo isset($c8_data[3]) ? (int)$c8_data[3] : 0; ?>; // إيفكت البروفايل للإدارة
var btnGifAdmin    = <?php echo isset($c8_data[5]) ? (int)$c8_data[5] : 0; ?>; // الصورة المتحركة للإدارة

                        
                        if(admin_container.find('.admin_addons_divider').length === 0) {
                            admin_container.append('<div class="admin_addons_divider" style="margin:15px 0; border-top:2px dashed rgba(0,0,0,0.1); position:relative; text-align:center;"><span style="background:#fff; padding:0 10px; color:#888; font-size:12px; position:relative; top:-10px;">إضافات الإدارة</span></div>');
                        }

                         
                         if(myUserRank >= btnGifAdmin && admin_container.find('#adm_btn_avatar_gif').length === 0) { admin_container.append('<div id="adm_btn_avatar_gif" class="btable blisting proitem boom_request" data-boom="box/avatar_gif_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-user-circle proicon" style="color:#2ecc71;"></i>صورة متحركة للعضو</div></div>'); }

if(myUserRank >= btnBgAdmin && admin_container.find('#adm_btn_profile_bg').length === 0) { admin_container.append('<div id="adm_btn_profile_bg" class="btable blisting proitem boom_request" data-boom="box/profile_bg_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-image proicon" style="color:#9c27b0;"></i>خلفية بروفايل العضو</div></div>'); }
if(myUserRank >= btnEffectAdmin && admin_container.find('#adm_btn_profile_effect').length === 0) { admin_container.append('<div id="adm_btn_profile_effect" class="btable blisting proitem boom_request" data-boom="box/profile_effect_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-magic proicon" style="color:#ff007f;"></i>إيفكت بروفايل العضو</div></div>'); }


   
                        if(myUserRank >= btnNameAdmin && admin_container.find('#adm_btn_name_color').length === 0) { admin_container.append('<div id="adm_btn_name_color" class="btable blisting proitem boom_request" data-boom="box/name_color_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-paint-brush proicon"></i>تلوين الاسم للعضو</div></div>'); }
                        if(myUserRank >= btnFontAdmin && admin_container.find('#adm_btn_name_font').length === 0) { admin_container.append('<div id="adm_btn_name_font" class="btable blisting proitem boom_request" data-boom="box/name_font_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-font proicon"></i>تغيير خط العضو</div></div>'); }
                        if(myUserRank >= btnNameBgAdmin && admin_container.find('#adm_btn_name_bg').length === 0) { admin_container.append('<div id="adm_btn_name_bg" class="btable blisting proitem boom_request" data-boom="box/name_bg_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-fill-drip proicon"></i>حاوية الاسم للعضو</div></div>'); }
                        if(myUserRank >= btnListBgAdmin && admin_container.find('#adm_btn_list_bg').length === 0) { admin_container.append('<div id="adm_btn_list_bg" class="btable blisting proitem boom_request" data-boom="box/list_bg_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-list-alt proicon"></i>خلفية القائمة للعضو</div></div>'); }
                        if(myUserRank >= btnFrameAdmin && admin_container.find('#adm_btn_avatar_frame').length === 0) { admin_container.append('<div id="adm_btn_avatar_frame" class="btable blisting proitem boom_request" data-boom="box/avatar_frame_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-crop proicon"></i>إطار صورة العضو</div></div>'); }
                        if(myUserRank >= btnShapeAdmin && admin_container.find('#adm_btn_avatar_shape').length === 0) { admin_container.append('<div id="adm_btn_avatar_shape" class="btable blisting proitem boom_request" data-boom="box/avatar_shape_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-user-circle proicon"></i>شكل صورة العضو</div></div>'); }
                        if(myUserRank >= btnEmoAdmin && admin_container.find('#adm_btn_user_emo').length === 0) { admin_container.append('<div id="adm_btn_user_emo" class="btable blisting proitem boom_request" data-boom="box/user_emo_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-smile-wink proicon"></i>ايموشن للعضو</div></div>'); }
                        if(myUserRank >= btnVerifyAdmin && admin_container.find('#adm_btn_user_verify').length === 0) { admin_container.append('<div id="adm_btn_user_verify" class="btable blisting proitem boom_request" data-boom="box/user_verify_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-check-circle proicon" style="color:#1da1f2;"></i>توثيق حساب العضو</div></div>'); }
                        if(myUserRank >= btnColorAdmin && admin_container.find('#adm_btn_profile_color').length === 0) { admin_container.append('<div id="adm_btn_profile_color" class="btable blisting proitem boom_request" data-boom="box/profile_color_edit_v3" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-palette proicon" style="color:#00ccff;"></i>تلوين بروفايل العضو</div></div>'); }
                        if(myUserRank >= btnLikesAdmin && admin_container.find('#adm_btn_add_likes').length === 0) { admin_container.append('<div id="adm_btn_add_likes" class="btable blisting proitem boom_request" data-boom="box/add_likes_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-heart proicon" style="color:#ff3b30;"></i>تعديل لايكات العضو</div></div>'); }
                       
                        if(myUserRank >= btnLockAdmin && admin_container.find('#adm_btn_profile_lock').length === 0) { admin_container.append('<div id="adm_btn_profile_lock" class="btable blisting proitem boom_request" data-boom="box/profile_lock_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-lock proicon" style="color:#e74c3c;"></i>قفل بروفايل العضو</div></div>'); }
                        if(myUserRank >= btnBadgeAdmin && admin_container.find('#adm_btn_admin_badge').length === 0) { admin_container.append('<div id="adm_btn_admin_badge" class="btable blisting proitem boom_request" data-boom="box/admin_badge_edit" data-target="'+targetUserUid+'"><div class="bcell_mid"><i class="fa fa-medal proicon" style="color:#ffd700;"></i>أوسمة العضو</div></div>'); }
                        
                    
                    }
                });
            }
        });
    });
    nc_observer.observe(document.body, { childList: true, subtree: true });
});


</script>

<?php 
} 
?>
<style>
.custom_admin_badge_wrap {
    position: relative !important;
    z-index: 99 !important;
    top: 6.43332px !important;
    left: -57.6562px !important;
}
</style>
<style>
/* تفعيل السكرول الأنيق للوحة تعديل العضو (الإدارة) */
#madminuser .modal_zone {
    max-height: 380px !important; /* يمكنك تعديل الطول حسب رغبتك */
    overflow-y: auto !important;
    overflow-x: hidden !important;
    
    /* تخصيص السكرول لمتصفح فايرفوكس */
    scrollbar-width: thin;
    scrollbar-color: rgba(128, 128, 128, 0.4) transparent;
}

/* تخصيص شكل السكرول لمتصفحات كروم، سفاري، وإيدج */
#madminuser .modal_zone::-webkit-scrollbar {
    width: 6px;
}
#madminuser .modal_zone::-webkit-scrollbar-track {
    background: transparent;
}
#madminuser .modal_zone::-webkit-scrollbar-thumb {
    background: rgba(128, 128, 128, 0.3);
    border-radius: 10px;
}
#madminuser .modal_zone::-webkit-scrollbar-thumb:hover {
    background: rgba(128, 128, 128, 0.6);
}
/* تفعيل السكرول الأنيق للوحة عرض معلومات بروفايل العضو */
#mprofilemenu .modal_zone {
    max-height: 380px !important; /* يمكنك تعديل الارتفاع حسب حاجتك */
    overflow-y: auto !important;
    overflow-x: hidden !important;
    
    /* تخصيص السكرول لمتصفح فايرفوكس */
    scrollbar-width: thin;
    scrollbar-color: rgba(128, 128, 128, 0.4) transparent;
}

/* تخصيص شكل السكرول لمتصفحات كروم، سفاري، وإيدج */
#mprofilemenu .modal_zone::-webkit-scrollbar {
    width: 6px;
}
#mprofilemenu .modal_zone::-webkit-scrollbar-track {
    background: transparent;
}
#mprofilemenu .modal_zone::-webkit-scrollbar-thumb {
    background: rgba(128, 128, 128, 0.3);
    border-radius: 10px;
}
#mprofilemenu .modal_zone::-webkit-scrollbar-thumb:hover {
    background: rgba(128, 128, 128, 0.6);
}

</style>