<?php
$load_addons = 'clear_room';
require('../../../system/config_addons.php');

if (!canManageAddons()) {
    die();
}

?>
<?php echo elementTitle($addons['addons'], 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full">
    <div>
        <div class="tab_menu">
            <ul>
                <li class="tab_menu_item tab_selected" data="codeit" data-z="codeit_settings"><?php echo $lang['settings']; ?></li>
            </ul>
        </div>
    </div>
    <div class="page_element">
        <div class="tpad15">
            <div id="codeit">
                <div id="codeit_settings" class="tab_zone">
                    <div class="setting_element ">
                        <p class="label"><?php echo $lang['limit_feature']; ?></p>
                        <select id="set_clear_room_access">
                            <?php echo listRankStaff($addons['addons_access']); ?>
                        </select>
                    </div>
                    <div class="setting_element">
                        <p class="label"><?php echo $lang['whereicon']; ?></p>
                        <select id="clear_roomDedar">
                            <option value="1" <?php if ($addons['custom1']) echo 'selected'; ?>>
                               <?php echo $lang['privatesmsg'];?>
                            </option>

                            <option value="2" <?php if ($addons['custom1']) echo 'selected'; ?>>
                               <?php echo $lang['botright'] ;?>
                            </option>

                            <option value="3" <?php if ($addons['custom1']) echo 'selected'; ?>>
                               <?php echo $lang['botleft'] ;?>
                            </option>

                            <option value="4" <?php if ($addons['custom1']) echo 'selected'; ?>>
                               <?php echo $lang['usrslists'];?>
                            </option>

                            <option value="5" <?php if ($addons['custom1']) echo 'selected'; ?>>
                                <?php echo $lang['iconslog'] ;?>
                            </option>
                        </select>
                    </div>

                    <button onclick="saveclear_room();" type="button" class="tmargin10 reg_button theme_btn"><i class="fa fa-floppy-o"></i> <?php echo $lang['save']; ?></button>
                </div>
            </div>
        </div>
        <div class="config_section">
            <script data-cfasync="false" type="text/javascript">
                saveclear_room = function() {
                    $.post('addons/clear_room/system/action.php', {
                        set_clear_room_access: $('#set_clear_room_access').val(),
                        clear_roomDedar: $('#clear_roomDedar').val()
                   }, function(response) {
					}, 'json');	
				}
            </script>
        </div>
    </div>
</div>