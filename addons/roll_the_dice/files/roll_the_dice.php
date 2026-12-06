<?php  
require(addonsLang('roll_the_dice'));
?>
<script data-cfasync="false" type="text/javascript">
$(document).ready(function () {
	appInputMenu('addons/<?php echo $addons['addons']; ?>/files/skin/dice.svg', 'roll_the_dice();');
	appPrivInputMenu('addons/<?php echo $addons['addons']; ?>/files/skin/dice.svg', 'roll_the_dice_pv();');
});
var tpl_dice_chat = '<div id="dice_game" class="box" > <div class="dice"> <ol class="die-list even-roll" data-roll="1" id="die-1"> <li class="die-item" data-side="1"> <span class="dot"></span> </li> <li class="die-item" data-side="2"> <span class="dot"></span> <span class="dot"></span> </li> <li class="die-item" data-side="3"> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> </li> <li class="die-item" data-side="4"> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> </li> <li class="die-item" data-side="5"> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> </li> <li class="die-item" data-side="6"> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> </li> </ol> </div>';

var tpl_dice_pv = '<div id="dice_game_pv" class="box" > <div class="dice"> <ol class="die-list even-roll" data-roll="1" id="die-1"> <li class="die-item" data-side="1"> <span class="dot"></span> </li> <li class="die-item" data-side="2"> <span class="dot"></span> <span class="dot"></span> </li> <li class="die-item" data-side="3"> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> </li> <li class="die-item" data-side="4"> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> </li> <li class="die-item" data-side="5"> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> </li> <li class="die-item" data-side="6"> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> <span class="dot"></span> </li> </ol> </div> </div>' ;
winnerPlay = function(){
	if(boomSound(1)){
		document.getElementById('winner_sound').play();
	}
}
rollingPlay = function(){
	if(boomSound(1)){
		document.getElementById('rolling_sound').play();
	}
}
removeDice = function(){
	$('#dice_game').remove(); 
	$('#dice_game_pv').remove();
}
playDice = function(d){
	setTimeout(function() {
	const dice = [...document.querySelectorAll(".die-list")];
	dice.forEach(die => {
	    die.classList.toggle("odd-roll");
		die.classList.toggle("even-roll");
		die.dataset.roll = d;
		rollingPlay();
	});
	}, 50); 
}
roll_the_dice = function(){
	$.ajax({
	url: "addons/<?php echo $addons['addons']; ?>/system/action.php",
	type: "post",
	cache: false,
	dataType: 'json',
	    data: {
			roll: 1,
		    token: utk
			},
		success: function(response){
			if(response.code == 2) {
				callSaved(system.error, 3);
				return false;
			}
			if(response.code == 1) {
				removeDice();
				$("#show_chat").append(tpl_dice_chat);
				$('#dice_game').css( "position", "relative" );
				$('#dice_game').css( "top", "30%" ); 
				playDice(response.dice);
				setTimeout(function() {
					if( response.audio == 1 ){
						winnerPlay();
					}
					$("#show_chat ul").append(response.data);
					removeDice();
				}, 1500);
				scrollIt(0);
			}
		
		},
		error: function(){
			removeDice();
			return false;
		}
	});
}
roll_the_dice_pv = function(){
	var target = $('#get_private').attr('value');
	$.ajax({
	url: "addons/<?php echo $addons['addons']; ?>/system/action.php",
	type: "post",
	cache: false,
	dataType: 'json',
	    data: {
			roll: 1,
		    target: target,
		    token: utk
			},
		success: function(response){
			if(response.code == 1) {
				removeDice();
				$("#private_content ul").hide();
				$("#private_content").append(tpl_dice_pv);
				playDice(response.dice);
				setTimeout(function() {
					$('#message_content').focus();
					$("#private_content ul").append(response.data);
					$("#private_content ul").show();
					removeDice();
					scrollPriv(1);
				}, 1500);

			} else { 
			    removeDice();
			    callSaved(system.error, 3);
			}
	    },
		error: function(){
			removeDice();
			return false;
		}
    });	
}
</script> 
<style><?php require_once($addons['addons'].'.css'); ?></style>
<audio class="hidden" id="winner_sound" src="<?php echo $data['domain']; ?>/addons/<?php echo $addons['addons']; ?>/files/winner.mp3"></audio>
<audio class="hidden" id="rolling_sound" src="<?php echo $data['domain']; ?>/addons/<?php echo $addons['addons']; ?>/files/rolling.mp3"></audio>