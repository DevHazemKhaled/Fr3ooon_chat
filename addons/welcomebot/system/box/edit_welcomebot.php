<?php
$load_addons = 'welcomebot';
require_once('../../../../system/config_addons.php');
if(!boomAllow($cody['can_manage_addons'])){ die(); }
if(!isset($_POST['edit_welcomebot'])){ die(); }

$id = escape($_POST['edit_welcomebot']);
$get_data = $mysqli->query("SELECT * FROM boom_welcomebot WHERE welcomebot_id = '$id'");
if($get_data->num_rows > 0){ $welcomebot = $get_data->fetch_assoc(); } else { die(); }
?>
<div class="pad_box" dir="rtl">
	<div class="boom_form">
		<div class="setting_element ">
			<p class="label">عنوان الرسالة</p>
			<input id="welcomebot_title" class="full_input" type="text" value="<?php echo $welcomebot['welcomebot_title']; ?>"/>
		</div>
		<div class="setting_element ">
			<p class="label">محتوى رسالة الترحيب</p>
			<textarea id="welcomebot_content" class="full_textarea large_textarea" type="text"><?php echo stripslashes($welcomebot['welcomebot_content']); ?></textarea>
		</div>
	</div>
	<button onclick="changeWelcomebot(<?php echo $welcomebot['welcomebot_id']; ?>);" type="button" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
