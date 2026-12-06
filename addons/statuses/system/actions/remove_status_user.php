<?php
$load_addons = 'statuses';
$sys_path = '../';
include ($sys_path . 'functions.php');
require_once('../../../../system/config_addons.php');
require_once('../../../../system/config_version.php');
require_once('../../classes/encoded/' . $boom_version . '/status_class.php');

$status = new Status($data, $lang);
if (!boomAllow(10) && (!isset($_POST['status_id'], $_POST['user_id']))) {
    die();
}

$status->removeStatusUser($mysqli, $_POST);
