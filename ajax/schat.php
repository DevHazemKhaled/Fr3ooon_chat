<?php
error_reporting(0);
@ini_set('display_errors', 0);
$__sys = realpath(__DIR__ . '/../system');
if ($__sys) { @chdir($__sys); }
if (file_exists('config_session.php')) {
	require 'config_session.php';
} else {
	header('Content-Type: application/json');
	echo json_encode(array('etype'=>'error','econtent'=>'config'));
	exit;
}
if (!function_exists('boomAllow') || !boomAllow(100)) {
	if (function_exists('boomError')) echo boomError('error');
	exit;
}
start();
$max_main = isset($setting['max_main']) ? $setting['max_main'] : 300;
$max_priv = isset($setting['max_private']) ? $setting['max_private'] : 200;
$max_emo = isset($setting['max_emo']) ? $setting['max_emo'] : 8;
$max_off = isset($setting['max_offcount']) ? $setting['max_offcount'] : 0;
$speed = isset($setting['speed']) ? $setting['speed'] : 2000;
$max_room = isset($setting['max_room']) ? $setting['max_room'] : 5;
$sub_font = isset($setting['sub_font']) ? $setting['sub_font'] : 0;
$use_logs = isset($setting['use_logs']) ? (string)$setting['use_logs'] : '';
$join_on = (strpos($use_logs, '1') !== false) ? 1 : 0;
$name_on = (strpos($use_logs, '2') !== false) ? 1 : 0;
$act_on = (strpos($use_logs, '3') !== false) ? 1 : 0;
echo elementTitle(isset($lang['chat_settings']) ? $lang['chat_settings'] : 'Chat settings');
?>
<div class="page_full">
<div class="page_element">
<div id="achat_form" data-boom="action/system_save" name="sva_chat" class="form_content">
<div class="setting_element"><p class="label"><?php echo isset($lang['max_main']) ? $lang['max_main'] : 'Max main'; ?></p>
<select class="form_data" name="max_main"><?php echo optionCount($max_main, 100, 1000, 100); ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['max_private']) ? $lang['max_private'] : 'Max private'; ?></p>
<select class="form_data" name="max_priv"><?php echo optionCount($max_priv, 100, 500, 50); ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['max_emo']) ? $lang['max_emo'] : 'Max emo'; ?></p>
<select class="form_data" name="max_emo"><?php echo optionCount($max_emo, 1, 20, 1); ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['max_offcount']) ? $lang['max_offcount'] : 'Max offcount'; ?></p>
<select class="form_data" name="offcount"><?php echo optionCount($max_off, 0, 100, 5); ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['speed']) ? $lang['speed'] : 'Speed'; ?></p>
<select class="form_data" name="chat_speed"><?php echo optionCount($speed, 1500, 5000, 500, 'ms'); ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['max_room']) ? $lang['max_room'] : 'Max room'; ?></p>
<select class="form_data" name="max_room"><?php echo optionCount($max_room, 1, 10, 1); ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['sub_font']) ? $lang['sub_font'] : 'Sub font'; ?></p>
<select class="form_data" name="sub_font"><?php echo yesNo($sub_font); ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['log_join']) ? $lang['log_join'] : 'Log join'; ?></p>
<select class="form_data" name="join_log"><?php echo yesNo($join_on); ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['log_name']) ? $lang['log_name'] : 'Log name'; ?></p>
<select class="form_data" name="name_log"><?php echo yesNo($name_on); ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['log_action']) ? $lang['log_action'] : 'Log action'; ?></p>
<select class="form_data" name="action_log"><?php echo yesNo($act_on); ?></select></div>
</div>
<div class="form_control">
<button type="button" class="reg_button theme_btn boom_form_request" data-form="achat_form"><?php echo isset($lang['save']) ? $lang['save'] : 'Save'; ?></button>
</div>
</div>
</div>
<?php
echo boomPage(clean());
?>
