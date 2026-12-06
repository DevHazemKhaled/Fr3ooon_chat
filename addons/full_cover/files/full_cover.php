<?php
if(isset($_POST['fc_check_user'])){
    require_once('../../../system/config_session.php');
    global $mysqli;
    $username = escape($_POST['fc_check_user']);
    
    $get_u = $mysqli->query("SELECT user_rank FROM boom_users WHERE user_name = '$username' LIMIT 1");
    if($get_u->num_rows > 0){
        $u = $get_u->fetch_assoc();
        echo $u['user_rank'];
    } else {
        echo 1;
    }
    die();
}

$fc_set = addonsDetails('full_cover');

if(!empty($fc_set) && $fc_set['custom1'] == '1'){
    $radius_val = isset($fc_set['custom3']) ? $fc_set['custom3'] : '1';
    $cover_rank = isset($fc_set['custom4']) ? (int)$fc_set['custom4'] : 1;
    
    $c5_data = isset($fc_set['custom5']) ? explode(',', $fc_set['custom5']) : [];
    $avatar_pos = isset($c5_data[0]) && !empty($c5_data[0]) ? $c5_data[0] : 'center'; 
    $avatar_shape = isset($c5_data[1]) && !empty($c5_data[1]) ? $c5_data[1] : 'circle';
    $avatar_rank = isset($c5_data[2]) && !empty($c5_data[2]) ? (int)$c5_data[2] : 1;
    
    // استخراج الأحجام وطول البروفايل المرن
    $size_profile = isset($c5_data[3]) && !empty($c5_data[3]) ? (int)$c5_data[3] : 120;
    $size_chat = isset($c5_data[4]) && !empty($c5_data[4]) ? (int)$c5_data[4] : 25;
    $size_list = isset($c5_data[5]) && !empty($c5_data[5]) ? (int)$c5_data[5] : 40;
    $profile_height = isset($c5_data[6]) && !empty($c5_data[6]) ? (int)$c5_data[6] : 500; // الطول الذي أدخلته
    
    $main_radius = ($radius_val == '0') ? '0px' : '10px';
    $inner_radius = ($radius_val == '0') ? '0px' : '12px';
    
    if ($avatar_shape == 'rounded') { $shape_css = '15%'; } 
    elseif ($avatar_shape == 'square') { $shape_css = '0%'; } 
    else { $shape_css = '50%'; }
?>
<style>
/* 🌍 تعميم شكل الصورة الشامل */
.avav, .cavatar, .savatar, .avatar_profile, .glob_av, .avatar_menu, .avatar_private,
.chat_avatar, .sys_avatar, .logs_avatar, .bavatar, .c_av, .user_item_avatar, .private_avatar, .avatar_spin, #proav,
.cqav img, .qavatar {
    border-radius: <?php echo $shape_css; ?> !important;
}

/* 📏 أحجام الصور */
.avatar_active #proav, .avatar_active #proav .avatar_spin, .avatar_active #proav .avatar_profile { width: <?php echo $size_profile; ?>px !important; height: <?php echo $size_profile; ?>px !important; }
.chat_avatar, .chat_avatar .cavatar, .chat_avatar .avav, .private_avatar, .private_avatar .avatar_private { width: <?php echo $size_chat; ?>px !important; height: <?php echo $size_chat; ?>px !important; min-width: <?php echo $size_chat; ?>px !important; min-height: <?php echo $size_chat; ?>px !important; }
.user_item_avatar, .user_item_avatar .avav { width: <?php echo $size_list; ?>px !important; height: <?php echo $size_list; ?>px !important; min-width: <?php echo $size_list; ?>px !important; min-height: <?php echo $size_list; ?>px !important; line-height: <?php echo $size_list; ?>px !important; }

/* =========================================
   التحكم الذكي والكامل بالطول (Flexbox) 
   ========================================= */
.profile_wrap.cover_active {
    display: flex !important;
    flex-direction: column !important;
    position: relative; 
    background-size: cover !important; 
    background-position: center center !important; 
    background-repeat: no-repeat !important;
    border-radius: <?php echo $main_radius; ?> !important;
    overflow: hidden !important; 
    background-color: #1a1a1a; 
    
    /* فرض الطول بدقة تامة */
    height: <?php echo $profile_height; ?>px !important; 
    min-height: <?php echo $profile_height; ?>px !important; 
    max-height: <?php echo $profile_height; ?>px !important; 
    padding-bottom: 0px !important;
}

/* حماية الجزء العلوي (الاسم والصورة) ليأخذ مساحته الطبيعية فقط */
.cover_active .modal_wrap_top, 
.cover_active .pro_menu_wrap { 
    flex-shrink: 0 !important; 
    background: transparent !important; 
    border: none !important; 
    box-shadow: none !important;
    position: relative; 
    z-index: 2; 
}

/* إعطاء المساحة المتبقية بالكامل لمنطقة المحتوى (يشمل لوحة العرض ولوحة التحرير معاً) */
.cover_active .profile_content_wrap,
.cover_active .edit_profile_content_wrap { 
    flex-grow: 1 !important; 
    height: 10px !important; /* خدعة برمجية لضمان عمل flex-grow داخل المودال */
    width: 100% !important;
    background: transparent !important; 
    border: none !important; 
    box-shadow: none !important;
    position: relative; 
    z-index: 2; 
}

/* منطقة القوائم (النصوص والأزرار) - تأخذ 100% من المساحة المتبقية وتفعل السكرول */
.cover_active .modal_zone {
    background: rgba(100, 100, 100, 0.4) !important; 
    border: 1px solid rgba(255, 255, 255, 0.15) !important; 
    border-radius: <?php echo $inner_radius; ?> !important; 
    padding: 10px 15px !important; 
    margin: 10px 20px !important; 
    
    /* الارتفاع التلقائي المتبقي + تفعيل السكرول */
    height: calc(100% - 20px) !important; 
    box-sizing: border-box !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, 0.3) transparent;
}

/* تخصيص شكل السكرول ليكون زجاجياً وناعماً */
.cover_active .modal_zone::-webkit-scrollbar { width: 5px; }
.cover_active .modal_zone::-webkit-scrollbar-track { background: transparent; }
.cover_active .modal_zone::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.3); border-radius: 10px; }
.cover_active .modal_zone::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.5); }

/* القائمة العلوية المصغرة */
.cover_active .modal_menu {
    background: rgba(100, 100, 100, 0.4) !important; border: 1px solid rgba(255, 255, 255, 0.15) !important; 
    border-radius: <?php echo $inner_radius; ?> !important; padding: 2px 10px !important; 
    min-height: unset !important; width: fit-content !important; margin: 0 auto !important; 
}
.cover_active .modal_menu_item { padding: 5px 8px !important; margin: 2px !important; }
.cover_active .modal_selected { background: rgba(255, 255, 255, 0.2) !important; border-radius: <?php echo $main_radius; ?> !important; }

/* تصميم الأزرار الفرعية بدون تداخل */
.cover_active .blisting, .cover_active .proitem, .cover_active .profile_info_box, .cover_active .listing_element {
    background: transparent !important; border: none !important; border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important; 
    border-radius: 0 !important; margin: 0 !important; padding: 8px 5px !important;
}
.cover_active .blisting:last-child, .cover_active .proitem:last-child { border-bottom: none !important; }

.cover_active .pdetails_text, .cover_active .modal_menu_item, .cover_active .bcell_mid, .cover_active .proicon, .cover_active .prodata, .cover_active .sub_text {
    color: #ffffff !important; text-shadow: 1px 1px 4px rgba(0, 0, 0, 1) !important;
}

/* العزل والمحاذاة للصورة والنصوص */
.avatar_active .avatar_text_wrapper {
    display: flex !important; 
    align-items: center !important; 
    gap: 15px !important; 
    padding: 10px 20px !important;
    width: 100% !important; 
    box-sizing: border-box !important; 
    margin-top: 10px !important;
}

.avatar_active .avatar_text_wrapper.pos_center { flex-direction: column !important; justify-content: center !important; text-align: center !important; }
.avatar_active .avatar_text_wrapper.pos_right { direction: rtl !important; flex-direction: row !important; justify-content: flex-start !important; text-align: right !important; }
.avatar_active .avatar_text_wrapper.pos_left { direction: ltr !important; flex-direction: row !important; justify-content: flex-start !important; text-align: left !important; }

.avatar_active .user_details_box { padding: 0 !important; margin: 0 !important; width: auto !important; flex-grow: 0 !important; unicode-bidi: isolate !important; }
.avatar_active .avatar_text_wrapper .btable { display: block !important; width: auto !important; min-width: unset !important; margin: 0 !important; padding: 0 !important; flex-grow: 0 !important; }
</style>

<script>
$(document).ready(function(){
    var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.addedNodes) {
                $(mutation.addedNodes).each(function() {
                    var $node = $(this);
                    if ($node.hasClass('profile_wrap')) { verifyAndApply($node); } 
                    else if ($node.find('.profile_wrap').length > 0) { verifyAndApply($node.find('.profile_wrap')); }
                });
            }
        });
    });
    observer.observe(document.body, { childList: true, subtree: true });

    function verifyAndApply($profile) {
        var userName = $profile.find('.pro_name').text().trim();
        var reqCoverRank = <?php echo $cover_rank; ?>;
        var reqAvatarRank = <?php echo $avatar_rank; ?>;
        
        if(reqCoverRank <= 1 && reqAvatarRank <= 1) {
            applyEffects($profile, 1, reqCoverRank, reqAvatarRank);
            return;
        }

        $.post('addons/full_cover/files/full_cover.php', { 
            fc_check_user: userName,
            token: utk 
        }, function(response) {
            var userRank = parseInt(response.trim()) || 1;
            applyEffects($profile, userRank, reqCoverRank, reqAvatarRank);
        });
    }

    function applyEffects($profile, userRank, reqCoverRank, reqAvatarRank) {
        if(userRank >= reqAvatarRank) {
            $profile.addClass('avatar_active'); 
            if($profile.find('.avatar_text_wrapper').length === 0){
                var avatarTable = $profile.find('#proav').closest('.btable');
                var textBox = $profile.find('.pdetails').first().parent();
                textBox.removeClass('centered_element bpad15').addClass('user_details_box'); 
                
                var wrapper = $('<div class="avatar_text_wrapper pos_<?php echo $avatar_pos; ?>"></div>');
                avatarTable.before(wrapper);
                wrapper.append(avatarTable).append(textBox);
                avatarTable.find('.bcell').remove();
            }
        }

        if(userRank >= reqCoverRank) {
            var coverElement = $profile.find('.profile_background');
            var coverImage = coverElement.css('background-image');
            
            if(coverImage && coverImage !== 'none' && coverImage !== '') {
                $profile.addClass('cover_active'); 
                $profile.css('background-image', coverImage); 
                coverElement.css('background-image', 'none'); 
            }
        }
    }
});
</script>
<?php 
} 
?>
