<script data-cfasync="false" type="text/javascript">
$(document).ready(function() {
	<?php if(boomAllow($addons['addons_access'])){ ?>
		profileShadowBox = function() {
			$.post('addons/<?php echo $addons['addons']; ?>/system/action.php', {
				edit_profile_shadow: 1,
				token: utk,
			}, function(response) {
				showModal(response, 400);
			});
		}
	<?php } ?>
	setProfileShadow = function(t) {
		$('.modal_in').css({'box-shadow': '0 0 20px '+t});
	}
	unSetProfileShadow = function(t) {
		$('.modal_in').css({'box-shadow': ''});
	}
    getProfileShadow = function(t) {
		unSetProfileShadow();
		$.post('addons/<?php echo $addons['addons']; ?>/system/action.php', {
				get_profile_shadow: 1,
				target: t,
				token: utk,
			}, function(response) {
				if(response == ''){
					return false;
				}
				setProfileShadow(response);
			});
	}

	$(document).on('click','.get_info', function(){
		var target = $(this).attr('data');
		getProfileShadow(target);
	});
	$(document).on('click','.cancel_modal, .close_over, .gprivate', function(){
		unSetProfileShadow();
	});
    
});
</script> 