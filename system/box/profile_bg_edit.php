<?php
require(__DIR__ . '/../config_session.php');
start();
global $mysqli, $data;

$check_col = $mysqli->query("SHOW COLUMNS FROM boom_users LIKE 'user_cover_type'");
if ($check_col && $check_col->num_rows == 0) {
    $mysqli->query("ALTER TABLE boom_users ADD user_cover_type VARCHAR(10) DEFAULT 'image' AFTER user_cover");
}

function processCover(){
	global $mysqli, $data;
	if (!canCover()){ return boomError('error'); }
	if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0){ return; }
	session_write_close();
	ini_set('memory_limit', '128M');
	$info = pathinfo($_FILES['file']['name']);
	$extension = strtolower($info['extension']);
	
	if (fileError(3)){ return boomError('wrong_file'); }

    $is_video = in_array($extension, ['mp4', 'webm', 'ogg']);
    $is_image = isCoverImage($extension);

	if (!$is_image && !$is_video){ return boomError('wrong_file'); }

    $fname = encodeFileTumb($extension, $data);
	$file_name = $fname['full'];
	$file_tumb = $fname['tumb'];

    if ($is_video) {
        boomMoveFile('cover/' . $file_name);
        if (blockedImage('cover/' . $file_name)){ return boomError('file_blocked'); }
        
        unlinkCover($data['user_cover']);
        $mysqli->query("UPDATE boom_users SET user_cover = '$file_name', user_cover_type = 'video' WHERE user_id = '{$data['user_id']}'");
        redisUpdateUser($data['user_id']);
        return batch(batchSuccess('action_complete'));
    } 
    else {
        $imginfo = getimagesize($_FILES['file']['tmp_name']);
        if ($imginfo === false){ return boomError('wrong_file'); }
        $type = $imginfo['mime'];
        boomMoveFile('cover/' . $file_name);
        if (blockedImage('cover/' . $file_name)){ return boomError('file_blocked'); }
        $source = 'cover/' . $file_name;
        $tumb = 'cover/' . $file_tumb;
        if (!canGifCover()){ $create = imageTumb($source, $tumb, $type, 500); } else { $create = imageTumbGif($source, $tumb, $type, 500); }
        
        if (sourceExist($source) && sourceExist($tumb)){
            unlinkCover($file_name); unlinkCover($data['user_cover']);
            $mysqli->query("UPDATE boom_users SET user_cover = '$file_tumb', user_cover_type = 'image' WHERE user_id = '{$data['user_id']}'");
            redisUpdateUser($data['user_id']);
            return batch(batchSuccess('action_complete'));
        }
        else if (sourceExist($source)){
            if (!canGifCover()){ unlinkCover($file_name); return boomError('wrong_file'); }
            else {
                unlinkCover($data['user_cover']);
                $mysqli->query("UPDATE boom_users SET user_cover = '$file_name', user_cover_type = 'image' WHERE user_id = '{$data['user_id']}'");
                redisUpdateUser($data['user_id']);
                return batch(batchSuccess('action_complete'));
            }
        }
    }
	return boomError('error');
}

function staffAddCover(){
	global $mysqli, $data;
	if (!isset($_POST['target'])){ return; }
	$target = escape($_POST['target'], true);
	$user = userDetails($target);
	if (empty($user) || !canModifyCover($user)){ return boomError('error'); }
	if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0){ return; }
	ini_set('memory_limit', '128M');
	$info = pathinfo($_FILES['file']['name']);
	$extension = strtolower($info['extension']);
	
	if (fileError(3)){ return boomError('wrong_file'); }
	
    $is_video = in_array($extension, ['mp4', 'webm', 'ogg']);
    $is_image = isCoverImage($extension);

	if (!$is_image && !$is_video){ return boomError('wrong_file'); }
    
    $fname = encodeFileTumb($extension, $user);
	$file_name = $fname['full'];
	$file_tumb = $fname['tumb'];

    if ($is_video) {
        boomMoveFile('cover/' . $file_name);
        if (blockedImage('cover/' . $file_name)){ return boomError('file_blocked'); }
        unlinkCover($user['user_cover']);
        $mysqli->query("UPDATE boom_users SET user_cover = '$file_name', user_cover_type = 'video' WHERE user_id = '{$user['user_id']}'");
        redisUpdateUser($user['user_id']);
        return batch(batchSuccess('action_complete'));
    }
    else {
        $imginfo = getimagesize($_FILES['file']['tmp_name']);
        if ($imginfo === false){ return boomError('wrong_file'); }
        $type = $imginfo['mime'];
        boomMoveFile('cover/' . $file_name);
        if (blockedImage('cover/' . $file_name)){ return boomError('file_blocked'); }
        $source = 'cover/' . $file_name;
        $tumb = 'cover/' . $file_tumb;
        if (!canGifCover()){ $create = imageTumb($source, $tumb, $type, 500); } else { $create = imageTumbGif($source, $tumb, $type, 500); }
        
        if (sourceExist($source) && sourceExist($tumb)){
            unlinkCover($file_name); unlinkCover($user['user_cover']);
            $mysqli->query("UPDATE boom_users SET user_cover = '$file_tumb', user_cover_type = 'image' WHERE user_id = '{$user['user_id']}'");
            redisUpdateUser($user['user_id']);
            return batch(batchSuccess('action_complete'));
        }
        else if (sourceExist($source)){
            if (!canGifCover()){ unlinkCover($file_name); return boomError('wrong_file'); }
            else {
                unlinkCover($user['user_cover']);
                $mysqli->query("UPDATE boom_users SET user_cover = '$file_name', user_cover_type = 'image' WHERE user_id = '{$user['user_id']}'");
                redisUpdateUser($user['user_id']);
                return batch(batchSuccess('action_complete'));
            }
        }
    }
	return boomError('error');
}

function deleteCover(){
	global $mysqli, $data;
	if ($data['user_cover'] != ''){ unlinkCover($data['user_cover']); }
	$mysqli->query("UPDATE boom_users SET user_cover = '', user_cover_type = 'image' WHERE user_id = '{$data['user_id']}'");
	redisUpdateUser($data['user_id']);
	return batch(batchSuccess('action_complete'));
}

function staffRemoveCover(){
	global $mysqli, $data;
	if (!setPost('target')){ return; }
	$target = escape($_POST['target'], true);
	$user = userDetails($target);
	if (empty($user) || !canModifyCover($user)){ return boomError('error'); }
	resetCover($user);
    $mysqli->query("UPDATE boom_users SET user_cover = '', user_cover_type = 'image' WHERE user_id = '{$user['user_id']}'");
	redisUpdateUser($user['user_id']);
	return batch(batchSuccess('action_complete'));
}

if (isset($_FILES['file']) && isset($_POST['acu_cover'])){ echo processCover(); die(); }
else if (isset($_FILES['file']) && isset($_POST['acs_cover'])){ echo staffAddCover(); die(); }
else if (isset($_POST['acu_del_cover'])){ echo deleteCover(); die(); }
else if (isset($_POST['acs_del_cover'])){ echo staffRemoveCover(); die(); }

$target_id = isset($_POST['target']) ? escape($_POST['target'], true) : $data['user_id'];
$is_staff = ($target_id != $data['user_id']);
?>
<div class="modal_content">
    <div class="pad15">
        <h3 class="text_center" style="color: #9c27b0; margin-bottom: 15px;"><i class="fa fa-image"></i> خلفية البروفايل (صورة / فيديو)</h3>
        <div class="tpad15 text_center">
            <form id="profile_bg_form" enctype="multipart/form-data">
                <input type="hidden" name="target" value="<?php echo $target_id; ?>">
                <?php if($is_staff): ?>
                    <input type="hidden" name="acs_cover" value="1">
                <?php else: ?>
                    <input type="hidden" name="acu_cover" value="1">
                <?php endif; ?>
                
                <div class="setting_element">
                    <p class="label">اختيار ملف</p>
                    <input type="file" name="file" accept="image/*,video/mp4,video/webm,video/ogg" class="full_input" id="bg_file_input">
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal_control">
    <button id="save_bg_btn" class="reg_button theme_btn"><i class="fa fa-upload"></i> رفع وتعيين</button>
    <button id="del_bg_btn" class="reg_button delete_btn"><i class="fa fa-trash"></i> إزالة الخلفية</button>
</div>

<script>
$('#save_bg_btn').click(function(){
    if($('#bg_file_input').val() == '') {
        alert('يرجى اختيار ملف أولاً.');
        return;
    }
    
    var btn = $(this);
    var originalText = btn.html();
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الرفع...');
    
    var formData = new FormData($('#profile_bg_form')[0]);
    formData.append('token', utk);
    
    $.ajax({
        url: 'system/box/profile_bg_edit.php', 
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response){
            $('body').append(response);
            hideModal();
            
        },
        error: function(){ 
            btn.prop('disabled', false).html(originalText);
            alert('حدث خطأ أثناء الرفع، يرجى المحاولة لاحقاً.');
        }
    });
});

$('#del_bg_btn').click(function(){
    var btn = $(this);
    var originalText = btn.html();
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الإزالة...');
    
    var is_staff = <?php echo $is_staff ? 'true' : 'false'; ?>;
    var target = <?php echo $target_id; ?>;
    var postData = { token: utk, target: target };
    if(is_staff) { postData['acs_del_cover'] = 1; } else { postData['acu_del_cover'] = 1; }
    
    $.post('system/box/profile_bg_edit.php', postData, function(response){
        $('body').append(response);
        hideModal();
        
    }).fail(function() {
        btn.prop('disabled', false).html(originalText);
        alert('حدث خطأ أثناء الإزالة، يرجى المحاولة لاحقاً.');
    });
});
</script>
<?php echo boomOverModal(clean()); ?>