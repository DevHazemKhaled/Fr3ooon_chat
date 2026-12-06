<?php
require(__DIR__ . '/../config_session.php');
if(!boomAllow(70)){ die(); }
$target = escape($_POST['target'], true);
$user = userDetails($target);
start();
?>
<div class="modal_content">
	<div id="form_color">
	    <input type="hidden" id="target_id_color" value="<?php echo escape($_POST['target'], true); ?>">
		<div class="preview_zone"><p class="label">معاينة تلوين الاسم للإداري</p><p id="preview_color" style="font-weight:bold; font-size:18px; text-align:center; padding:10px;"><?php echo $user['user_name']; ?></p></div>
		<div class="user_edit_color tpad15">
			<div class="setting_element">
				<p class="label">اختر الشكل بالنقر عليه</p>
				<div style="max-height: 180px; overflow-y: auto; text-align: center; background: rgba(0,0,0,0.2); border-radius: 10px; padding: 10px;">
				    <div class="btn_select_color" data-url="" style="display:inline-block; width:50px; height:50px; line-height:50px; background:#333; color:#fff; border-radius:8px; cursor:pointer; margin:5px; border: 2px solid transparent;">إلغاء</div>
					<?php
					$dir = __DIR__ . '/../../vipaddons/name_color/';
					$url = 'vipaddons/name_color/';
					if(is_dir($dir)){ $files = array_diff(scandir($dir), array('.', '..')); foreach($files as $file){ $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); if(in_array($ext, ['jpg','jpeg','png','gif','webp','svg'])){ echo '<img src="'.$url.$file.'" class="btn_select_color" data-url="'.$url.$file.'" style="width:50px; height:50px; object-fit:contain; cursor:pointer; margin:5px; border-radius:8px; border: 2px solid transparent;">'; } } }
					?>
				</div>
				<input type="hidden" id="input_color" value="">
			</div>
		</div>
	</div>
</div>
<div class="modal_control">
	<button id="save_btn_color" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>
<script>
$('.btn_select_color').click(function(){ $('.btn_select_color').css('border', '2px solid transparent'); $(this).css('border', '2px solid #1da1f2'); var selected_url = $(this).attr('data-url'); $('#input_color').val(selected_url); if('color' === 'color') { if(selected_url === '') { $('#preview_color').attr('style', 'font-weight:bold; font-size:18px; text-align:center; padding:10px;'); } else { $('#preview_color').css({'background-image': 'url(' + selected_url + ')', 'background-size': 'cover', 'background-position': 'center center', '-webkit-background-clip': 'text', 'background-clip': 'text', 'color': 'transparent', '-webkit-text-fill-color': 'transparent'}); } } else { $('#preview_color').attr('src', selected_url).toggle(selected_url !== ''); } });
$('#save_btn_color').click(function(){ $(this).prop('disabled', true); var val = $('#input_color').val(); var target = $('#target_id_color').val(); var postData = { target: target, token: utk }; postData['user_name_gif'] = val; $.post('addons/name-color/system/action_user.php', postData, function(response) { if(response.trim() == '1') { if (typeof callSaved === 'function') { callSaved(system.saved, 1); } else { hideModal(); } } else { alert('خطأ في الحفظ!'); $('#save_btn_color').prop('disabled', false); } }); });
</script>
<?php echo boomOverModal(clean()); ?>