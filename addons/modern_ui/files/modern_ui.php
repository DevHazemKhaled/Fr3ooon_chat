<?php
$mui_set = addonsDetails('modern_ui');
if(!empty($mui_set) && $mui_set['custom1'] == '1'){$is_registered = boomAllow(1) ? true : false;
    $custom_font = !empty($mui_set['custom2']) ?$mui_set['custom2'] : '';

    $top_btns = [];$bot_btns = [];
    $q =$mysqli->query("SELECT * FROM boom_modern_ui_btns ORDER BY b_order ASC");
    if($q){ 
        while($r =$q->fetch_assoc()){ 
            if($is_registered && !empty($r['b_title_reg'])){
                $r['b_title'] =$r['b_title_reg']; $r['b_icon'] =$r['b_icon_reg']; $r['b_action'] =$r['b_action_reg'];
            }
            if($r['b_group'] == 'top') { $top_btns[] =$r; } else { $bot_btns[] =$r; }
        } 
    }
?>
<style>
<?php if($custom_font): ?>
@font-face { font-family: 'ModernCustomFont'; src: url('addons/modern_ui/fonts/<?php echo $custom_font; ?>'); }
.modern_item .m_txt { font-family: 'ModernCustomFont', Tahoma, sans-serif !important; }
<?php else: ?>
.modern_item .m_txt { font-family: Tahoma, sans-serif !important; }
<?php endif; ?>

/* التنسيق الأساسي والانتقال السلس للأزرار فقط */
.modern_item { 
    flex: 1 !important; 
    text-align: center !important; 
    cursor: pointer !important; 
    position: relative !important; 
    padding: 5px 0 !important; 
    border-radius: 8px !important; 
    transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1) !important; 
    -webkit-tap-highlight-color: transparent !important; 
    background: transparent !important; 
}

/* إبقاء الزر منكمشاً أثناء فتح اللوحة أو أثناء الضغط عليه */
.modern_item:active,
.modern_item.m_pressed,
.modern_item.active, 
.modern_item.menu_active, 
.modern_item.show_menu_active, 
.modern_item.selected {
    transform: scale(0.82) !important;
    background: transparent !important; 
}

.modern_item i { font-size: 19px !important; color: var(--theme) !important; }
.modern_item .m_txt { display: block !important; font-size: 11px !important; font-weight: bold !important; color: var(--text-main) !important; margin-top: 4px !important; white-space: nowrap !important; }
</style>

<script data-cfasync="false">
$(document).ready(function(){
    var avSrc = $('#main_mob_menu .glob_av').attr('src') || 'default_images/avatar/default_guest_m02.png';
    var statusIcon = $('#main_mob_menu .status_icon').attr('src') || 'default_images/status/online.svg';

    var topBtns = <?php echo json_encode($top_btns); ?>;
    var botBtns = <?php echo json_encode($bot_btns); ?>;

    $('#chat_head').empty().css({'display':'flex','flex-direction':'row','justify-content':'space-between','align-items':'center','padding':'0 5px','direction':'rtl'});
    $('#my_menu').empty().css({'display':'flex','flex-direction':'row','justify-content':'space-between','align-items':'center','width':'100%','padding':'0 5px','direction':'rtl'});

    var topContent = `
        <div data-menu="chat_main_menu" class="modern_item show_menu menutrig">
            <div style="position:relative; display:inline-block;">
                <img class="glob_av" src="${avSrc}" style="width:34px;height:34px;border-radius:50%;border:2px solid var(--theme); object-fit:cover;">
                <img class="status_icon" src="${statusIcon}" style="position:absolute; bottom:0; right:0; width:12px;height:12px;border-radius:50%; border:1px solid var(--button);">
            </div>
        </div>`;
        
    topBtns.forEach(function(btn) {
        if(btn.b_status == '0') return;
        var exClass = ''; var exHTML = ''; var exAttr = ''; var action = btn.b_action;
        
        if(btn.b_key == 'top_8') { exHTML = '<div id="modern_notif" class="head_notify bnotify" style="display:none; position:absolute; top:-6px; right:-8px;"></div>'; exClass = 'menutrig'; }
        else if(btn.b_key == 'top_7') { exHTML = '<div id="modern_priv" class="head_notify bnotify" style="display:none; position:absolute; top:-6px; right:-8px;"></div>'; exClass = 'privelem menutrig'; }
        else if(btn.b_key == 'top_1') { exHTML = '<div id="left_notify" class="head_notify bnotify" style="display:none; position:absolute; top:-6px; right:-8px;"></div>'; exClass = 'head_burger'; }
        
        topContent += `<div onclick="${action}" data-key="${btn.b_key}" class="modern_item ${exClass}" ${exAttr}>
            <div style="position:relative; display:inline-block;"><i class="fa ${btn.b_icon}"></i>${exHTML}</div>
            <span class="m_txt">${btn.b_title}</span>
        </div>`;
    });
    $('#chat_head').html(topContent);

    var botContent = '';
    botBtns.forEach(function(btn) {
        if(btn.b_status == '0') return;
        var exClass = ''; var exAttr = ''; var action = btn.b_action;
        if(btn.b_key == 'bot_1') { exClass = 'show_menu menutrig'; exAttr = 'data-menu="player_menu"'; action = ''; }
        
        botContent += `<div onclick="${action}" data-key="${btn.b_key}" class="modern_item ${exClass}" ${exAttr}>
            <i class="fa ${btn.b_icon}"></i><span class="m_txt">${btn.b_title}</span>
        </div>`;
    });
    $('#my_menu').html(botContent);

    // ==========================================
    // 💡 الذكاء الاصطناعي: ضبط زر القائمة تلقائياً 
    // ==========================================
    setTimeout(function() {
        if ($('#chat_left_menu').length > 0) {
            // إذا كان الثيم يستخدم قائمة عائمة
            var $menuBtn =$('.modern_item[data-key="top_1"]');
            if ($menuBtn.length > 0) {$menuBtn.removeAttr('onclick'); // إزالة دالة الشريط الجانبي
                $menuBtn.addClass('show_menu menutrig'); // إضافة كلاسات العائم
                $menuBtn.attr('data-menu', 'chat_left_menu'); // توجيه الزر للقائمة العائمة
            }
        }
    }, 100);

    // ==========================================
    // كود الجافاسكربت لإبقاء الزر منكمشاً
    // ==========================================
    $(document).on('click', '.modern_item', function(){
        $('.modern_item').removeClass('m_pressed');$(this).addClass('m_pressed'); 
    });

    $(document).on('click', '.close_modal, .modal_close, .cancel_over, .close_over, #chat_center, #main_overlay, #left_panel, #right_panel', function(){
        $('.modern_item').removeClass('m_pressed');
    });

    if ($('#notify_notify').length === 0) { $('body').append('<div id="notify_notify" style="display:none;">0</div>'); }
    if ($('#notify_private').length === 0) { $('body').append('<div id="notify_private" style="display:none;">0</div>'); }

    setInterval(function(){
        var nn = $('#notify_notify').text();
        if(nn && parseInt(nn) > 0) { $('#modern_notif').text(nn).show(); } else { $('#modern_notif').hide(); }
        var np = $('#notify_private').text();
        if(np && parseInt(np) > 0) { $('#modern_priv').text(np).show(); } else { $('#modern_priv').hide(); }
    }, 1000);
});
</script>
<?php } ?>
