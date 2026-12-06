<?php
if (!defined('BOOM')){
  die();
}
$mysqli->query("ALTER TABLE `boom_private` DROP `private_reply`;");
?>