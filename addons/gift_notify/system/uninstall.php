<?php
if(!defined('BOOM')){ die(); }
if(boomAllow(10)){
    $mysqli->query("DROP TABLE IF EXISTS `boom_gift_notify`");
}
?>
