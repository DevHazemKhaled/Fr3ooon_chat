<?php
function statusCategories($rank = 0){
    global $lang;
    $status = '<option value="0" selected>' . $lang['status_cat_inline'] . '</option>';
    $status .= '<option value="1" >' . $lang['status_cat_by_avatar'] . '</option>';

    return $status;
}

function statusColors(){
    $listing = '';
    $list = array(
        '#b71c1c','#880e4f','#4a148c','#1a237e','#0d47a1','#1b5e20','#827717','#ff6f00','#3e2723','#000000',
        '#c62828','#ad1457','#6a1b9a','#283593','#1565c0','#2e7d32','#9e9d24','#ff8f00','#4e342e','#212121',
        '#d32f2f','#c2185b','#7b1fa2','#303f9f','#1976d2','#388e3c','#afb42b','#ffa000','#5d4037','#424242',
        '#e53935','#d81b60','#8e24aa','#3949ab','#1e88e5','#43a047','#c0ca33','#ffb300','#6d4c41','#616161',
        '#f44336','#e91e63','#9c27b0','#3f51b5','#2196f3','#4caf50','#cddc39','#ffc107','#795548','#757575',
        '#ef5350','#ec407a','#ab47bc','#5c6bc0','#42a5f5','#66bb6a','#d4e157','#ffca28','#8d6e63','#9e9e9e',
        '#e57373','#f06292','#ba68c8','#7986cb','#64b5f6','#81c784','#dce775','#ffd54f','#a1887f','#bdbdbd',
        '#ef9a9a','#f48fb1','#ce93d8','#9fa8da','#90caf9','#a5d6a7','#e6ee9c','#ffe082','#bcaaa4','#ffffff',
    );
    foreach($list as $li){
        $listing .= <<<TEMPLATE
                <div onclick="selectStatusColor(' $li ');" class="color_circle" style="background:$li;"></div>
TEMPLATE;
    }
    return $listing;
}
?>
