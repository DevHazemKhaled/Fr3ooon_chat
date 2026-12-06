<?php
error_reporting(0);
@ini_set('display_errors', 0);
$system = realpath(__DIR__ . '/../system');
if ($system) { @chdir($system); }
if (file_exists('config_session.php')) require 'config_session.php';
elseif (file_exists('config.php')) require 'config.php';
else { header('Content-Type: application/json'); echo json_encode(array('code'=>0)); exit; }
if (!function_exists('boomAllow') || !boomAllow(100)) {
    header('Content-Type: application/json');
    echo function_exists('boomError') ? boomError('error') : json_encode(array('code'=>0));
    exit;
}
if (function_exists('start')) start();
function _sc($key, $default = 0) {
    global $setting;
    return (isset($setting[$key]) && $setting[$key] !== null && $setting[$key] !== '') ? $setting[$key] : $default;
}
function _logsOn($n) {
    global $setting;
    if (!isset($setting['use_logs']) || $setting['use_logs'] === null || $setting['use_logs'] === '') return false;
    return (bool)@preg_match('@[' . $n . ']@i', (string)$setting['use_logs']);
}
?>
<?php echo function_exists('elementTitle') ? elementTitle(isset($lang['chat_settings']) ? $lang['chat_settings'] : 'Chat settings') : '<h3>Chat settings</h3>'; ?>
<div class="page_full">
<div class="page_element">
<div id="achat_form" data-boom="action/system_save" name="sva_chat" class="form_content">
<div class="setting_element"><p class="label"><?php echo isset($lang['max_main']) ? $lang['max_main'] : 'Max main'; ?></p>
<select class="form_data" name="max_main"><?php echo function_exists('optionCount') ? optionCount(_sc('max_main', 300), 100, 1000, 100) : ''; ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['max_private']) ? $lang['max_private'] : 'Max private'; ?></p>
<select class="form_data" name="max_priv"><?php echo function_exists('optionCount') ? optionCount(_sc('max_private', 200), 100, 500, 50) : ''; ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['max_emo']) ? $lang['max_emo'] : 'Max emo'; ?></p>
<select class="form_data" name="max_emo"><?php echo function_exists('optionCount') ? optionCount(_sc('max_emo', 8), 1, 20, 1) : ''; ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['max_offcount']) ? $lang['max_offcount'] : 'Max offcount'; ?></p>
<select class="form_data" name="offcount"><?php echo function_exists('optionCount') ? optionCount(_sc('max_offcount', 0), 0, 100, 5) : ''; ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['speed']) ? $lang['speed'] : 'Speed'; ?></p>
<select class="form_data" name="chat_speed"><?php echo function_exists('optionCount') ? optionCount(_sc('speed', 2000), 1500, 5000, 500, 'ms') : ''; ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['max_room']) ? $lang['max_room'] : 'Max room'; ?></p>
<select class="form_data" name="max_room"><?php echo function_exists('optionCount') ? optionCount(_sc('max_room', 5), 1, 10, 1) : ''; ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['sub_font']) ? $lang['sub_font'] : 'Sub font'; ?></p>
<select class="form_data" name="sub_font"><?php echo function_exists('yesNo') ? yesNo(_sc('sub_font', 0)) : ''; ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['log_join']) ? $lang['log_join'] : 'Log join'; ?></p>
<select class="form_data" name="join_log"><?php echo function_exists('yesNo') ? yesNo(_logsOn(1)) : ''; ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['log_name']) ? $lang['log_name'] : 'Log name'; ?></p>
<select class="form_data" name="name_log"><?php echo function_exists('yesNo') ? yesNo(_logsOn(2)) : ''; ?></select></div>
<div class="setting_element"><p class="label"><?php echo isset($lang['log_action']) ? $lang['log_action'] : 'Log action'; ?></p>
<select class="form_data" name="action_log"><?php echo function_exists('yesNo') ? yesNo(_logsOn(3)) : ''; ?></select></div>
</div>
<div class="form_control">
<button type="button" class="reg_button theme_btn boom_form_request" data-form="achat_form"><?php echo isset($lang['save']) ? $lang['save'] : 'Save'; ?></button>
</div>
</div>
</div>
<?php
echo function_exists('boomPage') ? boomPage(function_exists('clean') ? clean() : '') : '';
