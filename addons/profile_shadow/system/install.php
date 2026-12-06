<?php
if(!defined('BOOM')){
	die();
}

$ad = array(
	'name' => basename(dirname(dirname(__FILE__))),
	'access'=> 1,
	'custom1'=> 5,
);

$mysqli->query("ALTER TABLE `boom_users` ADD profile_shadow varchar(200) NOT NULL DEFAULT ''");
?>