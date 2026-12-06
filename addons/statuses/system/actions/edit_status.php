<?php
$load_addons = 'statuses';
$sys_path = '../';
include ($sys_path . 'functions.php');
require_once('../../../../system/config_addons.php');
require_once('../../../../system/config_version.php');
require_once('../../classes/encoded/' . $boom_version . '/status_class.php');

$status = new Status($data, $lang);

if (!boomAllow(10) && (!isset($_POST['set_status_name'], $_POST['select_status_category'], $_POST['set_status_description']))) {
    die();
}

$status->modifyStatus($mysqli, $_POST);
