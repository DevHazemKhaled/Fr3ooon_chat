<?php
global $mysqli;

if(isset($mysqli)){
    $get_sw = $mysqli->query("SELECT custom1, custom2, custom3, custom4, custom5 FROM boom_addons WHERE addons = 'slide_welcome' LIMIT 1");
    
    if($get_sw && $get_sw->num_rows > 0){
        $sw_set = $get_sw->fetch_assoc();
        
        if($sw_set['custom1'] == '1'){ 
            $pos = $sw_set['custom2']; 
            $color = $sw_set['custom3']; 
            $time = $sw_set['custom4']; 
            
            // جلب النص من اللوحة، وإذا كان فارغاً نضع نصاً افتراضياً
            $msg_text = !empty($sw_set['custom5']) ? $sw_set['custom5'] : '🌹 انضم %user% إلى الغرفة';
            // حماية النص للطباعة داخل الجافاسكريبت
            $msg_text_js = htmlspecialchars($msg_text, ENT_QUOTES, 'UTF-8');
?>
<style>
#rose_welcome_zone {
    position: fixed; top: 80px; z-index: 999999;
    display: flex; flex-direction: column; gap: 8px; pointer-events: none; 
}
#rose_welcome_zone.pos_right { right: 20px; align-items: flex-end; }
#rose_welcome_zone.pos_left { left: 20px; align-items: flex-start; }

.rose_toast {
    border-right: 4px solid <?php echo $color; ?>;
    border-left: 4px solid transparent; 
    padding: 8px 16px; font-size: 14px; border-radius: 8px;
    display: flex; align-items: center; 
    box-shadow: 0 4px 6px rgba(0,0,0,0.2); 
    font-weight: bold;
}

@keyframes slideInRoseRight { 0% { transform: translateX(120%); opacity: 0; } 100% { transform: translateX(0); opacity: 1; } }
@keyframes slideInRoseLeft { 0% { transform: translateX(-120%); opacity: 0; } 100% { transform: translateX(0); opacity: 1; } }
@keyframes slideOutRoseRight { 0% { transform: translateX(0); opacity: 1; } 100% { transform: translateX(120%); opacity: 0; } }
@keyframes slideOutRoseLeft { 0% { transform: translateX(0); opacity: 1; } 100% { transform: translateX(-120%); opacity: 0; } }

.rose_toast_in_right { animation: slideInRoseRight 0.4s cubic-bezier(0.25, 1, 0.5, 1) forwards; }
.rose_toast_out_right { animation: slideOutRoseRight 0.4s cubic-bezier(0.25, 1, 0.5, 1) forwards; }
.rose_toast_in_left { animation: slideInRoseLeft 0.4s cubic-bezier(0.25, 1, 0.5, 1) forwards; }
.rose_toast_out_left { animation: slideOutRoseLeft 0.4s cubic-bezier(0.25, 1, 0.5, 1) forwards; }

#rose_welcome_zone.pos_left .rose_toast {
    border-right: 4px solid transparent;
    border-left: 4px solid <?php echo $color; ?>;
}
</style>

<div id="rose_welcome_zone" class="pos_<?php echo $pos; ?>"></div>

<script>
$(document).ready(function(){
    var isHistoryLoad = true;
    setTimeout(function(){ isHistoryLoad = false; }, 1500);

    var joinQueue = [];
    var isProcessingQueue = false;

    function processQueue() {
        if(isProcessingQueue || joinQueue.length === 0) return;
        isProcessingQueue = true;
        var userName = joinQueue.shift(); 
        spawnRoseFeed(userName); 
        setTimeout(function(){
            isProcessingQueue = false;
            processQueue(); 
        }, 1000); 
    }

    function processJoinMessage($log) {
        var text = $log.text() || "";
        if(text.indexOf('انضم') !== -1 && text.indexOf('إلى الغرفة') !== -1){
            $log.hide().css({'opacity':'0', 'position':'absolute', 'z-index':'-1'});
            if(!isHistoryLoad){
                var userName = $log.find('.sysname').text() || 'عضو';
                joinQueue.push(userName);
                processQueue(); 
            }
        }
    }

    $('.sys_log').each(function(){ processJoinMessage($(this)); });

    var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.addedNodes) {
                $(mutation.addedNodes).each(function() {
                    if(this.nodeType === 1){
                        var $node = $(this);
                        if($node.hasClass('sys_log')) {
                            processJoinMessage($node);
                        } else {
                            $node.find('.sys_log').each(function(){ processJoinMessage($(this)); });
                        }
                    }
                });
            }
        });
    });
    observer.observe(document.body, { childList: true, subtree: true });

    function removeBanner(element, outClass) {
        if(element.hasClass('is_removing')) return;
        element.addClass('is_removing'); 
        element.removeClass('rose_toast_in_right rose_toast_in_left').addClass(outClass);
        setTimeout(function(){ element.remove(); }, 400); 
    }

    function spawnRoseFeed(name) {
        var isRight = '<?php echo $pos; ?>' === 'right';
        var inClass = isRight ? 'rose_toast_in_right' : 'rose_toast_in_left';
        var outClass = isRight ? 'rose_toast_out_right' : 'rose_toast_out_left';
        
        // تجهيز النص القادم من لوحة التحكم واستبدال %user% باسم العضو وتلوينه
        var rawTemplate = "<?php echo $msg_text_js; ?>";
        var styledUser = '<span class="sysname" style="margin: 0 5px;">' + name + '</span>';
        var finalMessage = rawTemplate.replace('%user%', styledUser);
        
        // بناء الرسالة النهائية ودمجها مع ألوان الشات bcell_mid و chat_system
        var banner = $('<div class="rose_toast ' + inClass + ' bcell_mid chat_system">' + finalMessage + '</div>');
        
        var zone = $('#rose_welcome_zone');
        zone.append(banner);
        
        if(zone.children().length > 3){
            var oldest = zone.children().first();
            removeBanner(oldest, outClass);
        }
        
        setTimeout(function(){
            removeBanner(banner, outClass);
        }, <?php echo $time; ?>);
    }
});
</script>
<?php 
        }
    }
}
?>
