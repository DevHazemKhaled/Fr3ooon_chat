<?php

// Sound Effects v.1.0
// Custom plugin by JOOJ
// for Cody chat 3+

require(addonsLang('sound_effects'));

?>


<script data-cfasync="false">

// Sound Effects v.1.0
// Custom plugin by JOOJ
// for Cody chat 3+

$(document).ready(function(){
	<?php if(boomAllow($addons['addons_access'])){ ?>
	appInputMenu('<?php echo $data['domain']; ?>/addons/sound_effects/files/icon.png', 'getSounds();');
	<?php } ?>
	boomAddCss('addons/sound_effects/files/sound_effects.css');
	soundEffectsHTML='<div class="se_menu_container"><div class="sound_effects_menu_text"><?php echo $lang['se_footer_text']; ?></div><div class="sound_effects_menu Wei"><i class="fa fa-volume-up"></i><div class="se_switch_item_switch"><div class="se_switch_wrap"><div class="btable se_bswitch onswitch" data="1"><div class="bball_wrap"><div class="se_bball se_onball"></div></div></div></div></div></div></div>';
	
    playerExists = $('.chat_player');
    if (playerExists.length){
		$('.chat_player').append(soundEffectsHTML);
    }else{
		$('.chat_footer_empty').append(soundEffectsHTML);
	}
	
	soundEffects = 0;
	$(document).on('click', '.se_bswitch', function(){
		var cval = $(this).attr('data');
		if(cval == 1){
			$(this).attr('data', 0);
			$(this).switchClass( "onswitch", "offswitch", 100);
			$(this).find('.se_bball').switchClass( "se_onball", "offball", 100);
			soundEffects = 0;
		}
		else if(cval == 0){
			$(this).attr('data', 1);
			$(this).switchClass( "offswitch", "onswitch", 100);
			$(this).find('.se_bball').switchClass( "offball", "se_onball", 100);
			soundEffects = 1;
		}
	});
	
	var modal = document.getElementById('small_modal');	
	var largeModal = document.getElementById('large_modal');
	
	setTimeout(function(){ 
		soundEffects = 1; 
	}, 3000);
});



soundEffectsEnabled = function(){
	if(soundEffects == 1){
		return true;
	}
}


<?php if(boomAllow($addons['addons_access'])){ ?>

getSounds = function(){
	$.post('addons/sound_effects/system/box.php', { 
		token: utk,
		}, function(response) {
		showModal(response, 400);
	});
}

function sendSound(sound){
	$.post('addons/sound_effects/system/action.php', { 
		content: sound,
		token: utk,
		}, function(response) {
			if (response == 2){
				callSaved(system.error, 3, 'Wei');
			}
			if (response == 3){
				callSaved('<?php echo $lang['too_quickly']; ?>', 3);
			}
			if (response == 1){
				hideAllModal();
			}
	});
}

<?php } ?>


</script>

