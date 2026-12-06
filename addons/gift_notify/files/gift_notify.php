<?php
if (!defined('BOOM')) { die(); }
?>
<script data-cfasync="false" type="text/javascript">
$(document).ready(function(){
    $(document).on('click', '.gift_send_btn', function() {
        var targetId = $(this).attr('data-target');
        var giftName = $('.gift_title:visible').first().text().trim(); 
        var giftImage = $('.gift_selected:visible').first().attr('src');
        
        if (targetId && giftName) {
            setTimeout(function() {
                $.post('addons/gift_notify/system/action.php', {
                    broadcast_gift: 1,
                    target_id: targetId,
                    gift_name: giftName,
                    gift_image: giftImage,
                    token: utk
                });
            }, 1000);
        }
    });
});
</script>
