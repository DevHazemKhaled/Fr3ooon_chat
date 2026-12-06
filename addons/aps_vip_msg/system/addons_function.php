<?php
/*===============================================*
 |                                               |
 |   Developer        :  [AMEER_PS]              |
 |                                               |
 |   addon name       :  [Vip_Message]           |
 |                                               |
 |   Version          :  [2.0]                   |
 |                                               |
 |   Codychat version :  [CODYCHAT 3.6]          |
 |                                               |
 *===============================================*/
define('NAMEQUIZ','user_gold'); // Edit the name of the points column
function styleVip($style = 1){
	$list = '';
	$list .= '<option ' . selCurrent($style, 1) . ' value="1">Blue</option>';
	$list .= '<option ' . selCurrent($style, 2) . ' value="2">Green</option>';
	$list .= '<option ' . selCurrent($style, 3) . ' value="3">Red</option>';
	$list .= '<option ' . selCurrent($style, 4) . ' value="4">Black</option>';
	return $list;
}
?>