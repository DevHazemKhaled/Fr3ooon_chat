<?php
$load_addons = basename(dirname(dirname(__FILE__)));
require_once('../../../system/config_addons.php');
if(!boomAllow($cody['can_manage_addons'])){
	die();
}
echo elementTitle($data['addons'], 'loadLob(\'admin/setting_addons.php\');');
?>
<div class="page_full">
	<div class="page_element">
		<div class="tpad15">
			<div id="dice">
				<div id="dice_game_setting" class="tab_zone">
					<div class="setting_element form_left">
						<p class="label"><?php echo $lang['limit_feature']; ?></p>
						<select id="set_access">
							<?php echo listRank($data['addons_access'], 1); ?>
						</select>
					</div>
					<div class="setting_element form_right">
						<p class="label"><?php echo $lang['dice_use']; ?></p>
						<select id="set_system" onchange="loadPointSystem();">
							<option <?php echo selCurrent($data['custom2'], 0); ?> value="0"><?php echo $lang['off']; ?></option>
							<option <?php echo selCurrent($data['custom2'], 3); ?> value="1"><?php echo $lang['dice_quiz_score']; ?></option>
							<option <?php echo selCurrent($data['custom2'], 2); ?> value="2"><?php echo $lang['dice_coin_system']; ?></option>
						</select>
					</div>
					<div class="setting_element form_left">
						<p class="label"><?php echo $lang['dice_winning_number']; ?></p>
						<input id="win_number" min="0" max="6" class="full_input" type="number" value="<?php echo $data['custom1']; ?>"/>
					</div>
					<div class="setting_element form_right">
						<p class="label"><?php echo $lang['dice_skin']; ?></p>
						<select id="set_theme">
							<?php echo listDiceThemes($data['custom8']); ?> 
						</select>
					</div>
					<div class="setting_element form_left">
						<p class="label"><?php echo $lang['dice_size']; ?></p>
						<input id="set_size" class="full_input" type="text" value="<?php echo $data['custom9']; ?>"/>
					</div>
					<div class="setting_element form_right">
						<p class="label"><?php echo $lang['dice_room']; ?></p>
						<select id="set_room">
						    <option <?php echo selCurrent($data['custom10'], 0); ?> value="0"><?php echo $lang['dice_any_room']; ?></option>
							<?php echo roomSelect($data['custom10']); ?> 
						</select>
					</div>
					<div class="system_1">
					<div class="setting_element form_left">
						<p class="label"><?php echo $lang['dice_score_win']; ?></p>
						<input id="score_win" class="full_input" type="number" value="<?php echo $data['custom3']; ?>"/>
					</div>
					<div class="setting_element form_right">
						<p class="label"><?php echo $lang['dice_score_lose']; ?></p>
						<input id="score_lose" class="full_input" type="number" value="<?php echo $data['custom4']; ?>"/>
					</div>
					</div>
					<div class="system_2">
					<div class="setting_element form_left">
						<p class="label"><?php echo $lang['dice_exp_win']; ?></p>
						<input id="exp_win" class="full_input" type="number" value="<?php echo $data['custom5']; ?>"/>
					</div>
					<div class="setting_element form_right">
						<p class="label"><?php echo $lang['dice_exp_lose']; ?></p>
						<input id="exp_lose" class="full_input" type="number" value="<?php echo $data['custom6']; ?>"/>
					</div>
					</div>
					<button id="save_dice_game" onclick="saveRollTheDice();" type="button" class="tmargin10 reg_button theme_btn"><?php echo $lang['save']; ?></button>
				</div>
			</div>
		</div>
		<div class="config_section">
			<script data-cfasync="false">
			saveRollTheDice = function(){
				$.post('addons/<?php echo $load_addons; ?>/system/action.php', {
					save: 1,
					access: $('#set_access').val(),
					system: $('#set_system').val(),
					win_number: $('#win_number').val(),
					score_win: $('#score_win').val(),
					score_lose: $('#score_lose').val(),
					exp_win: $('#exp_win').val(),
					exp_lose: $('#exp_lose').val(),
					set_theme: $('#set_theme').val(),
					set_size: $('#set_size').val(),
					set_room: $('#set_room').val(),
					token: utk,
					}, function(response) {
						if(response == 1){
							callSaved(system.saved, 1);
						}
						else{
							callSaved(system.error, 3);
						}
				});	
			}
			loadPointSystem = function(){
				if($('#set_system').val() == 0){
					$('.system_1').hide();
					$('.system_2').hide();
				}
				if($('#set_system').val() == 1){
					$('.system_1').show();
					$('.system_2').hide();
				}
				if($('#set_system').val() == 2){
					$('.system_2').show();
					$('.system_1').hide();
				}
			}
			loadPointSystem();
			</script>
		</div>
	</div>
</div>