<?php
require('../../../system/config_session.php');
if(!boomAllow(10)){ die(); }
start();
?>
<div id="admin_add_royal_form" dir="rtl">
	<div class="modal_content">
		<div id="addroyal_form" class="form_content">
			<div class="setting_element">
				<p class="label">اسم الزر</p>
				<input class="form_data full_input" id="r_title" type="text" maxlength="30" placeholder="مثال: المتجر" />
			</div>
			<div class="setting_element">	
				<p class="label">الأيقونة</p>
				<input class="form_data full_input" id="r_icon" type="text" value="fa-star" />
			</div>
			<div class="setting_element">
				<p class="label">مسار الملف أو كود الاستدعاء</p>
				<input class="form_data full_input" id="r_action" type="text" placeholder="مثال: system/box/game.php" />
			</div>
		</div>
	</div>
	<div class="modal_control">
		<button type="button" class="reg_button theme_btn" onclick="submitRoyalAdd();"><i class="fa fa-plus-circle"></i> إضافة الزر</button>
	</div>
</div>

<script>
function submitRoyalAdd() {
    var title = $('#r_title').val();
    var icon = $('#r_icon').val();
    var action = $('#r_action').val();
    
    if(title === '') { callSaved('الرجاء كتابة اسم الزر', 3); return; }
    
    $.post('addons/royal_sidebar/system/action.php', {
        create_new_item: 1,
        title: title,
        icon: icon,
        action: action,
        token: utk
    }, function(res){
        if($.trim(res) === '1') {
            hideModal(); 
            loadLob('addons/royal_sidebar/system/config.php'); 
            callSaved('تمت الإضافة', 1);
        } else {
            callSaved('حدث خطأ', 3);
        }
    });
}
</script>
<?php
echo boomModal(clean());
?>
