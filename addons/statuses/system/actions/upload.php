<?php
$load_addons = 'statuses';

require_once('../../../../system/config_addons.php');

if (!boomAllow(10) && (!isset($_POST['token']))) {
    die();
}

if ($_FILES['file']['size'] > 200000) {
    echo 3;
    die();
}

$filename         = $_FILES['file']['name'];
$filename         = 'ico_' . time() . $filename;//filename renamed
$location         = "../../uploads/" . $filename;
$relative         = 'addons/statuses/uploads/' . $filename;
$imageFileType    = pathinfo($location, PATHINFO_EXTENSION);
$valid_extensions = array("jpg", "jpeg", "png", "svg", "gif");
$status_id = escape($_POST['status_id']);

/* Check file extension */
if (!in_array(strtolower($imageFileType), $valid_extensions)) {
    echo 0;
    die();
}

/* Check old file */

$find_status = $mysqli->query("
          SELECT boom_status_list.* 
          FROM boom_status_list
          WHERE status_id = '$status_id'
          ");
if ($find_status->num_rows > 0) {
    $status            = mysqli_fetch_object($find_status);
    $old_icon          = $status->icon;


/* Upload new file */
if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
    $sql       = $mysqli->query("
        
           UPDATE boom_status_list 
           SET icon              = '$relative'
           WHERE status_id   = $status_id
         ");

    /* Delete an old file */
    if ($sql) {
        $path_to_delete = str_replace("addons/statuses/","../../",$old_icon);
        if (file_exists($path_to_delete)) {
            unlink($path_to_delete);
        }
    }
}
    mysqli_free_result($find_status);


    echo $relative;
} else {
    echo 0;
}
