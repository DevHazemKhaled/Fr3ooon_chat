<?php
if (!defined('BOOM')){
  die();
}
$ad = array(
  'name' => 'room_post_reply',
  'access' => 1,
);


$mysqli->query("ALTER TABLE `boom_chat` ADD post_reply varchar(2000) NOT NULL DEFAULT ''");
?>