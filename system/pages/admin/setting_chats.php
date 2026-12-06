<?php
require(__DIR__ . '/../../config_session.php');

if(!boomAllow(100)){
	die();
}
start();
?>
<?php echo elementTitle($lang['delays']); ?>
<div class="page_full">
	<div class="page_element">
		<div id="achat_form" data-boom="action/system_save" name="sva_delay" class="form_content">
			<div class="setting_element ">
				<p class="label"><?php echo $lang['innactive_logout']; ?></p>
				<select class="form_data" name="act_delay">
					<option value="0"><?php echo $lang['never']; ?></option>
					<?php echo optionMinutes($setting['act_delay'], array(5,10,15,30,60,120,180,360,720,1440,2880,10080)); ?>
				</select>
			</div>
		</div>
		<div class="form_control">
			<button type="button" class="reg_button theme_btn boom_form_request" data-form="achat_form"><?php echo $lang['save']; ?></button>
		</div>
	</div>
</div>
<?php
echo boomPage(clean());
?>
