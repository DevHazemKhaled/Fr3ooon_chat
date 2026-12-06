<script data-cfasync="false" type="text/javascript">
$(document).ready(function() {
	<?php if(boomAllow($addons['addons_access'])){ ?>
	    //appInputMenu('addons/<?php echo $addons['addons']; ?>/files/pmusic.png', 'profileMusicBox();');
		profileMusicBox = function() {
			$.post('addons/<?php echo $addons['addons']; ?>/system/action.php', {
				edit_profile_music: 1,
				token: utk,
			}, function(response) {
				showModal(response, 500);
			});
		}
	<?php } ?>
	
    getProfileMusic = function(t) {
		$.post('addons/<?php echo $addons['addons']; ?>/system/action.php', {
				get_profile_music: 1,
				target: t,
				token: utk,
			}, function(response) {
				if(response == ''){
					return false;
				}
				$('#profile_info .clearbox').prepend('<div id="profile_music" class="listing_half_element info_pro"></div>');
				$('#profile_music').html(response); 
			});
	}

	$(document).on('click','.get_info', function(){
		var target = $(this).attr('data');
		getProfileMusic(target);
	});
    
});
</script> 