<?php
function botWelcomeData(){
	global $mysqli;
	$list = '';
	$get_data = $mysqli->query("SELECT * FROM boom_welcomebot WHERE welcomebot_id > 0 LIMIT 500");
	if($get_data->num_rows > 0){
		while($welcomebot = $get_data->fetch_assoc()){
			$list .= boomTemplate('../addons/bot_welcome/system/template/welcomebot_data', $welcomebot);
		}
	}
	return $list;
}
function botWelcomeEscape($t){
	global $mysqli;
	$t = addslashes($t);
	return $mysqli->real_escape_string(trim($t));
}
?>