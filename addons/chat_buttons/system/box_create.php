<?php
require('../../../system/config_session.php');
if(!boomAllow(10)){ die(); }
start();
?>
<div id="admin_add_cbtn_form" dir="rtl">
	<div class="modal_content">
		<div id="addcbtn_form" class="form_content">
			<div class="setting_element">
				<p class="label">اسم الزر (يظهر عند تمرير الماوس)</p>
				<input class="form_data full_input" id="b_title" type="text" maxlength="30" placeholder="مثال: لوحة الشرف" />
			</div>
			<div class="setting_element">	
				<p class="label">الأيقونة</p>
				<input class="form_data full_input" id="b_icon" type="text" value="fa-star" />
			</div>
			<div class="setting_element">
				<p class="label">مسار الملف أو كود الاستدعاء</p>
				<input class="form_data full_input" id="b_action" type="text" placeholder="مثال: system/box/leaderboard.php" />
			</div>
            <div class="setting_element">
				<p class="label">مكان ظهور الزر بدقة</p>
				<select class="form_data full_input" id="b_position">
                    <option value="1">الهيدر العلوي - يمين (بجوار الإشعارات)</option>
                    <option value="2">الهيدر العلوي - يسار (بجوار القائمة)</option>
                    <option value="3">الفوتر السفلي - يمين (بجوار قائمة الأعضاء)</option>
                    <option value="4">الفوتر السفلي - يسار (بجوار المشغل)</option>
                    <option value="5">الفوتر السفلي - وسط</option>
                    <option value="6">حقل الكتابة - يمين (بجوار السمايلات)</option>
                    <option value="7">حقل الكتابة - يسار (بجوار المرفقات)</option>
                    <option value="8">القائمة اليسرى الأساسية (للكمبيوتر)</option>
                    <option value="9">القائمة اليسرى المنسدلة (للموبايل)</option>
                    <option value="10">القائمة اليمنى (أعلى قائمة الأعضاء)</option>
                    <option value="11">قائمة البروفايل (الإعدادات الشخصية)</option>
                    <option value="12">قائمة خيارات الغرفة</option>
                </select>
			</div>
		</div>
	</div>
	<div class="modal_control">
		<button type="button" class="reg_button theme_btn" onclick="submitChatBtnAdd();"><i class="fa fa-plus-circle"></i> إضافة الزر</button>
	</div>
</div>

<script>
function submitChatBtnAdd() {
    var title = $('#b_title').val();
    if(title === '') { callSaved('الرجاء كتابة اسم الزر', 3); return; }
    
    $.post('addons/chat_buttons/system/action.php', {
        add_btn: 1, title: title, icon: $('#b_icon').val(), action: $('#b_action').val(), pos: $('#b_position').val(), token: utk
    }, function(res){
        if($.trim(res) === '1') {
            hideModal(); 
            
            // جلب ملف الكونفج بالخلفية وتحديث منطقة الأزرار فقط فورياً
            $.post('addons/chat_buttons/system/config.php', {token: utk}, function(data) {
                $('#cbtn_listing').html($(data).find('#cbtn_listing').html());
            });
            
            callSaved('تمت الإضافة بنجاح', 1);
        } else { 
            callSaved('حدث خطأ', 3); 
        }
    });
}
</script>

<?php echo boomModal(clean()); ?>
