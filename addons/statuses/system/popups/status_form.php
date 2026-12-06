<?php
$load_addons = 'statuses';
$sys_path = '../';
include ($sys_path . 'functions.php');
require_once('../../../../system/config_addons.php');
require_once('../../../../system/config_version.php');
if (!boomAllow(9)) {
    die();
}
require_once ('../../classes/encoded/' . $boom_version . '/status_class.php');

$status = new Status($data, $lang);

$status->statusFormTemplate($mysqli, $_POST);
?>
