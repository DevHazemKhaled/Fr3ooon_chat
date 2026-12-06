<?php
/*===============================================*
 |                                               |
 |   Developer        :  [AMEER_PS]              |
 |                                               |
 |   addon name       :  [Vip_Message]           |
 |                                               |
 |   Version          :  [2.0]                   |
 |                                               |
 |   Codychat version :  [CODYCHAT 3.6]          |
 |                                               |
 *===============================================*/
$load_addons = 'aps_vip_msg';
require_once('../../../system/config_addons.php');
if(!boomAllow(10)){
	die();
}
?>
<?php echo elementTitle($data['addons'], 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full">
	<div class="tab_menu">
		<ul>
			<li class="tab_menu_item tab_selected" data="store" data-z="store_setting"><i class="fa fa-cogs"></i> <?php echo $lang['settings']; ?></li>
			<li class="tab_menu_item" data="store" data-z="store_help"><i class="fa fa-question-circle"></i> <?php echo $lang['help']; ?></li>
		</ul>
	</div>
	<div class="page_element">	
		<div class="tpad15">
			<div id="store">
				<div id="store_setting" class="tab_zone">
					<div class="setting_element ">
						<p class="label"><?php echo $lang['limit_feature']; ?></p>
						<select id="set_addon_access">
						<?php echo listRank($data['addons_access'], 1); ?>
						</select>
					</div>
					<div class="setting_element">
						<p class="label"> <?php echo $lang['v_point_g']; ?></p>
						<input id="set_addon_quiz" value="<?php echo $data['custom1']; ?>" class="full_input"  type="number" />
					</div>
					<button onclick="adminRankAmeerV();" type="button" class="clear_top reg_button theme_btn"><i class="fa fa-floppy-o"></i> <?php echo $lang['save']; ?></button>
					<div class="clear"></div>
				</div>
				<div id="store_help" class="tab_zone hide_zone">
					<div class="docu_box">
						<div class="docu_head border_bottom sub_list">
						How to change the points discount column
						</div>
						<div class="docu_content">
							<div class="docu_description">
								<p>
									You can change the column from which points are deducted
									The default is: <span class="theme_color"> quiz_score </span>
									<br>
									To change, go to the following path <span class="theme_color"> ../addons/aps_vip_msg/addons_function.php </span>
									<br>
									And then modify the value of <span class="theme_color">  NAMEQUIZ </span> to the name of the column you want, for example user_point
									
								</p>
							</div>
						</div>
					</div>
				</div>				
			</div>					
			<div class="clear"></div>
		</div>
	</div>
</div>
<div class="config_section">
	<script data-cfasync="false">
		adminRankAmeerV = function(){
			$.post('addons/aps_vip_msg/system/action.php', {
				set_addon_access: $('#set_addon_access').val(),
				set_addon_quiz: $('#set_addon_quiz').val(),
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
	</script>
</div>