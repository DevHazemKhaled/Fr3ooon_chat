<?php
$load_addons = 'chat_buttons';
require('../../../system/config_addons.php');
if (!boomAllow(10)) { die(); }
?>
<?php echo elementTitle('إدارة أزرار الشات الداخلية', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
	<div class="page_element">
		<div class="admin_add_room">
			<button class="reg_button theme_btn" onclick="openChatBtnAdd();"><i class="fa fa-plus-circle"></i> زرع زر جديد</button>
		</div>
	</div>
	<div class="page_element">
		<div id="cbtn_listing">
            <?php
            $q = $mysqli->query("SELECT * FROM boom_chat_buttons ORDER BY id DESC");
            if($q->num_rows == 0) { echo '<div class="empty_zone text_center vpad15">لا توجد أزرار مزروعة حالياً</div>'; }
            while($m = $q->fetch_assoc()){
                $pos_text = ($m['b_position'] == 1) ? 'أعلى الشات' : 'أسفل الشات';
                echo '
                <div class="admin_room_item bmargin10 pad10 bshadow" style="background:var(--chat-bg); border-radius:8px;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span class="bold theme_co"><i class="fa '.$m['b_icon'].'"></i> '.htmlspecialchars($m['b_title']).' <span style="font-size:11px; opacity:0.7;">('.$pos_text.')</span></span>
                        <button type="button" onclick="delChatBtn('.$m['id'].');" class="button theme_btn" style="padding:4px 10px; border-radius:5px;"><i class="fa fa-trash"></i> حذف</button>
                    </div>
                </div>';
            }
            ?>
		</div>
	</div>
</div>
<script>
function openChatBtnAdd() { 
    $.post('addons/chat_buttons/system/box_create.php', { token: utk }, function(res) { $('body').append(res); }); 
}

function delChatBtn(id) {
    if(confirm('هل أنت متأكد من إزالة هذا الزر من الشات؟')) {
        $.post('addons/chat_buttons/system/action.php', { del_btn: id, token: utk }, function(res) {
            if($.trim(res) === '1') { 
                $.post('addons/chat_buttons/system/config.php', {token: utk}, function(data) {
                    $('#cbtn_listing').html($(data).find('#cbtn_listing').html());
                });
                callSaved('تم الحذف', 1); 
            }
        });
    }
}
</script>
