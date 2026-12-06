<?php

// Sound Effects v.1.0
// Custom plugin by JOOJ
// for Cody chat 3+


$load_addons = 'sound_effects';
require_once('../../../system/config_addons.php');

if(!boomAllow(10)){
	die();
}

?>
<style>
</style>
<?php echo elementTitle('puzzle-piece', $data['addons'], 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full">
	<div>
		<div class="tab_menu">
			<ul>
				<li class="tab_menu_item tab_selected" onclick="tabZone(this, 'sound_effects_setting', 'sound_effects');"><i class="fa fa-cogs"></i> <?php echo $lang['settings']; ?></li>
			</ul>
		</div>
	</div>
	<div class="page_element">
		<div class="tpad15">
			<div id="sound_effects">
				<div id="sound_effects_setting" class="tab_zone">
					<div class="setting_element">
						<p class="label"><?php echo $lang['status']; ?></p>
						<select id="set_sound_effects_status">
							<?php echo onOff($data['custom2']); ?>
						</select>
					</div>
					<div class="setting_element">
						<p class="label"><?php echo $lang['limit_feature']; ?></p>
						<select id="set_sound_effects_access">
							<?php echo listRank($data['addons_access'], 1); ?>
						</select>
					</div>
					<div class="setting_element">
						<p class="label"><?php echo $lang['time_limit']; ?></p>
						<select id="set_sound_effects_time">
							<?php echo optionSeconds($data['custom2'], array(5,10,20,30,40,50,60,120,300,600)); ?>
						</select>
					</div>
					<button onclick="saveSettings();" type="button" class="tmargin10 reg_button theme_btn"><i class="fa fa-floppy-o"></i> <?php echo $lang['save']; ?></button>
				</div>
			</div>
		</div>
		<div class="config_section">
			<script data-cfasync="false" type="text/javascript">
				saveSettings = function(){
					$.post('addons/sound_effects/system/action.php', {
						status: $('#set_sound_effects_status').val(),
						addons_access: $('#set_sound_effects_access').val(),
						time: $('#set_sound_effects_time').val(),
						token: utk,
						}, function(response) {
							if(response == 5){
								callSaved(system.saved, 1);
							}
							else{
								callSaved(system.error, 3);
							}
					});	
				}
			</script>
		</div>
	</div>
</div>
