<script data-cfasync="false">
<?php if(boomAllow($addons['addons_access'])){ ?>
var waitGifts = 0;
sendUserGiftSuccessfully = function(item, action) {
	if(waitGifts == 0){
		waitGifts = 1;
		$.post('addons/gifts/system/send_gift.php', {
			send_user_gift: action,
			target: $(item).attr('data'),
			token: utk,
		}, function(response) {
			if (response == 44) {
				callSaved(system.actionComplete, 1);
				hideModal();
				waitGifts = 0;
			} else {
				callSaved(system.error, 3);
				waitGifts = 0;
			}
		});
	}
}
loadGiftPanelSuccessfully = function(item) {
	var target = $(item).attr('data');
	$.post('addons/gifts/system/gift_panel.php', {
		target: target,
		token: utk,
		}, function(response) {
		showModal(response);
	});
}
<?php } ?>
$(document).ready(function(){
	<?php if(boomAllow($addons['addons_access'])){ ?>
	appAvMenu('other', 'gift gifts_icon', 'ارسل هدية', 'loadGiftPanelSuccessfully(this);');
	appAvMenu('staff', 'gift gifts_icon', 'ارسال هدية', 'loadGiftPanelSuccessfully(this);');
	<?php } ?>
	boomAddCss('addons/gifts/files/gifts.css');
});

</script>