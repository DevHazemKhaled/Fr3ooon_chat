<?php
$load_addons = 'user_sex';
require_once('../../../system/config_addons.php');

if(!boomAllow(11)){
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
				<li class="tab_menu_item tab_selected" onclick="tabZone(this, 'add_user_setting', 'user_sex');"><i class="fa fa-cogs"></i> <?php echo $lang['settings']; ?></li>
			</ul>
		</div>
	</div>
	<div class="page_element">
		<div class="tpad15">
			<div id="user_sex">
				<div id="add_user_setting" class="tab_zone">
					<div class="setting_element ">
						<p class="label"><?php echo $lang['limit_feature']; ?></p>
						<select id="set_addon_access">
							<?php echo listRank($data['addons_access'], 1); ?>
						</select>
					</div>
					<div class="setting_element ">
						<p class="label"><?php echo $lang['addon_skin']; ?></p>
						<select id="set_mode">
							<option value="1" <?php echo $data['custom1']==1?'selected':''; ?> >FontAwaesome</option>
							<option value="2" <?php echo $data['custom1']==2?'selected':''; ?> >Png</option>
							<option value="3" <?php echo $data['custom1']==3?'selected':''; ?> >Svg</option>
							<option value="4" <?php echo $data['custom1']==4?'selected':''; ?> >Gif</option>
						</select>
					</div>
					<button onclick="saveSettingsSx();" type="button" class="clear_top reg_button theme_btn"><i class="fa fa-floppy-o"></i> <?php echo $lang['save']; ?></button>
				</div>
			</div>
		</div>
		<div class="config_section">
			<script data-cfasync="false" type="text/javascript">
				saveSettingsSx = function(){
					$.post('addons/user_sex/system/action.php', {
						set_addon_access: $('#set_addon_access').val(),
						set_mode: $('#set_mode').val(),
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
