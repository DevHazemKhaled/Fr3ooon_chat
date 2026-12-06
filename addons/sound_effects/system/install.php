<?php

// Sound Effects v.1.0
// Custom plugin by JOOJ
// for Cody chat 3+

if (!defined('BOOM')){
  die();
}

$ad = array(
	'name' => 'sound_effects',
	'addons_access' => 0,
	'custom1'=> 0,
	'custom2'=> 0
);

boomIndexing('boom_users', 'sound_action');
$mysqli->query("ALTER TABLE `boom_users` ADD sound_action int(11) NOT NULL DEFAULT '0'");

?>