<?php
$load_addons = 'statuses';

require_once('../../../../system/config_addons.php');
require_once('../../../../system/config_version.php');

if (!boomAllow(10) && (!isset($_POST['ordinal']))) {
    die();
}

$ordinal_array = json_decode('' . str_replace("'", '"', $_POST['ordinal']) . '', true);

foreach ($ordinal_array as $ordinal => $status) {

    $status_id = escape($status['id']);

    $sql = $mysqli->query("
        
                        UPDATE boom_status_list 
                        SET ordinal         = '$ordinal'
                        WHERE status_id     = $status_id
                      ");
}
