<?php
$rbg_set = addonsDetails('room_bg');
if(!empty($rbg_set) && $rbg_set['custom1'] == '1'){
    
    // تحويل نسبة الشفافية (مثلاً 85) إلى قيمة CSS قابلة للقراءة (0.85)
    $opacity_pct = (isset($rbg_set['custom2']) && $rbg_set['custom2'] !== '') ? (int)$rbg_set['custom2'] : 85;
    $bg_opacity = $opacity_pct / 100;

    $bgs = array();
    $q_bgs = $mysqli->query("SELECT room_id, bg_url FROM boom_room_backgrounds");
    if($q_bgs){
        while($b = $q_bgs->fetch_assoc()){
            $bgs[$b['room_id']] = $b['bg_url'];
        }
    }
?>
<style>
/* 1. إجبار الطبقات السفلية على الشفافية لتمرير الصورة */
#global_chat, .backglob, #chat_center, #container_chat, 
#wrap_chat, #warp_show_chat, #container_show_chat, 
#inside_wrap_chat, #chat_logs_container {
    background-color: transparent !important;
    background: transparent !important;
}

/* 2. تطبيق قيمة الشفافية القادمة من لوحة التحكم ديناميكياً */
ul#show_chat.back_chat {
    background-color: rgba(255, 255, 255, <?php echo $bg_opacity; ?>) !important;
    background: rgba(255, 255, 255, <?php echo $bg_opacity; ?>) !important;
}
</style>

<script data-cfasync="false">
$(document).ready(function(){
    var roomBackgrounds = <?php echo json_encode($bgs); ?>;
    var currentTrackedRoom = null;
    
    $('body, #chat_background, .page_full').css('transition', 'background-image 0.4s ease-in-out');

    setInterval(function() {
        var activeRoom = typeof user_room !== 'undefined' ? parseInt(user_room) : 
                        (typeof system !== 'undefined' && system.room ? parseInt(system.room) : 
                        parseInt($('.room_active').attr('data-room')) || 0);

        if (activeRoom && activeRoom !== currentTrackedRoom) {
            currentTrackedRoom = activeRoom;
            var customBgFile = roomBackgrounds[activeRoom];

            if (customBgFile) {
                var fullImageUrl = 'addons/room_bg/pic/' + customBgFile;
                $('body, #chat_background').css({
                    'background-image': 'url(' + fullImageUrl + ')',
                    'background-size': 'cover',
                    'background-position': 'center',
                    'background-repeat': 'no-repeat',
                    'background-attachment': 'fixed'
                });
            } else {
                $('body, #chat_background').css({
                    'background-image': '',
                    'background-size': '',
                    'background-position': '',
                    'background-repeat': '',
                    'background-attachment': ''
                });
            }
        }
    }, 800); 
});
</script>
<?php } ?>
