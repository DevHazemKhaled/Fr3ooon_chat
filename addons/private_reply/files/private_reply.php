<script data-cfasync="false">
$(document).ready(function(){
var load_addon = '<?php echo $addons['addons']; ?>';	
boomAddCss('addons/<?php echo $addons['addons']; ?>/files/<?php echo $addons['addons']; ?>.css');
<?php 
if(boomAllow($addons['addons_access'])){
require(addonsLang($addons['addons']));
?>

$(document).on('dblclick', '.private_logs', function() {
	var item = $(this).parent().attr('id');
	initPrivateReply(item);
});

$(document).on('click', '.gprivate', function() {
	resetPrivateReply();
});

privateReplyLog = function(item){
	var id = $(item).attr('data');
	initPrivateReply(id);
}

initPrivateReply = function(id){
	var id = id.replace("priv", "");
	var target = $('#pm_reply_control').attr('data');
	var prAvatar = $('#priv'+id+' .avatar_private').attr('src');
	var prText = '<?php echo $lang["private"]; ?>';
	resetPrivateReply();
	if(id == target ){
		resetPrivateReply();
	}
	else {
		$('<div id="pm_reply_controller" class="background_box add_shadow prwraper back_quote bshadow" style="display: block;"><div id="pm_reply_control" class="prcontrol" data="'+id+'"><div class="pravatarwrap"><img id="pruote_avatar" class="pravatar" src="'+prAvatar+'"></div><div class="prusername_wrap"><p class="text_small bold theme_color"><i class="fa fa-reply"></i> <?php echo $lang["log_reply"]; ?></p><p id="pruoted_user" class="prusername bellips">'+prText+'</p></div><div class="prcancel" onclick="resetPrivateReply();"><i class="fa fa-times"></i></div></div>').insertBefore("#priv_input_extra");
		$('#message_content').focus();
	}
}

resetPrivateReply = function(){
	$('#pm_reply_controller').remove();
}

getPrivateReply = function(){
	var pr = $('#pm_reply_control').attr('data');
	resetPrivateReply();
	return pr;
}

var rpWait = 0;
$('#private_input').submit(function(event){
	if(!$('#pm_reply_controller').is(':visible')){
		return false;
	}
	var pvlog = getPrivateReply();
	var target = $('#get_private').attr('value');
	var message = $('#message_content').val();
	$('#message_content').val('');
	if(message == ''){
		rpWait = 0;
		event.preventDefault();
	}
	else if (/^\s+$/.test(message)){
		rpWait = 0;
		event.preventDefault();
	}
	else{
		if(rpWait == 0){
			rpWait = 1;
			$.post('addons/'+load_addon+'/system/action.php', {
				send_reply: 1,
				target: target,
				pvlog: pvlog,
				content: message,
				token: utk,
				}, function(response) {
					if(response == 20){
						$('#message_content').focus();
						callSaved(system.cannotContact, 3);
					}
					else if (response == 100){
						checkRm(2);
					}
					else {
						$('#message_content').focus();
						$("#private_content ul").append(response);
						scrollPriv(1);
					}
					rpWait = 0;
			});
		}
		else {
			event.preventDefault();
		}
	}
	return false;
});
<?php } ?>
});
</script>
