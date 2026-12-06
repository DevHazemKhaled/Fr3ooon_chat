<?php

$load_addons = 'statuses';
require_once($sys_path . '../../../system/config_addons.php');
require_once($sys_path . '../../../system/config_version.php');
require_once('addons_function.php');
if (!boomAllow(10)) {
    die();
}

function sync_js($is_status, $is_chat = 'true')
{
    global $data, $load_addons;

    if (is_string($is_status)) {

        return $is_status . '_' . $is_chat . '_' . $load_addons . $data['custom1'];

    } else if (boomAllow($data[$is_chat])) {
        return true;
    }

}
