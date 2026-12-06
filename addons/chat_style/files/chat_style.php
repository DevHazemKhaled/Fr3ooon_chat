<?php
$cs_set = addonsDetails('chat_style');
if(!empty($cs_set) && $cs_set['custom1'] == '1'){
    
    $inline_msg = $cs_set['custom2']; 
    $log_width  = !empty($cs_set['custom3']) ? $cs_set['custom3'] : '100%';
    $log_margin = !empty($cs_set['custom4']) ? $cs_set['custom4'] : '5px';
    
    $colors = explode(',', $cs_set['custom5']);
    $color_odd  = isset($colors[0]) && $colors[0] != '' ? $colors[0] : 'transparent';
    $color_even = isset($colors[1]) && $colors[1] != '' ? $colors[1] : 'rgba(0,0,0,0.03)';
    $bb_width   = isset($colors[2]) && $colors[2] != '' ? $colors[2] : '0px';
    $bb_color   = isset($colors[3]) && $colors[3] != '' ? $colors[3] : 'transparent';
    $box_shape  = isset($colors[4]) && $colors[4] != '' ? $colors[4] : '5px';
    $box_bwidth = isset($colors[5]) && $colors[5] != '' ? $colors[5] : '0px';
    $box_bcolor = isset($colors[6]) && $colors[6] != '' ? $colors[6] : 'transparent';
    $sys_bg_color   = isset($colors[7]) && $colors[7] != '' ? $colors[7] : 'rgba(0,0,0,0.05)';
    $sys_shape      = isset($colors[8]) && $colors[8] != '' ? $colors[8] : '5px';
    $sys_bwidth     = isset($colors[9]) && $colors[9] != '' ? $colors[9] : '0px';
    $sys_bcolor     = isset($colors[10])&& $colors[10]!= '' ? $colors[10]: 'transparent';
    $sys_text_color = isset($colors[11]) && $colors[11] != '' ? $colors[11] : '';
    $sys_height     = isset($colors[12]) && $colors[12] != '' ? $colors[12] : 'auto';
    $ch_padding     = isset($colors[13]) && $colors[13] != '' ? $colors[13] : '8px 10px';
    $sys_padding    = isset($colors[14]) && $colors[14] != '' ? $colors[14] : '8px 10px';
    $sys_font_size  = isset($colors[16]) && $colors[16] != '' ? $colors[16] : '';
    $sys_font_family= isset($colors[17]) && $colors[17] != '' ? $colors[17] : '';
    $sys_shadow     = isset($colors[18]) && $colors[18] != '' ? $colors[18] : 'none';
    $chat_gap       = isset($colors[19]) && $colors[19] != '' ? $colors[19] : '0px';

    $c6 = explode(',', isset($cs_set['custom6']) ? $cs_set['custom6'] : '');
    $u_av_t = isset($c6[0]) && $c6[0] != '' ? $c6[0] : '2px';
    $u_av_b = isset($c6[1]) && $c6[1] != '' ? $c6[1] : '0px';
    $u_av_s = isset($c6[2]) && $c6[2] != '' ? $c6[2] : '8px';
    $u_av_e = isset($c6[3]) && $c6[3] != '' ? $c6[3] : '8px';
    $u_box_s = isset($c6[4]) && $c6[4] != '' ? $c6[4] : 'auto';
    $u_box_e = isset($c6[5]) && $c6[5] != '' ? $c6[5] : 'auto';

    $c7 = explode(',', isset($cs_set['custom7']) ? $cs_set['custom7'] : '');
    $s_av_t = isset($c7[0]) && $c7[0] != '' ? $c7[0] : '0px';
    $s_av_b = isset($c7[1]) && $c7[1] != '' ? $c7[1] : '0px';
    $s_av_s = isset($c7[2]) && $c7[2] != '' ? $c7[2] : '8px';
    $s_av_e = isset($c7[3]) && $c7[3] != '' ? $c7[3] : '8px';
    $s_box_s = isset($c7[4]) && $c7[4] != '' ? $c7[4] : 'auto';
    $s_box_e = isset($c7[5]) && $c7[5] != '' ? $c7[5] : 'auto';

    $colon_color = isset($c7[6]) && $c7[6] != '' ? $c7[6] : 'inherit';
    $colon_size  = isset($c7[7]) && $c7[7] != '' ? $c7[7] : 'inherit';

?>
<style id="chat_style_custom_css">
    
    ul#chat_logs_container { padding-bottom: <?php echo $chat_gap; ?> !important; }

    /* 1. الأعضاء */
    li.chat_log.ch_logs {
        width: <?php echo $log_width; ?> !important;
        margin-bottom: <?php echo $log_margin; ?> !important;
        margin-inline-start: <?php echo $u_box_s; ?> !important;
        margin-inline-end: <?php echo $u_box_e; ?> !important;
        padding: <?php echo $ch_padding; ?> !important;
        box-sizing: border-box !important;
        border-radius: <?php echo $box_shape; ?> !important;
        border: <?php echo ($box_bwidth !== '0' && $box_bwidth !== '0px') ? $box_bwidth.' solid '.$box_bcolor : 'none'; ?> !important;
        <?php if($bb_width !== '0' && $bb_width !== '0px'){ ?> border-bottom: <?php echo $bb_width; ?> solid <?php echo $bb_color; ?> !important; <?php } ?>
    }

    li.chat_log.ch_logs .chat_avatar {
        margin-top: <?php echo $u_av_t; ?> !important;
        margin-bottom: <?php echo $u_av_b; ?> !important;
        margin-inline-start: <?php echo $u_av_s; ?> !important;
        margin-inline-end: <?php echo $u_av_e; ?> !important;
    }

    li.chat_log.ch_logs .cdate { display: none !important; }
    li.chat_log.ch_logs .my_text, li.chat_log.ch_logs .btable, li.chat_log.ch_logs .log_content, li.chat_log.ch_logs .chat_message {
        background: transparent !important; border: none !important; box-shadow: none !important;
    }

    ul#chat_logs > li.chat_log.ch_logs:nth-child(odd), .chat_log.ch_logs:nth-child(odd) { background: <?php echo $color_odd; ?> !important; }
    ul#chat_logs > li.chat_log.ch_logs:nth-child(even), .chat_log.ch_logs:nth-child(even) { background: <?php echo $color_even; ?> !important; }

    /* 2. النظام */
    html body #chat_logs_container li.chat_log.sys_log:not([style*="display: none"]) {
        display: flex !important; align-items: center !important;
        width: <?php echo $log_width; ?> !important;
        margin-bottom: <?php echo $log_margin; ?> !important;
        margin-inline-start: <?php echo $s_box_s; ?> !important;
        margin-inline-end: <?php echo $s_box_e; ?> !important;
        padding: 0 !important; box-sizing: border-box !important;
        border-radius: <?php echo $sys_shape; ?> !important;
        min-height: <?php echo $sys_height; ?> !important;
        box-shadow: <?php echo $sys_shadow; ?> !important;
        background: <?php echo $sys_bg_color; ?> !important;
        border: <?php echo ($sys_bwidth !== '0' && $sys_bwidth !== '0px') ? $sys_bwidth.' solid '.$sys_bcolor : 'none'; ?> !important;
    }

    html body #chat_logs_container li.chat_log.sys_log .chat_savatar {
        display: flex !important; align-items: center !important; justify-content: center !important; 
        background: transparent !important; padding: 0 !important;
        margin-top: <?php echo $s_av_t; ?> !important;
        margin-bottom: <?php echo $s_av_b; ?> !important;
        margin-inline-start: <?php echo $s_av_s; ?> !important;
        margin-inline-end: <?php echo $s_av_e; ?> !important;
        width: auto !important; min-width: unset !important; border: none !important; flex-shrink: 0 !important;
    }
    html body #chat_logs_container li.chat_log.sys_log .chat_savatar .savatar { margin: 0 !important; }

    html body #chat_logs_container li.chat_log.sys_log .chat_system {
        display: block !important; background: transparent !important;
        padding: <?php echo $sys_padding; ?> !important;
        padding-inline-start: 0 !important; margin: 0 !important; flex-grow: 1 !important; border: none !important;
    }
    html body #chat_logs_container li.chat_log.sys_log .chat_system span.sysname { unicode-bidi: isolate !important; display: inline-block !important; }
    html body #chat_logs_container li.chat_log.sys_log .chat_system, html body #chat_logs_container li.chat_log.sys_log .chat_system * {
        <?php if($sys_text_color !== ''){ ?> color: <?php echo $sys_text_color; ?> !important; <?php } ?>
        <?php if($sys_font_size !== ''){ ?> font-size: <?php echo $sys_font_size; ?> !important; <?php } ?>
        <?php if($sys_font_family !== ''){ ?> font-family: <?php echo $sys_font_family; ?> !important; <?php } ?>
    }

    






    /* =========================================
       4. تعديلات "سطر واحد"
       ========================================= */
    <?php if($inline_msg == '1'){ ?>
    li.chat_log.ch_logs .btable, 
    li.chat_log.ch_logs .cname, 
    li.chat_log.ch_logs .log_content, 
    li.chat_log.ch_logs .chat_message, 
    li.chat_log.ch_logs .chat_tmessage { 
        display: inline !important; 
        vertical-align: middle !important;
    }
    
    /* 💡 السر هنا: إجبار الروابط، الصور، والفيديوهات على المحاذاة العلوية */
    li.chat_log.ch_logs .log_content a,
    li.chat_log.ch_logs .log_content img,
    li.chat_log.ch_logs .log_content video,
    li.chat_log.ch_logs .chat_video_container,
    li.chat_log.ch_logs .log_content iframe { 
        vertical-align: middle !important;
        display: inline-block !important; 
    }
    
    li.chat_log.ch_logs .mbubble { 
        display: inline-block !important; 
        margin-top: 0 !important; 
        vertical-align: middle !important;
    }
    
    li.chat_log.ch_logs .log_content .cqbox { display: block !important; width: 100% !important; margin-top: 8px !important; }
    li.chat_log.ch_logs .log_content .cqbox .cqcontent { display: block !important; }
    li.chat_log.ch_logs .log_content .cqbox .cqname { display: inline !important; font-weight: bold !important; vertical-align: middle !important; }
    li.chat_log.ch_logs .log_content .cqbox .cqname::after { content: ":" !important; margin-inline-start: 2px !important; margin-inline-end: 5px !important; font-weight: 900 !important; }
    li.chat_log.ch_logs .log_content .cqbox .cqmess { display: inline !important; word-break: break-word !important; vertical-align: middle !important; }
    <?php } ?>









    #chat_right_data .user_item { display: flex !important; align-items: center !important; }
    #chat_right_data .user_item .icrank { order: 1 !important; margin-inline-end: 8px !important; margin-inline-start: 0 !important; }
    #chat_right_data .user_item .user_item_avatar { order: 2 !important; }
    #chat_right_data .user_item .user_item_data { order: 3 !important; flex-grow: 1 !important; margin-inline-start: 8px !important; }
    #chat_right_data .user_item .icflag { order: 4 !important; }
</style>

<?php if($inline_msg == '1'){ ?>
<script>
$(document).ready(function(){
    window.textLogTemplate = function(t) {
        const quoted = (typeof renderQuote === 'function') ? renderQuote(t, true) : '';
        return `
            <li id="log${t.log_id}" data="${t.log_id}" data-user="${t.user_id}" class="chat_log ch_logs ch_tlogs ${t.log_type} ${(typeof ghostLog === 'function' ? ghostLog(t.gpost) : '')}">
                <div class="avtrig avs_menu chat_avatar" data-i="l${t.log_id}" data-av="${myAvatar(t.user_tumb)}" data-cover="${t.user_cover}" data-id="${t.user_id}" data-name="${t.user_name}" data-rank="${t.user_rank}" data-level="${t.user_level}" data-bot="${t.user_bot}" data-gender="${t.user_gender}" data-country="${t.user_country}" data-age="${t.user_age}">
                    <img class="cavatar avav ${t.gborder}" src="${myAvatar(t.user_tumb)}"/>
                </div>
                <div class="my_text" style="display: flex; justify-content: space-between; align-items: flex-start; width: 100%;">
                    <div style="flex-grow: 1; min-width: 0; line-height: 1.6; word-break: break-word;">
                        <span class="btable" style="margin-inline-start: 5px; display: inline;">
                            <span class="cname" style="display: inline;">${chatRank(t.user_rank, 'chat_rank')}<span class="username ${t.user_color}">${t.user_name}</span><b style="font-weight: 900; margin-inline-start: 2px; margin-inline-end: 4px; color: <?php echo $colon_color; ?> !important; font-size: <?php echo $colon_size; ?> !important;">:</b></span>
                        </span>
                        <span class="log_content" style="display: inline;">
                            <span class="chat_message" style="display: inline;"><span class="chat_tmessage ${textColor(t)}" style="display: inline;">${t.log_content}</span></span>
                            ${quoted}
                        </span>
                    </div>
                    <div style="flex-shrink: 0; padding-inline-end: 10px; margin-top: 2px;">
                        <div class="cclear logs_menu sub_chat" data-id="${t.log_id}" data-user="${t.user_id}"><i class="fa fa-ellipsis-h"></i></div>
                    </div>
                </div>
            </li>`;
    };
    window.duoLogTemplate = function(t) {
        const quoted = (typeof renderQuote === 'function') ? renderQuote(t, true) : '';
        return `
            <li id="log${t.log_id}" data="${t.log_id}" data-user="${t.user_id}" class="chat_log ch_logs ch_dlogs ${t.log_type} ${(typeof ghostLog === 'function' ? ghostLog(t.gpost) : '')}">
                <div class="avtrig avs_menu chat_avatar" data-i="l${t.log_id}" data-av="${myAvatar(t.user_tumb)}" data-cover="${t.user_cover}" data-id="${t.user_id}" data-name="${t.user_name}" data-rank="${t.user_rank}" data-level="${t.user_level}" data-bot="${t.user_bot}" data-gender="${t.user_gender}" data-country="${t.user_country}" data-age="${t.user_age}">
                    <img class="cavatar avav ${t.gborder}" src="${myAvatar(t.user_tumb)}"/>
                </div>
                <div class="my_text" style="display: flex; justify-content: space-between; align-items: flex-start; width: 100%;">
                    <div style="flex-grow: 1; min-width: 0; line-height: 1.6; word-break: break-word;">
                        <span class="btable" style="margin-inline-start: 5px; display: inline;">
                            <span class="cname" style="display: inline;">${chatRank(t.user_rank, 'chat_rank')}<span class="username ${t.user_color}">${t.user_name}</span><b style="font-weight: 900; margin-inline-start: 2px; margin-inline-end: 4px; color: <?php echo $colon_color; ?> !important; font-size: <?php echo $colon_size; ?> !important;">:</b></span>
                        </span>
                        <span class="log_content" style="display: inline;">
                            <span class="chat_message" style="display: inline;"><span class="chat_tmessage ${textColor(t)}" style="display: inline;">${t.log_content}</span></span>
                            ${quoted}
                        </span>
                    </div>
                    <div style="flex-shrink: 0; padding-inline-end: 10px; margin-top: 2px;">
                        <div class="cclear logs_menu sub_chat" data-id="${t.log_id}" data-user="${t.user_id}"><i class="fa fa-ellipsis-h"></i></div>
                    </div>
                </div>
            </li>`;
    };
    window.bubbleLogTemplate = function(t) {
        const quoted = (typeof renderQuote === 'function') ? renderQuote(t, false) : '';
        return `
            <li id="log${t.log_id}" data="${t.log_id}" data-user="${t.user_id}" class="chat_log ch_logs ch_blogs ${t.log_type} ${(typeof ghostLog === 'function' ? ghostLog(t.gpost) : '')}">
                <div class="avtrig avs_menu chat_avatar" data-i="l${t.log_id}" data-av="${myAvatar(t.user_tumb)}" data-cover="${t.user_cover}" data-id="${t.user_id}" data-name="${t.user_name}" data-rank="${t.user_rank}" data-level="${t.user_level}" data-bot="${t.user_bot}" data-gender="${t.user_gender}" data-country="${t.user_country}" data-age="${t.user_age}">
                    <img class="cavatar avav ${t.gborder}" src="${myAvatar(t.user_tumb)}"/>
                </div>
                <div class="my_text" style="display: flex; justify-content: space-between; align-items: flex-start; width: 100%;">
                    <div style="flex-grow: 1; min-width: 0; line-height: 1.6; word-break: break-word;">
                        <span class="btable" style="margin-inline-start: 5px; display: inline;">
                            <span class="cname" style="display: inline;">${chatRank(t.user_rank, 'chat_rank')}<span class="username ${t.user_color}">${t.user_name}</span><b style="font-weight: 900; margin-inline-start: 2px; margin-inline-end: 4px; color: <?php echo $colon_color; ?> !important; font-size: <?php echo $colon_size; ?> !important;">:</b></span>
                        </span>
                        <span class="log_content" style="display: inline;">
                            <span class="chat_message" style="display: inline;"><span class="mbubble bubble ${bubbleColor(t)}" style="display: inline-block;">${t.log_content}</span></span>
                            ${quoted}
                        </span>
                    </div>
                    <div style="flex-shrink: 0; padding-inline-end: 10px; margin-top: 2px;">
                        <div class="cclear logs_menu sub_chat" data-id="${t.log_id}" data-user="${t.user_id}"><i class="fa fa-ellipsis-h"></i></div>
                    </div>
                </div>
            </li>`;
    };
});
</script>
<?php } ?>
<?php } ?>
