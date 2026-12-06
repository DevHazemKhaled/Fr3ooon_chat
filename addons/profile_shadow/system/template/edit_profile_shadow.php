<div class="pad_box">
	<div class="user_edit_color">
		<div class="user_color" data="<?php echo $data['profile_shadow']; ?>">
			<div class="reg_menu_container tmargin10">		
				<div class="reg_menu">
					<ul>
						<li class="reg_menu_item reg_selected" data="color_tab" data-z="reg_color"><?php echo $lang['color']; ?></li>
						<li class="reg_menu_item" data="color_tab" data-z="custom_color"><?php echo $lang['custom']; ?></li>
					</ul>
				</div>
			</div>
			<div id="color_tab">
				<div id="reg_color" class="reg_zone vpad5">
					<?php echo shadowChoice(); ?>
					<div class="clear"></div>
				</div>
				<div id="custom_color" class="reg_zone vpad5 hide_zone">
				    <div id="picker"></div>
					<div class="clear"></div>
				</div>
			</div>
		</div>
		<div class="clear"></div>
	</div>
	<div class="tpad10">
		<button onclick="saveProfileShadow();" class="reg_button theme_btn"> <?php echo $lang['save']; ?></button>
		<button onclick="deleteProfileShadow();" type="button" class="clear_top reg_button delete_btn"><?php echo $lang['delete']; ?></button>	
		<button class="reg_button default_btn cancel_modal"><?php echo $lang['cancel']; ?></button>
	</div>
</div>
<script src="addons/<?php echo $data['addons']; ?>/files/colorpicker/colorpicker.js"></script> 
<?php if(boomAllow($data['addons_access'])){ ?>
<script data-cfasync="false" type="text/javascript">
$(document).ready(function() {
	var picker = new ui.ColorPicker;
	picker.el.appendTo('#picker');
	picker.on('change', function(color){
		$('.user_color').attr('data', color);
		setProfileShadow(color);
	});
    $(document).on('click', '.shadow_choice, .choice', function() {	
		var curColor = $(this).attr('data');
		$('.bccheck').remove();
		$(this).append('<i class="fa fa-check bccheck"></i>');
		var uc = $('.'+curColor).css('background-color');
		$('.user_color').attr('data', uc);
		setProfileShadow(uc);
	});    
	saveProfileShadow = function() {
		var curColor = $('.user_color').attr('data');
		$.post('addons/<?php echo $data['addons']; ?>/system/action.php', {
			save_profile_shadow: 1,
			shadow: curColor,
			token: utk
		}, function(response) {
			unSetProfileShadow();
			hideModal();
		});
	}
	deleteProfileShadow = function() {
		$.post('addons/<?php echo $data['addons']; ?>/system/action.php', {
			remove_profile_shadow: 1,
			token: utk
		}, function(response) {
			unSetProfileShadow();
			hideModal();
		});
	}
	<?php if(!empty($data['profile_shadow'])) {?>
	    setProfileShadow('<?php echo $data['profile_shadow']; ?>');
	<?php } ?>
});
</script> 
<?php } ?>