<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;
$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : 0;
if($target_id == 0) { $target_id = $data['user_id']; }

$badge_dir = __DIR__ . '/../../vipaddons/admin_badge/';
if(!is_dir($badge_dir)){ @mkdir($badge_dir, 0777, true); }
?>
<div class="modal_content">
	<div id="form_admin_badge_v2">
	    <input type="hidden" id="target_id_admin_badge" value="<?php echo $target_id; ?>">
		<div class="preview_zone text_center">
            <p class="label" style="font-weight:bold;">معاينة الأوسمة</p>
            <p style="font-weight:bold; font-size:18px; text-align:center;">
                <?php echo $data['user_name']; ?> 
            </p>
            <div id="preview_badges_container" style="margin-top: 10px; min-height: 40px; display: flex; justify-content: center; align-items: center; gap: 5px; flex-wrap: wrap;">
            </div>
        </div>
		<div class="user_edit_color tpad15">
			<div class="setting_element">
				<p class="label">الأشكال</p>
				<div style="max-height: 180px; overflow-y: auto; text-align: center; background: rgba(0,0,0,0.1); border-radius: 10px; padding: 10px;">
				    <div class="btn_select_admin_badge" data-url="" style="display:inline-block; width:50px; height:50px; line-height:50px; background:#f14645; color:#fff; border-radius:8px; cursor:pointer; margin:5px; border: 2px solid transparent; font-size:12px; font-weight:bold;">إلغاء الكل</div>
					<?php
					$url = 'vipaddons/admin_badge/';
					if(is_dir($badge_dir)){ 
                        $files = array_diff(scandir($badge_dir), array('.', '..')); 
                        foreach($files as $file){ 
                            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); 
                            if(in_array($ext, ['jpg','jpeg','png','gif','webp','svg'])){ 
                                echo '<img src="'.$url.$file.'" class="btn_select_admin_badge" data-url="'.$url.$file.'" style="width:50px; height:50px; object-fit:contain; cursor:pointer; margin:5px; border-radius:8px; border: 2px solid transparent; transition: transform 0.1s;" onmousedown="this.style.transform=\'scale(0.9)\'" onmouseup="this.style.transform=\'scale(1)\'">'; 
                            } 
                        } 
                    }
					?>
				</div>
				<input type="hidden" id="input_admin_badge_url" value="">
			</div>
		</div>
	</div>
</div>
<div class="modal_control">
	<button id="save_btn_admin_badge_action" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
var selected_badges_array = [];

function updateBadgesPreview() {
    $('#preview_badges_container').empty();
    for(var i = 0; i < selected_badges_array.length; i++) {
        $('#preview_badges_container').append('<img src="' + selected_badges_array[i] + '" class="remove_badge_item" data-index="' + i + '" style="width:30px; height:30px; object-fit:contain; cursor:pointer; filter: drop-shadow(0 2px 3px rgba(0,0,0,0.2));" title="انقر للحذف">');
    }
    $('#input_admin_badge_url').val(selected_badges_array.join(','));
}

$('.btn_select_admin_badge').click(function(){ 
    var selected_url = $(this).attr('data-url'); 
    
    if(selected_url === '') {
        selected_badges_array = [];
    } else {
        if(selected_badges_array.length >= 5) {
            alert('الحد الأقصى هو 5 أوسمة فقط!');
            return;
        }
        selected_badges_array.push(selected_url);
    }
    updateBadgesPreview();
});

$('#preview_badges_container').on('click', '.remove_badge_item', function(){
    var indexToRemove = $(this).attr('data-index');
    selected_badges_array.splice(indexToRemove, 1);
    updateBadgesPreview();
});

$('#save_btn_admin_badge_action').click(function(){ 
    $(this).prop('disabled', true); 
    var val = $('#input_admin_badge_url').val(); 
    var target = $('#target_id_admin_badge').val(); 
    var postData = { target: target, token: utk }; 
    postData['user_admin_badge'] = val; 
    
    $.post('addons/name-color/system/action_user.php', postData, function(response) { 
        if(response.trim() == '1') { 
            if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } 
            
        } else { 
            alert('خطأ في الحفظ!'); 
            $('#save_btn_admin_badge_action').prop('disabled', false); 
        } 
    }); 
});
</script>
<?php echo boomOverModal(clean()); ?>