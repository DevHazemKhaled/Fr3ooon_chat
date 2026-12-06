<?php
function welcomebotData(){
	global $mysqli;
	$list = '';
	$get_data = $mysqli->query("SELECT * FROM boom_welcomebot WHERE welcomebot_id > 0 LIMIT 500");
	if($get_data->num_rows > 0){
		while($welcomebot = $get_data->fetch_assoc()){
			$list .= boomTemplate('../addons/welcomebot/system/template/welcomebot_data', $welcomebot);
		}
	}
	return $list;
}
function welcomebotEscape($t){
	global $mysqli;
	$t = addslashes($t);
	return $mysqli->real_escape_string(trim($t));
}
?>
