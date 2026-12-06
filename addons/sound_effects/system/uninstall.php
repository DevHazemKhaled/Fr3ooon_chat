<?php

// Sound Effects v.1.0
// Custom plugin by JOOJ
// for Cody chat 3+

if (!defined('BOOM')){
  die();
}

$mysqli->query("ALTER TABLE `boom_users` DROP `sound_action`;");


?>
