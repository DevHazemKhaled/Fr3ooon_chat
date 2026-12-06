<?php
require('../../../system/config_session.php');
if(!boomAllow(10)){ die(); }

$id = escape($_POST['edit_id'], true);
$q = $mysqli->query("SELECT * FROM boom_royal_menu WHERE id = '$id'");
if($q->num_rows == 0){ die(); }
$m = $q->fetch_assoc();

// استخراج الاسم الأصلي إذا كان الزر أساسياً
$sys_lang = [
    'system_room' => $lang['room_list'], 'system_wall' => $lang['wall'],
    'system_news' => $lang['system_news'], 'system_game' => $lang['games'],
    'system_app'  => $lang['apps'], 'system_tool' => $lang['tools'],
    'system_store'=> $lang['store'], 'system_leader'=> $lang['leaderboard'],
    'system_help' => $lang['help']
];
$title = $m['is_system'] == 1 && isset($sys_lang[$m['m_action']]) ? $sys_lang[$m['m_action']] : $m['m_title'];

start();
?>
<div class="modal_top">
    <div class="modal_top_empty"></div>
    <div class="modal_top_element close_modal bhover"><i class="fa fa-times"></i></div>
</div>

<div id="admin_edit_royal_form" dir="rtl">
	<div class="modal_content">
		<div id="editroyal_form" class="form_content">
            <input type="hidden" id="e_id" value="<?php echo $m['id']; ?>">
			<div class="setting_element">
				<p class="label">اسم الزر</p>
				<input class="form_data full_input" id="e_title" type="text" maxlength="30" value="<?php echo htmlspecialchars($title); ?>" />
			</div>
			<div class="setting_element">	
				<p class="label">الأيقونة</p>
				<input class="form_data full_input" id="e_icon" type="text" value="<?php echo htmlspecialchars($m['m_icon']); ?>" />
			</div>
			<div class="setting_element">
				<p class="label">مسار الملف أو كود الاستدعاء</p>
				<input class="form_data full_input" id="e_action" type="text" value="<?php echo htmlspecialchars($m['m_action']); ?>" />
			</div>
		</div>
	</div>
	<div class="modal_control">
		<button type="button" class="reg_button theme_btn" onclick="submitRoyalEdit();"><i class="fa fa-save"></i> حفظ التعديلات</button>
	</div>
</div>

<script>
function submitRoyalEdit() {
    var id = $('#e_id').val();
    var title = $('#e_title').val();
    var icon = $('#e_icon').val();
    var action = $('#e_action').val();
    
    if(title === '') { callSaved('الرجاء كتابة اسم الزر', 3); return; }
    
    $.post('addons/royal_sidebar/system/action.php', {
        edit_item_id: id, title: title, icon: icon, action: action, token: utk
    }, function(res){
        if($.trim(res) === '1') {
            hideModal(); 
            loadLob('addons/royal_sidebar/system/config.php'); 
            callSaved(system.saved, 1);
        } else {
            callSaved('حدث خطأ', 3);
        }
    });
}
</script>
<?php echo boomModal(clean()); ?>
