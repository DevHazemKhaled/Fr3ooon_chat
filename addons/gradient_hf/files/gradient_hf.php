<?php
$grad_set = addonsDetails('gradient_hf');
if(!empty($grad_set) && $grad_set['custom1'] == '1'){
    
    $target_theme = !empty($grad_set['custom3']) ? $grad_set['custom3'] : 'all';

    $def = [
        'hc1'=>'#1e5799','hc2'=>'#2989d8','hc3'=>'#207cca','hp1'=>0,'hp2'=>50,'hp3'=>100,
        'fc1'=>'#1e5799','fc2'=>'#2989d8','fc3'=>'#207cca','fp1'=>0,'fp2'=>50,'fp3'=>100,
        'pc1'=>'#1e5799','pc2'=>'#2989d8','pc3'=>'#207cca','pp1'=>0,'pp2'=>50,'pp3'=>100,
        'lc1'=>'#1e5799','lc2'=>'#2989d8','lc3'=>'#207cca','lp1'=>0,'lp2'=>50,'lp3'=>100
    ];
    $d = $def;
    if(!empty($grad_set['custom2'])){
        $parsed = json_decode($grad_set['custom2'], true);
        if(is_array($parsed)) { $d = array_merge($def, $parsed); }
    }
?>
<style>
/* تم تقييد كافة الأكواد لتعمل فقط إذا احتوى الـ body على كلاس "ghf-active" */

/* 1. تطبيق تدرج الهيدر */
body.ghf-active #chat_head, body.ghf-active .bhead, body.ghf-active .chat_head {
    background: linear-gradient(to bottom, 
        <?php echo $d['hc1']; ?> <?php echo $d['hp1']; ?>%, 
        <?php echo $d['hc2']; ?> <?php echo $d['hp2']; ?>%, 
        <?php echo $d['hc3']; ?> <?php echo $d['hp3']; ?>%
    ) !important;
    border-bottom: none !important;
}

/* 2. تطبيق تدرج الفوتر */
body.ghf-active #wrap_footer, body.ghf-active .bfoot {
    background: linear-gradient(to bottom, 
        <?php echo $d['fc1']; ?> <?php echo $d['fp1']; ?>%, 
        <?php echo $d['fc2']; ?> <?php echo $d['fp2']; ?>%, 
        <?php echo $d['fc3']; ?> <?php echo $d['fp3']; ?>%
    ) !important;
    border-top: none !important;
}

/* 3. تطبيق تدرج شريط الأزرار الجانبية (اليمنى) */
body.ghf-active .panel_bar, body.ghf-active #right_panel_bar, body.ghf-active #left_panel_bar {
    background: linear-gradient(to bottom, 
        <?php echo $d['pc1']; ?> <?php echo $d['pp1']; ?>%, 
        <?php echo $d['pc2']; ?> <?php echo $d['pp2']; ?>%, 
        <?php echo $d['pc3']; ?> <?php echo $d['pp3']; ?>%
    ) !important;
    border-bottom: none !important;
}

/* 4. تطبيق تدرج القائمة اليسرى (يفرق بين الشريط الجانبي والقائمة العائمة) */
body.ghf-active #left_menu.bleftpan, 
body.ghf-active #left_menu .bsidebar, 
body.ghf-active #chat_left_menu #mmenul_top {
    background: linear-gradient(to bottom, 
        <?php echo $d['lc1']; ?> <?php echo $d['lp1']; ?>%, 
        <?php echo $d['lc2']; ?> <?php echo $d['lp2']; ?>%, 
        <?php echo $d['lc3']; ?> <?php echo $d['lp3']; ?>%
    ) !important;
    border: none !important;
}

/* 🛡️ حماية صندوق الكتابة بدون التدخل في أبعاده 🛡️ */
body.ghf-active #top_chat_container, body.ghf-active .back_input, body.ghf-active #priv_input {
    z-index: 10 !important;
}

/* توضيح الأيقونات والنصوص في جميع الأشرطة وجعلها بيضاء وواضحة */
body.ghf-active #chat_head .fa, body.ghf-active #chat_head .i_btm, body.ghf-active #chat_head .head_option,
body.ghf-active #wrap_footer .fa, body.ghf-active #wrap_footer .i_btm, body.ghf-active #wrap_footer .footer_item, body.ghf-active #wrap_footer .m_txt,
body.ghf-active .panel_bar .fa, body.ghf-active .panel_bar .panel_option, body.ghf-active .panel_bar .panel_bar_item, body.ghf-active .panel_bar .left_bar_item,
body.ghf-active #left_menu.bleftpan .fa, body.ghf-active #left_menu.bleftpan .left_menu_icon, body.ghf-active #left_menu.bleftpan .leftmenui,
body.ghf-active #chat_left_menu #mmenul_top .mroom_text, body.ghf-active #chat_left_menu #mmenul_top .mroom_name {
    color: #ffffff !important;
    text-shadow: 0px 1px 3px rgba(0,0,0,0.4) !important;
}

/* تأثير التحديد والتحويم للأزرار لتوضيح النشاط */
body.ghf-active .panel_bar .bselected {
    border-bottom: 2px solid #ffffff !important;
    background: rgba(0,0,0,0.1) !important;
}

body.ghf-active #left_menu.bleftpan .left_menu_item:hover {
    background: rgba(255,255,255,0.15) !important;
    border-radius: 8px;
}
</style>

<script data-cfasync="false">
(function() {
    var targetTheme = "<?php echo $target_theme; ?>";
    
    function updateGhfStatus() {
        var themeLink = document.getElementById('actual_theme');
        if (!themeLink) return;
        
        var currentHref = themeLink.getAttribute('href') || '';
        
        if (targetTheme === 'all') {
            document.body.classList.add('ghf-active');
        } else {
            // فحص هل رابط الثيم الحالي يحتوي على اسم الثيم المستهدف؟
            if (currentHref.includes('/' + targetTheme + '/')) {
                document.body.classList.add('ghf-active');
            } else {
                document.body.classList.remove('ghf-active');
            }
        }
    }
    
    // الفحص عند تحميل الصفحة
    updateGhfStatus();
    
    // مراقبة الثيم في الوقت الفعلي في حال تغييره
    var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === "href") {
                updateGhfStatus();
            }
        });
    });
    
    var themeEl = document.getElementById('actual_theme');
    if (themeEl) {
        observer.observe(themeEl, { attributes: true });
    }
})();
</script>
<?php } ?>
