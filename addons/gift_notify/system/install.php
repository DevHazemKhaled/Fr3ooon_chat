<?php
if(!defined('BOOM')){ die(); }
if(boomAllow(10)){
    $ad = array(
        'name' => 'gift_notify',
        'access'=> 0
    );
    $mysqli->query("CREATE TABLE IF NOT EXISTS `boom_gift_notify` (
        `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
        `n_status` int(1) NOT NULL DEFAULT '1'
    )");
    $check = $mysqli->query("SELECT * FROM boom_gift_notify WHERE id = 1");
    if($check->num_rows == 0){
        $mysqli->query("INSERT INTO boom_gift_notify (id, n_status) VALUES (1, 1)");
    }
}
?>
