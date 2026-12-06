<?php
error_reporting(0);
@ini_set('display_errors', 0);
$system = realpath(__DIR__ . '/../system');
if ($system) { @chdir($system); }
if (file_exists('config_session.php')) require 'config_session.php';
elseif (file_exists('config.php')) require 'config.php';
else { header('Content-Type: application/json'); echo json_encode(array('code'=>0)); exit; }
if (file_exists('function_colors.php')) require_once 'function_colors.php';
if (!function_exists('canColor') || !canColor()) {
    header('Content-Type: application/json');
    echo function_exists('boomError') ? boomError('error') : json_encode(array('code'=>0));
    exit;
}
if (function_exists('start')) start();
$bccolor = isset($data['bccolor']) ? $data['bccolor'] : '';
$isBubble = function_exists('logMode') && logMode(1);
?>
<div class="modal_content">
<div id="tcolor_form" data-boom="action/action_profile" name="svu_text_color" data-color="<?php echo htmlspecialchars($bccolor, ENT_QUOTES, 'UTF-8'); ?>">
<div class="preview_zone">
<p class="label"><?php echo isset($lang['preview']) ? $lang['preview'] : 'Preview'; ?></p>
<p id="preview_text" class="<?php echo function_exists('myBubbleColor') ? myBubbleColor($data) : ''; ?>">Lorem ipsum dolor sit amet.</p>
</div>
<div class="color_choices">
<?php if ((function_exists('canGrad') && canGrad()) || (function_exists('canNeon') && canNeon())) { ?>
<div class="reg_menu_container"><div class="reg_menu"><ul>
<li class="reg_menu_item rselected" data="color_tab" data-z="reg_color"><?php echo isset($lang['color']) ? $lang['color'] : 'Color'; ?></li>
<?php if (function_exists('canNeon') && canNeon()) { ?><li class="reg_menu_item" data="color_tab" data-z="neon_color"><?php echo isset($lang['neon']) ? $lang['neon'] : 'Neon'; ?></li><?php } ?>
<?php if (function_exists('canGrad') && canGrad()) { ?><li class="reg_menu_item" data="color_tab" data-z="grad_color"><?php echo isset($lang['gradient']) ? $lang['gradient'] : 'Gradient'; ?></li><?php } ?>
</ul></div></div>
<?php } ?>
<div id="color_tab">
<div id="reg_color" class="reg_zone vpad5">
<?php
if ($isBubble && function_exists('bubbleColorChoice')) echo bubbleColorChoice($bccolor);
elseif (function_exists('textColorChoice')) echo textColorChoice($bccolor);
elseif (function_exists('colorChoice')) echo colorChoice($bccolor);
?>
<div class="clear"></div>
</div>
<?php if (function_exists('canGrad') && canGrad()) { ?>
<div id="grad_color" class="reg_zone vpad5 hide_zone">
<?php
if ($isBubble && function_exists('bubbleGradChoice')) echo bubbleGradChoice($bccolor);
elseif (function_exists('textGradChoice')) echo textGradChoice($bccolor);
elseif (function_exists('gradChoice')) echo gradChoice($bccolor);
?>
<div class="clear"></div>
</div>
<?php } ?>
<?php if (function_exists('canNeon') && canNeon()) { ?>
<div id="neon_color" class="reg_zone vpad5 hide_zone">
<?php
if ($isBubble && function_exists('bubbleNeonChoice')) echo bubbleNeonChoice($bccolor);
elseif (function_exists('textNeonChoice')) echo textNeonChoice($bccolor);
elseif (function_exists('neonChoice')) echo neonChoice($bccolor);
?>
<div class="clear"></div>
</div>
<?php } ?>
</div>
<div class="clear"></div>
</div>
</div>
</div>
<div class="modal_control">
<button class="reg_button theme_btn boom_form_request" data-form="tcolor_form"><i class="fa fa-save"></i> <?php echo isset($lang['save']) ? $lang['save'] : 'Save'; ?></button>
</div>
<?php
$content = function_exists('clean') ? clean() : '';
echo function_exists('boomOverModal') ? boomOverModal($content) : $content;
