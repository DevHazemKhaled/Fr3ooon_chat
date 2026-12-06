<?php
$load_addons = 'statuses';

require_once('../../../../system/config_addons.php');


$statuses      = array();
$find_statuses = $mysqli->query("
          SELECT boom_status_list.* 
          FROM boom_status_list
          ORDER BY ordinal ASC
          ");
if ($find_statuses->num_rows > 0) {
    while ($row = mysqli_fetch_object($find_statuses)) {
        array_push($statuses, $row);
    }
}
mysqli_free_result($find_statuses);

$status_user      = array();
$find_status_user = $mysqli->query("
          SELECT boom_status_user.* 
          FROM boom_status_user
          ");

if ($find_status_user->num_rows > 0) {
    while ($row = mysqli_fetch_object($find_status_user)) {
        array_push($status_user, $row);
    }
}
mysqli_free_result($find_status_user);

$merged = [
    'statusList' => $statuses,
    'statusUser' => $status_user
];
echo json_encode($merged, JSON_HEX_TAG);
