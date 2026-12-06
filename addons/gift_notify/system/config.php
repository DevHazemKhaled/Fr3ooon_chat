<?php
$load_addons = 'gift_notify';
require('../../../system/config_addons.php');
if (!boomAllow(10)) { die(); }

$get_set = $mysqli->query("SELECT * FROM boom_gift_notify WHERE id = 1");
$n_set = $get_set->fetch_assoc();
?>
<?php echo elementTitle('إعدادات إشعارات الهدايا', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    <div class="page_element">
        <div class="setting_element bborder pad10" style="background:var(--chat-bg); border-radius:8px;">
            <div class="setting_element">
                <p class="label">تفعيل إعلانات الهدايا في الشات العام</p>
                <select id="n_status" class="full_input">
                    <option value="1" <?php echo ($n_set['n_status'] == 1) ? 'selected' : ''; ?>>مفعل</option>
                    <option value="0" <?php echo ($n_set['n_status'] == 0) ? 'selected' : ''; ?>>معطل</option>
                </select>
            </div>
            <button type="button" onclick="saveGiftNotify();" class="reg_button theme_btn tmargin10"><i class="fa fa-save"></i> حفظ</button>
        </div>
    </div>
</div>
<script>
function saveGiftNotify() {
    $.post('addons/gift_notify/system/action.php', {
        save_settings: 1, 
        status: $('#n_status').val(), 
        token: utk
    }, function(res){
        if($.trim(res) === '1') { callSaved(system.saved, 1); } else { callSaved('خطأ', 3); }
    });
}
</script>
