<?php
/*
 * Addon: aps_vip_msg
 * Fixed & Arabic Translation - Pharaoh Edition
 */

$load_addons = "aps_vip_msg";
require_once "../../../system/config_addons.php";
if (!boomAllow($data["addons_access"])) {
    exit;
}

// تجهيز نصوص اللغة العربية إذا لم تكن معرفة
$txt_send_vip = isset($lang["SEND_VIP"]) ? $lang["SEND_VIP"] : "أرسل رسالة مميزة";
$txt_close    = isset($lang["close"]) ? $lang["close"] : "إغلاق";
$txt_info     = isset($lang["info_send"]) ? $lang["info_send"] : "اكتب رسالتك المميزة هنا...";
$txt_point    = isset($lang["point_send"]) ? $lang["point_send"] : "تكلفة الرسالة: ";
$txt_mypoint  = isset($lang["my_point"]) ? $lang["my_point"] : "نقاطك الحالية: ";

define("TRYMSG", "<li id=\"change_vip\" class=\"ch_logs vipMsg vip_msg_blue\"><div class=\"avtrig chat_avatar\"><img class=\"cavatar avav\" src=\"" . myAvatar($data["user_tumb"]) . "\"></div><div class=\"my_text\"><div class=\" btable\"><div class=\"cname\">" . chatRank($data) . "<span class=\"username\">" . $data["user_name"] . "</span> <div class=\"style_msg_blue stylePro chat_message\" id=\"change_style_vip\">معاينة شكل الرسالة هنا</div></div><div class=\"cdate\">" . chatDate(time()) . "</div></div></div></li>");

?>
<style>
/* ==============================================
   تصميم شات الفراعنة - أسود وذهبي
   (بدون لمس قسم المعاينة #change_vip)
   ============================================== */

/* الحاوية الخارجية */
.aps_vip_pharaoh {
    background: linear-gradient(135deg, #0d0d0d 0%, #1a1a1a 100%) !important;
    border: 2px solid rgba(255, 215, 0, 0.3) !important;
    border-radius: 16px !important;
    padding: 20px !important;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8) !important;
    position: relative !important;
}

/* الليبل */
.aps_vip_pharaoh .label {
    color: #ffd700 !important;
    font-weight: 600 !important;
    text-shadow: 0 0 8px rgba(255, 215, 0, 0.4) !important;
    margin-bottom: 8px !important;
    font-size: 14px !important;
}

/* القائمة المنسدلة */
.aps_vip_pharaoh .setting_element select,
.aps_vip_pharaoh select#set_style_msg {
    width: 100% !important;
    padding: 10px 14px !important;
    background: rgba(255, 215, 0, 0.05) !important;
    color: #ffd700 !important;
    border: 2px solid rgba(255, 215, 0, 0.3) !important;
    border-radius: 10px !important;
    font-size: 14px !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
    outline: none !important;
}

.aps_vip_pharaoh select#set_style_msg:focus,
.aps_vip_pharaoh select#set_style_msg:hover {
    border-color: #ffd700 !important;
    box-shadow: 0 0 20px rgba(255, 215, 0, 0.4) !important;
    background: rgba(255, 215, 0, 0.1) !important;
}

.aps_vip_pharaoh select#set_style_msg option {
    background: #1a1a1a !important;
    color: #ffd700 !important;
}

/* صندوق الكتابة */
.aps_vip_pharaoh textarea#set_text_vip,
.aps_vip_pharaoh .full_textarea {
    width: 100% !important;
    min-height: 100px !important;
    padding: 14px !important;
    background: rgba(255, 215, 0, 0.05) !important;
    color: #ffd700 !important;
    border: 2px solid rgba(255, 215, 0, 0.3) !important;
    border-radius: 12px !important;
    font-size: 14px !important;
    font-family: inherit !important;
    resize: vertical !important;
    transition: all 0.3s ease !important;
    outline: none !important;
    box-sizing: border-box !important;
}

.aps_vip_pharaoh textarea#set_text_vip:focus,
.aps_vip_pharaoh .full_textarea:focus {
    border-color: #ffd700 !important;
    box-shadow: 0 0 25px rgba(255, 215, 0, 0.4), inset 0 0 15px rgba(255, 215, 0, 0.1) !important;
    background: rgba(255, 215, 0, 0.08) !important;
}

.aps_vip_pharaoh textarea#set_text_vip::placeholder {
    color: rgba(255, 215, 0, 0.4) !important;
}

/* الأزرار */
.aps_vip_pharaoh .reg_button {
    padding: 12px 24px !important;
    border-radius: 12px !important;
    font-weight: 700 !important;
    font-size: 14px !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
    border: none !important;
    margin: 4px 4px 0 0 !important;
    position: relative !important;
    overflow: hidden !important;
}

.aps_vip_pharaoh .reg_button.theme_btn {
    background: linear-gradient(135deg, #ffd700, #d4af37, #f4c430) !important;
    color: #1a1a1a !important;
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4) !important;
}

.aps_vip_pharaoh .reg_button.theme_btn::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -100%;
    width: 50%;
    height: 200%;
    background: linear-gradient(
        110deg,
        transparent 0%,
        rgba(255, 255, 255, 0.7) 50%,
        transparent 100%
    );
    transform: rotate(25deg);
    animation: apsPharaohSweep 3s linear infinite;
    pointer-events: none;
}

@keyframes apsPharaohSweep {
    0% { left: -100%; }
    100% { left: 200%; }
}

.aps_vip_pharaoh .reg_button.theme_btn:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.7) !important;
    filter: brightness(1.1) !important;
}

.aps_vip_pharaoh .reg_button i {
    margin-left: 6px !important;
}
</style>

<div class="pad15 aps_vip_pharaoh">
  <div class="boom_form">
    <p class="label">👑 <?php echo $txt_point . " " . $data["custom1"]; ?></p>
    <p class="label">💰 <?php echo $txt_mypoint . " " . (isset($data[NAMEQUIZ]) ? $data[NAMEQUIZ] : 0); ?></p>
    
    <div class="setting_element">
        <select id="set_style_msg" onchange="previewTextMsg();">
            <?php echo styleVip(); ?>
        </select>
    </div>
    
    <div class="setting_element">
        <?php echo TRYMSG; ?>
    </div>
    
    <textarea id="set_text_vip" height="100" maxlength="300" class="full_textarea small_textarea" placeholder="<?php echo $txt_info; ?>" autocomplete="off" required></textarea>
  </div>
  
  <button onclick="sendVipMsg();" class="reg_button theme_btn"><i class="fa fa-send"></i> <?php echo $txt_send_vip; ?></button>
  <button class="reg_button theme_btn close_modal"><i class="fa fa-times"></i> <?php echo $txt_close; ?></button>
</div>