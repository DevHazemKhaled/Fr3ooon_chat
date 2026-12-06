<?php 
if(boomAllow($addons['addons_access'])){
require(addonsLang('room_post_reply'));
?>

<script data-cfasync="false">
$(document).ready(function(){
boomAddCss('addons/room_post_reply/files/room_post_reply.css');

$('<div id="reply_container"></div>').insertBefore("#main_input_extra");
$('#log_menu_content').append('<div data="" onclick="replyPost(this);" class="fmenu_item fmenut log_menu_item log_report log_delete"><?php echo $lang["log_reply"]; ?></div>');

var item = $('#reply_container');
item.addClass('background_box add_shadow');
	
replyStorage = function(val){
	localStorage.setItem('log_reply', val);
}
resetReplyPost = function(){
	item.html('');
	item.hide();
	$('#content').focus();
	replyStorage(0);
	resetLogMenu();
}

replyPost = function(t){
	var src = $(t).attr('data');
	replyStorage(src);
	var log = $('#log'+src);
	var src_avt = $('#log'+$(t).attr('data')+' div:first');

    
	if(item.is(':visible')){
		item.html('');
	} else {
		item.html('');
		item.show();
	}
	log.clone().appendTo('#reply_container');
	if($('#log'+src+' #log_sub_reply').is(':visible')){
		var target = $('#reply_container #log_sub_reply').attr('data');
		$('#reply_container li.reply_logs').removeClass('reply_logs');
		$('#reply_container #log_sub_reply').remove();
		replyStorage(target);
	}
	$('#reply_container i').remove();
	$('#reply_container .cdate').remove();
	$('#reply_container .cclear').html('<i onclick="resetReplyPost();" class="fa fa-2x fa-close"></i>');
	$('#content').focus();
	resetLogMenu();
}

var rpWait = 0;
$('#main_input').submit(function(event){
	var target = localStorage.getItem('log_reply');
	if(target == 0){
		return false;
	}
	var message = $('#content').val();
	$('#content').val('');
	if(message == ''){
		rpWait = 0;
		event.preventDefault();
	} else if (/^\s+$/.test(message)){
		rpWait = 0;
		event.preventDefault();
	} else {
		if(rpWait == 0){
			rpWait = 1;
			$.post('addons/room_post_reply/system/action.php', {
				send_reply: 1,
				target: target,
				content: message,
				token: utk,
				}, function(response) {
				    scrollIt(0);
					resetReplyPost();
					rpWait = 0;
				});
			} else {
				event.preventDefault();
			}
		}
		return false;
	});
	

});

</script>

<?php } ?>