<?php 
if (boomAllow($addons['addons_access'])) { 
    $btns = array();
    $q = $mysqli->query("SELECT * FROM boom_chat_buttons WHERE b_status = 1");
    if($q){ while($b = $q->fetch_assoc()){ $btns[] = $b; } }
?>
<script data-cfasync="false" type="text/javascript">
$(document).ready(function(){
    var chatBtns = <?php echo json_encode($btns); ?>;
    
    function injectChatButtons() {
        chatBtns.forEach(function(btn) {
            if($('.cbtn_custom_' + btn.id).length > 0) return;
            
            var actionStr = "$.post('" + btn.b_action + "', {token: utk}, function(r){ $('body').append(r); });";
            var title = btn.b_title;
            var icon = btn.b_icon;
            var id = btn.id;
            var pos = btn.b_position;
            var html = '';

            // 1: الهيدر يمين
            if (pos == "1") {
                html = '<div title="'+title+'" class="head_option cbtn_custom_'+id+'" onclick="'+actionStr+'"><div class="btable notif_zone"><div class="bcell_mid"><i class="fa '+icon+' i_btm"></i></div></div></div>';
                $('#empty_top_mob').after(html);
            } 
            // 2: الهيدر يسار
            else if (pos == "2") {
                html = '<div title="'+title+'" class="head_option cbtn_custom_'+id+'" onclick="'+actionStr+'"><div class="btable notif_zone"><div class="bcell_mid"><i class="fa '+icon+' i_btm"></i></div></div></div>';
                if($('#head_burger').length) { $('#head_burger').after(html); } else { $('#chat_head').prepend(html); }
            } 
            // 3: الفوتر يمين
            else if (pos == "3") {
                html = '<div title="'+title+'" class="footer_item cbtn_custom_'+id+'" onclick="'+actionStr+'"><i class="fa '+icon+' i_btm"></i></div>';
                $('#rlist_open').before(html);
            } 
            // 4: الفوتر يسار
            else if (pos == "4") {
                html = '<div title="'+title+'" class="footer_item cbtn_custom_'+id+'" onclick="'+actionStr+'"><i class="fa '+icon+' i_btm"></i></div>';
                $('#my_menu').prepend(html);
            } 
            // 5: الفوتر وسط
            else if (pos == "5") {
                html = '<div title="'+title+'" class="footer_item cbtn_custom_'+id+'" onclick="'+actionStr+'"><i class="fa '+icon+' i_btm"></i></div>';
                $('#my_menu .bcell_mid').after(html);
            } 
            // 6: حقل الكتابة يمين
            else if (pos == "6") {
                html = '<div title="'+title+'" class="input_item main_item keep_main cbtn_custom_'+id+'" onclick="'+actionStr+'"><i class="fa '+icon+' bblock"></i></div>';
                $('#emo_item').after(html);
            } 
            // 7: حقل الكتابة يسار
            else if (pos == "7") {
                html = '<div title="'+title+'" class="input_item main_item keep_main cbtn_custom_'+id+'" onclick="'+actionStr+'"><i class="fa '+icon+' bblock"></i></div>';
                $('#ok_sub_item').after(html);
            } 
            // 8: القائمة اليسرى (كمبيوتر)
            else if (pos == "8") {
                html = '<div title="'+title+'" class="bhover left_menu_item cbtn_custom_'+id+'" onclick="'+actionStr+'"><div class="left_menu_icon"><i class="fa '+icon+' leftmenui"></i></div></div>';
                $('#left_menu_content').append(html);
            } 
            // 9: القائمة اليسرى (موبايل)
            else if (pos == "9") {
                html = '<div class="fmenu_item bhover lmenu_item cbtn_custom_'+id+'" onclick="'+actionStr+'"><div class="fmenu_icon"><i class="fa '+icon+' menui"></i></div><div class="fmenu_text left_text">'+title+'</div></div>';
                $('#left_main_content').append(html);
            } 
            // 10: القائمة اليمنى
            else if (pos == "10") {
                html = '<div title="'+title+'" class="panel_option cbtn_custom_'+id+'" onclick="'+actionStr+'"><i class="fa '+icon+'"></i></div>';
                $('#right_panel_bar').append(html);
            } 
            // 11: قائمة البروفايل
            else if (pos == "11") {
                html = '<div class="fmenu_item bhover mmenu_item cbtn_custom_'+id+'" onclick="'+actionStr+'"><div class="fmenu_icon"><i class="fa '+icon+' menui"></i></div><div class="fmenu_text">'+title+'</div></div>';
                $('#section_tmmenu').append(html);
            } 
            // 12: قائمة الغرفة
            else if (pos == "12") {
                html = '<div class="fmenu_item bhover mmenu_item cbtn_custom_'+id+'" onclick="'+actionStr+'"><div class="fmenu_icon"><i class="fa '+icon+' menui"></i></div><div class="fmenu_text">'+title+'</div></div>';
                $('#room_options_menu_content .float_section').first().append(html);
            }
        });
    }
    
    setTimeout(injectChatButtons, 500);
    $(document).ajaxComplete(function(event, xhr, settings) {
        if(settings.url.indexOf('system/action_room.php') !== -1) {
            setTimeout(injectChatButtons, 300);
        }
    });
});
</script>
<?php } ?>
