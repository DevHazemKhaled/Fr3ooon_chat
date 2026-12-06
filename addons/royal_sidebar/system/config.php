<?php
$load_addons = 'royal_sidebar';
require('../../../system/config_addons.php');
if (!boomAllow(10)) { die(); }

$mysqli->query("CREATE TABLE IF NOT EXISTS `boom_royal_menu` (
    `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `m_title` varchar(255) NOT NULL,
    `m_icon` varchar(255) NOT NULL,
    `m_action` varchar(255) NOT NULL,
    `m_order` int(11) NOT NULL DEFAULT '0'
)");
$check_col = $mysqli->query("SHOW COLUMNS FROM `boom_royal_menu` LIKE 'is_system'");
if($check_col->num_rows == 0){
    $mysqli->query("ALTER TABLE `boom_royal_menu` ADD `m_status` int(1) NOT NULL DEFAULT '1'");
    $mysqli->query("ALTER TABLE `boom_royal_menu` ADD `is_system` int(1) NOT NULL DEFAULT '0'");
}

$get_ad = $mysqli->query("SELECT custom1 FROM boom_addons WHERE addons = 'royal_sidebar'");
$ad_data = $get_ad->fetch_assoc();
$welcome_msg = (!empty($ad_data['custom1'])) ? $ad_data['custom1'] : 'الف هلا نورت 🎉';
?>
<?php echo elementTitle('إعدادات القائمة الجانبية', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    
    <div class="page_element">
        <div class="setting_element bborder pad10 bmargin15" style="background:var(--chat-bg); border-radius:8px;">
            <p class="label theme_co" style="font-weight:bold; font-size:14px; margin-bottom:10px;"><i class="fa fa-comment-dots"></i> رسالة الترحيب أسفل الصورة</p>
            <div style="display:flex; flex-wrap: nowrap; gap:10px; align-items: stretch;">
                <input type="text" id="royal_welcome_msg" class="full_input" value="<?php echo htmlspecialchars($welcome_msg); ?>" style="flex: 1; min-width: 0;">
                <button type="button" onclick="saveRoyalWelcome();" class="button theme_btn" style="padding:0 15px; border-radius:5px; font-weight:bold; flex-shrink: 0;"><i class="fa fa-save"></i> حفظ</button>
            </div>
        </div>
    </div>

    <?php
    $hidden_q = $mysqli->query("SELECT * FROM boom_royal_menu WHERE m_status = 0 ORDER BY m_order ASC");
    if($hidden_q->num_rows > 0) {
    ?>
    <div class="page_element">
        <div class="setting_element bborder pad10 bmargin15" style="background:var(--chat-bg); border-radius:8px;">
            <p class="label theme_co" style="font-weight:bold; font-size:14px; margin-bottom:10px;"><i class="fa fa-eye-slash"></i> الأزرار المخفية</p>
            <div style="display:flex; flex-wrap: nowrap; gap:10px; align-items: stretch;">
                <select id="hidden_royal_btns" class="full_input" style="flex: 1; min-width: 0;">
                    <?php 
                    while($h = $hidden_q->fetch_assoc()){ 
                        $title = ($h['is_system'] == 1 && isset($lang[$h['m_title']])) ? $lang[$h['m_title']] : $h['m_title'];
                        echo '<option value="'.$h['id'].'">'.htmlspecialchars($title).'</option>'; 
                    } 
                    ?>
                </select>
                <button type="button" onclick="showRoyalBtn();" class="button ok_btn" style="padding:0 15px; border-radius:5px; font-weight:bold; flex-shrink: 0;"><i class="fa fa-eye"></i> إظهار</button>
            </div>
        </div>
    </div>
    <?php } ?>

	<div class="page_element">
		<div class="admin_add_room">
			<button class="reg_button theme_btn" onclick="openRoyalAddModal();"><i class="fa fa-plus-circle"></i> إضافة زر جديد</button>
		</div>
	</div>
    
	<div class="page_element">
		<div id="royal_listing">
            <?php
            $q = $mysqli->query("SELECT * FROM boom_royal_menu WHERE m_status = 1 ORDER BY m_order ASC");
            if($q->num_rows == 0) {
                echo '<div class="empty_zone text_center vpad15">لا توجد أزرار حالياً</div>';
            }
            while($m = $q->fetch_assoc()){
                $title = ($m['is_system'] == 1 && isset($lang[$m['m_title']])) ? $lang[$m['m_title']] : $m['m_title'];
                
                echo '
                <div id="royal_item_'.$m['id'].'" class="admin_room_item bmargin10 pad10 bshadow" style="background:var(--chat-bg); border-radius:8px; border:1px solid var(--border);">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span class="bold theme_co"><i class="fa '.$m['m_icon'].'"></i> '.htmlspecialchars($title).'</span>
                        <div style="display:flex; gap:5px; flex-shrink:0;">
                            <button type="button" onclick="moveRoyalBtn('.$m['id'].', \'up\');" class="button default_btn" style="padding:4px 8px; border-radius:5px;"><i class="fa fa-arrow-up"></i></button>
                            <button type="button" onclick="moveRoyalBtn('.$m['id'].', \'down\');" class="button default_btn" style="padding:4px 8px; border-radius:5px;"><i class="fa fa-arrow-down"></i></button>
                            <button type="button" onclick="openRoyalEditModal('.$m['id'].');" class="button default_btn" style="padding:4px 10px; border-radius:5px; background-color:#3498db; color:#fff;" title="تعديل"><i class="fa fa-edit"></i> تعديل</button>
                            <button type="button" onclick="hideRoyalBtn('.$m['id'].');" class="button default_btn" style="padding:4px 10px; border-radius:5px; background-color:#f39c12; color:#fff;" title="إخفاء"><i class="fa fa-eye-slash"></i> إخفاء</button>';
                            
                            if($m['is_system'] == 0) {
                                echo '<button type="button" onclick="removeRoyalBtn('.$m['id'].');" class="button theme_btn" style="padding:4px 10px; border-radius:5px;"><i class="fa fa-trash"></i> حذف</button>';
                            }
                echo '
                        </div>
                    </div>
                </div>';
            }
            ?>
		</div>
	</div>
</div>

<script>
function saveRoyalWelcome() {
    var msg = $('#royal_welcome_msg').val();
    $.post('addons/royal_sidebar/system/action.php', { save_welcome: 1, welcome_msg: msg, token: utk }, function(res) {
        if($.trim(res) === '1') { callSaved(system.saved, 1); } else { callSaved('خطأ', 3); }
    });
}
function openRoyalAddModal() { $.post('addons/royal_sidebar/system/box_create.php', { token: utk }, function(res) { $('body').append(res); }); }
function openRoyalEditModal(id) { $.post('addons/royal_sidebar/system/box_edit.php', { edit_id: id, token: utk }, function(res) { $('body').append(res); }); }

function hideRoyalBtn(id) {
    $.post('addons/royal_sidebar/system/action.php', { hide_btn_id: id, token: utk }, function(res) {
        if($.trim(res) === '1') { loadLob('addons/royal_sidebar/system/config.php'); }
    });
}
function showRoyalBtn() {
    var id = $('#hidden_royal_btns').val();
    if(id) {
        $.post('addons/royal_sidebar/system/action.php', { show_btn_id: id, token: utk }, function(res) {
            if($.trim(res) === '1') { loadLob('addons/royal_sidebar/system/config.php'); }
        });
    }
}
function removeRoyalBtn(id) {
    if(confirm('هل أنت متأكد من الحذف النهائي؟')) {
        $.post('addons/royal_sidebar/system/action.php', { remove_item_id: id, token: utk }, function(res) {
            if($.trim(res) === '1') { loadLob('addons/royal_sidebar/system/config.php'); }
        });
    }
}
function moveRoyalBtn(id, dir) {
    $.post('addons/royal_sidebar/system/action.php', { move_item_id: id, move_dir: dir, token: utk }, function(res) {
        if($.trim(res) === '1') { loadLob('addons/royal_sidebar/system/config.php'); }
    });
}
</script>
