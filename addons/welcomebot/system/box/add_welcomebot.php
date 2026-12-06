<?php
$load_addons = 'welcomebot';
require_once('../../../../system/config_addons.php');
if(!boomAllow($cody['can_manage_addons'])){ die(); }
?>
<div class="pad_box" dir="rtl">
	<div class="boom_form">
		<div class="setting_element ">
			<p class="label">عنوان الرسالة (للتنظيم)</p>
			<input id="welcomebot_title" class="full_input" type="text"/>
		</div>
		<div class="setting_element ">
			<p class="label">محتوى رسالة الترحيب</p>
			<textarea id="welcomebot_content" class="full_textarea large_textarea" type="text"></textarea>
		</div>
	</div>
	<button onclick="addWelcomebotData();" type="button" class="reg_button theme_btn"><i class="fa fa-plus"></i> إضافة</button>
</div>
