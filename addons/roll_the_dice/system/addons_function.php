<?php
function addonTemplate($target,$boom = ''){
	global $mysqli,$data,$lang;
	return boomTemplate('../addons/'.$data['addons'].'/system/template/'.$target, $boom); 
}
function listDiceThemes($th){
	global $lang;
	$theme_list = '';
	$dir = glob(BOOM_PATH . '/addons/roll_the_dice/files/skin/*' , GLOB_ONLYDIR);
	foreach($dir as $dirnew){
		$theme = str_replace(BOOM_PATH . '/addons/roll_the_dice/files/skin/', '', $dirnew);
		$theme_list .= '<option ' . selCurrent($th, $theme) . ' value="' . $theme . '">' . $theme . '</option>';
	}
	return $theme_list;
}
?>