<?php
if (!defined('BOOM')){
  die();
}

function installation(){
	global $mysqli, $data;
	$mysqli->query("ALTER TABLE `boom_private` ADD `private_reply` TEXT NULL; ");
}

$ad = array(
  'name' => basename(dirname(dirname(__FILE__))),
  'access' => 1,
);

installation();

?>