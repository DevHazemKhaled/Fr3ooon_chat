<?php

// Sound Effects v.1.0
// Custom plugin by JOOJ
// for Cody chat 3+


function canSendSound(){
	global $data, $cody;
	if(boomAllow($data['addons_access']) && ($data['custom1'] = 1)){
		return true;
	}
}

function saveSettings($status, $addons_access, $time){
	global $mysqli;
	$mysqli->query("UPDATE boom_addons SET custom1 = '$status', addons_access = '$addons_access', custom2 = '$time' WHERE addons = 'sound_effects'");
	echo 5;
	return true;
}

function sendSound($select){
	global $data, $lang, $mysqli;
	if (strtotime('+' . $data['custom2'] . ' second', $data['sound_action']) > time()) {
		echo 3;
		die();
	}
	
	if (!file_exists('sounds/' . $select . '.mp3') || !canSendSound()) {
		echo 2;
		die();
	}
	$myfile = "\'" . $data['domain'] . "/addons/sound_effects/system/sounds/" .$select. ".mp3\'";
	$sound = '
	<div class="se_chat_box" onclick="new Audio('.$myfile . ').play();">
		<i class="fa fa-play-circle"></i>
		<div class="se_chat_box_main">
			<div class="se_text">
				' . $lang['se_text'] . '
				<img src="addons/sound_effects/files/icon.png" onload="if(soundEffectsEnabled()){new Audio(' . $myfile . ').play();}"/>
			</div>
			<div class="se_text2 text_xsmall">
				' . $select . '
			</div>
		</div>
	</div>
	';
	$myfile =  musicProcess($myfile, $select);
	userPostChatFile($sound, 'mp3', 'music');
	$mysqli->query("UPDATE boom_users SET sound_action = '" . time() . "' WHERE user_id = '{$data['user_id']}';");
	echo 1;
	die();
}


function getSoundList(){
	global $lang;
		$folder = __DIR__ . '/sounds';
		if ($dir = opendir($folder)){
			$sound = '<table>';
			$cols = 0;
			while (false !== ($file = readdir($dir))){
				if($cols == 0)
					$sound .= '<tr>';
				if ($file != "." && $file != ".."){
					$select = preg_replace('/\.[^.]*$/', '', $file);
					if(strpos($file, '.mp3')){
						$sound .= '
						<div class="se_box">
							<div class="se_box_actions">
								<div class="se_button_container" onclick="new Audio(\'addons/sound_effects/system/sounds/'.$select.'.mp3\').play();">
									<div class="se_button"><i class="fa fa-play"></i></div>
									<br>
									<div class="se_button_text">' . $lang['se_listen'] . '</div>	
								</div>
								<div class="se_button_container" onclick="sendSound(\''.$select.'\')">								
									<div class="se_button"><i class="fa fa-paper-plane"></i></div>
									<br>
									<div class="se_button_text">' . $lang['se_post'] . '</div>
								</div>
							</div>
							<div class="se_box_text">
							' . $select . '
							</div>
						</div>';
						
						$cols++;
					}
				}
				if($cols == 3){
					$sound .= '</tr>';
					$cols = 0;
				}
			}
			closedir($dir);
		}
		$sound .= '<table>';
		echo $sound;
}




?>