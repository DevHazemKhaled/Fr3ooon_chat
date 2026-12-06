/* ============================================================
   🏅 أيقونة الرتبة - تصميم فاخر (ذهبي دائري)
   ============================================================ */
chatRank = (rank, cl) => {
     return `<img title="${systemRankTitle(rank)}" src="${systemRankIcon(rank)}" class="${cl}" />`;

    //return `<img title="${systemRankTitle(rank)}" src="${systemRankIcon(rank)}" class="${cl}" style="width:30px !important; height:30px !important; max-width:30px !important; max-height:30px !important; object-fit:contain !important; vertical-align:middle !important; display:inline-block !important; margin:0 4px !important; padding:2px !important; background:linear-gradient(135deg, rgba(212,175,55,0.15) 0%, rgba(212,175,55,0.04) 100%) !important; border-radius:50% !important; border:1px solid rgba(212,175,55,0.4) !important; box-shadow:0 0 4px rgba(212,175,55,0.5), inset 0 0 4px rgba(212,175,55,0.15) !important; filter:drop-shadow(0 0 3px rgba(212,175,55,0.7)) !important; transition:all 0.3s cubic-bezier(0.34,1.56,0.64,1) !important;"/>`;
}

/* ============================================================
   🖼️ الصور الرمزية
   ============================================================ */
myAvatar = t => {
    if(!t){
        return 'default_images/avatar/default_avatar.png';
    }
    if(t.includes('default')){
        return `default_images/avatar/${t}`;
    }
    else {
        return `avatar/${t}`;
    }
}

/* ============================================================
   👻 شبح الرسالة (Ghost)
   ============================================================ */
ghostLog = t => {
    if(t > 0){
        return 'ghost_post';
    }
    else {
        return '';
    }
}

/* ============================================================
   📅 التواريخ
   ============================================================ */
chatLogDate = t => {
    return t.log_date;
}
privateLogDate = t => {
    return t.log_date;
}

/* ============================================================
   🎨 ألوان الفقاعات والنصوص
   ============================================================ */
bubbleColor = t => {
    if(logMode !== 1){
        return '';
    }
    if(mySelf(t.user_id) || ububble == 1){
        return t.user_tcolor;
    }
    else {
        return '';
    }
}
textColor = t => {
    if(mySelf(t.user_id) || ububble == 1){
        return t.user_tcolor;
    }
    else {
        return '';
    }
}

/* ============================================================
   📣 إشعار اسم المستخدم
   ============================================================ */
myNotice = data => {
    let message = data.log_content;
    if (data.user_id !== user_id && data.log_sys == 0) {
        const regex = new RegExp('(^|[^\\w@#:/])(' + user_name + ')(?=\\s|$)', 'gi');
        message = message.replace(regex, function(match, before, name) {
            return before + `<span class="my_notice">${user_name}</span>`;
        });
    }
    return message;
}

/* ============================================================
   📋 اختيار قالب الشات حسب الوضع
   ============================================================ */
chatLogTemplate = t => {
    if(logMode == 1){
        return bubbleLogTemplate(t);
    }
    else if(logMode == 2){
        return textLogTemplate(t);
    }
    else if(logMode == 3){
        return duoLogTemplate(t);
    }
    else {
        return;
    }
}

/* ============================================================
   💬 الاقتباس (Quote) - تصميم ذهبي
   ============================================================ */
const renderQuote = (t, m = false) => {
  if (t.quote === null || ignored(t.quote.quser)) return '';
  const extra = m ? ' ctquote' : '';
  return `
    <div class="cqbox quote${t.quote.qid}" style="border-inline-start:3px solid #d4af37 !important; background:linear-gradient(90deg, rgba(212,175,55,0.08) 0%, rgba(212,175,55,0.02) 100%) !important; border-radius:6px !important; padding:4px 8px !important; margin-top:6px !important; box-shadow:0 0 6px rgba(212,175,55,0.2) !important;">
      <div class="cquote${extra}">
        <div class="cqwrap">
          <div class="cqav" style="border:1px solid rgba(212,175,55,0.4) !important; border-radius:50% !important; overflow:hidden !important;">
            <img src="${myAvatar(t.quote.qtumb)}" onerror="avFix(this);"/>
          </div>
          <div class="cqcontent">
            <div class="cqname" style="color:#d4af37 !important; font-weight:bold !important;">${t.quote.qname}</div>
            <div class="cqmess" style="opacity:0.85 !important;">${t.quote.qcontent}</div>
          </div>
        </div>
      </div>
    </div>
  `;
};

/* ============================================================
   🫧 قالب الفقاعة (Bubble Log)
   ============================================================ */
bubbleLogTemplate = (t) => {
    const quoted = renderQuote(t, false);
    return `
        <li id="log${t.log_id}" data="${t.log_id}" data-user="${t.user_id}"  class="chat_log ch_logs ch_blogs ${t.log_type} ${ghostLog(t.gpost)}">
            <div class="avtrig avs_menu chat_avatar" data-i="l${t.log_id}" data-av="${myAvatar(t.user_tumb)}" data-cover="${t.user_cover}" data-id="${t.user_id}" data-name="${t.user_name}" data-rank="${t.user_rank}" data-level="${t.user_level}" data-bot="${t.user_bot}" data-gender="${t.user_gender}" data-country="${t.user_country}" data-age="${t.user_age}">
                <img class="cavatar avav ${t.gborder}" src="${myAvatar(t.user_tumb)}" style="border:2px solid rgba(212,175,55,0.5) !important; border-radius:50% !important; box-shadow:0 0 6px rgba(212,175,55,0.4) !important;"/>
            </div>
            <div class="my_text">
                <div class="btable">
                    <div class="cname">${chatRank(t.user_rank, 'chat_rank')}<span class="username ${t.user_color}">${t.user_name}</span></div>
                    <div class="cdate sub_chat">${chatLogDate(t)}</div>
                    <div class="cclear logs_menu sub_chat" data-id="${t.log_id}" data-user="${t.user_id}" style="color:#d4af37 !important;"><i class="fa fa-ellipsis-h"></i></div>
                </div>
                <div class="log_content">
                    ${quoted}
                    <div class="chat_message tpad5">
                        <div class="mbubble bubble ${bubbleColor(t)}" style="border:1px solid rgba(212,175,55,0.3) !important; box-shadow:0 0 6px rgba(212,175,55,0.2) !important;">${t.log_content}</div>
                    </div>
                </div>
            </div>
        </li>
    `;
}

/* ============================================================
   📝 قالب النص (Text Log)
   ============================================================ */
textLogTemplate = (t) => {
    const quoted = renderQuote(t, true);
    return `
        <li id="log${t.log_id}" data="${t.log_id}" data-user="${t.user_id}" class="chat_log ch_logs ch_tlogs ${t.log_type} ${ghostLog(t.gpost)}">
            <div class="avtrig avs_menu chat_avatar" data-i="l${t.log_id}" data-av="${myAvatar(t.user_tumb)}" data-cover="${t.user_cover}" data-id="${t.user_id}" data-name="${t.user_name}" data-rank="${t.user_rank}" data-level="${t.user_level}" data-bot="${t.user_bot}" data-gender="${t.user_gender}" data-country="${t.user_country}" data-age="${t.user_age}">
                <img class="cavatar avav ${t.gborder}" src="${myAvatar(t.user_tumb)}" style="border:2px solid rgba(212,175,55,0.5) !important; border-radius:50% !important; box-shadow:0 0 6px rgba(212,175,55,0.4) !important;"/>
            </div>
            <div class="my_text">
                <div class="btable">
                    <div class="cname">${chatRank(t.user_rank, 'chat_rank')}<span class="username ${t.user_color}">${t.user_name}</span></div>
                    <div class="cdate sub_chat">${chatLogDate(t)}</div>
                    <div class="cclear logs_menu sub_chat" data-id="${t.log_id}" data-user="${t.user_id}" style="color:#d4af37 !important;"><i class="fa fa-ellipsis-h"></i></div>
                </div>
                <div class="log_content">
                    ${quoted}
                    <div class="chat_message tpad3">
                        <div class="chat_tmessage ${textColor(t)}">${t.log_content}</div>
                    </div>
                </div>
            </div>
        </li>
    `;
}

/* ============================================================
   👥 قالب الاثنين (Duo Log)
   ============================================================ */
duoLogTemplate = (t) => {
    const quoted = renderQuote(t, true);
    return `
        <li id="log${t.log_id}" data="${t.log_id}" data-user="${t.user_id}" class="chat_log ch_logs ch_dlogs ${t.log_type} ${ghostLog(t.gpost)}">
            <div class="avtrig avs_menu chat_avatar" data-i="l${t.log_id}" data-av="${myAvatar(t.user_tumb)}" data-cover="${t.user_cover}" data-id="${t.user_id}" data-name="${t.user_name}" data-rank="${t.user_rank}" data-level="${t.user_level}" data-bot="${t.user_bot}" data-gender="${t.user_gender}" data-country="${t.user_country}" data-age="${t.user_age}">
                <img class="cavatar avav ${t.gborder}" src="${myAvatar(t.user_tumb)}" style="border:2px solid rgba(212,175,55,0.5) !important; border-radius:50% !important; box-shadow:0 0 6px rgba(212,175,55,0.4) !important;"/>
            </div>
            <div class="my_text">
                <div class="btable">
                    <div class="cname">${chatRank(t.user_rank, 'chat_rank')}<span class="username ${t.user_color}">${t.user_name}</span></div>
                    <div class="cdate sub_chat">${chatLogDate(t)}</div>
                    <div class="cclear logs_menu sub_chat" data-id="${t.log_id}" data-user="${t.user_id}" style="color:#d4af37 !important;"><i class="fa fa-ellipsis-h"></i></div>
                </div>
                <div class="log_content">
                    ${quoted}
                    <div class="chat_message tpad3">
                        <div class="chat_tmessage ${textColor(t)}">${t.log_content}</div>
                    </div>
                </div>
            </div>
        </li>
    `;
}

/* ============================================================
   ⚙️ قالب رسائل النظام - تصميم ذهبي فاخر
   ============================================================ */
systemLogTemplate = t => {
    return `
        <li id="log${t.log_id}" class="chat_log sys_log" style="background:linear-gradient(90deg, rgba(212,175,55,0.10) 0%, rgba(212,175,55,0.03) 100%) !important; border-inline-start:3px solid #d4af37 !important; border-radius:8px !important; margin:4px 8px !important; padding:4px !important; box-shadow:0 0 8px rgba(212,175,55,0.25) !important;">
            <div data="${t.user_id}" class="get_info chat_savatar" style="border:2px solid rgba(212,175,55,0.5) !important; border-radius:50% !important; box-shadow:0 0 6px rgba(212,175,55,0.4) !important;">
                <img class="savatar avav" src="${myAvatar(t.user_tumb)}"/>
            </div>
            <div class="bcell_mid chat_system hpad5">
                ${renderSystemMessage(t)}
            </div>
        </li>
    `;
}

/* ============================================================
   📋 منشئ سجلات الشات
   ============================================================ */
createChatLog = (t) => {
    if(t === null){
        return;
    }
    if(t.log_sys > 0){
        return `${systemLogTemplate(t)}`;
    }
    else {
        return `${chatLogTemplate(t)}`;
    }
}

createSystemChatLog = t => {
    if(t === null){
        return;
    }
    return `${systemLogTemplate(t)}`;
}

/* ============================================================
   📌 قالب المواضيع (Topics)
   ============================================================ */
topicTemplate = t => {
    if('content' in t){
        return `
            <li class="other_logs splog topic_log" style="background:linear-gradient(90deg, rgba(212,175,55,0.08) 0%, rgba(212,175,55,0.02) 100%) !important; border-inline-start:3px solid #d4af37 !important; border-radius:8px !important; box-shadow:0 0 8px rgba(212,175,55,0.2) !important;">
                <div class="topic_icon" style="border:1px solid rgba(212,175,55,0.4) !important; border-radius:50% !important;">
                    <img class="tpicon" src="${t.icon}"/>
                </div>
                <div class="topic_text">
                    <div class="btable">
                        <div class="bcell_mid bold tptitle" style="color:#d4af37 !important;">
                            ${t.title}
                        </div>
                        <div onclick="hideThisPost(this)"; class="tpclear" style="color:#d4af37 !important;">
                            <i class="fa fa-times"></i>
                        </div>
                    </div>
                    <div class="topic_message text_small tptext">
                        ${t.content}
                    </div>
                </div>
            </li>
        `;
    }
}
renderTopic = t => {
    if(t !== ''){
        return topicTemplate(t);
    }
}

/* ============================================================
   💌 قالب رسائل الخاص - المستقبِل (Hunter)
   ============================================================ */
hunterPrivateTemplate = t => {
    var quoted = '';
    if(t.quote !== null){
        quoted = `<div class="pquote${t.quote.qpost} hunt_quote" style="border-inline-start:3px solid #d4af37 !important; background:linear-gradient(90deg, rgba(212,175,55,0.08) 0%, rgba(212,175,55,0.02) 100%) !important; border-radius:6px !important; padding:4px 8px !important; box-shadow:0 0 6px rgba(212,175,55,0.2) !important;">${t.quote.qcontent}</div><div class="clear"></div>`;
    }
    return `
        <li  data-id="${t.log_id}" data-av="${myAvatar(t.user_tumb)}" data-name="${t.user_name}" class="outpriv privlog" id="priv${t.log_id}">
            <div class="private_logs">
                <div class="priwrap">
                    <div class="privcont">
                        <div class="privopt sub_priv"></div>
                        <div class="prbox">${quoted}<div class="hunter_private ${bubbleColor(t)}" style="border:1px solid rgba(212,175,55,0.35) !important; box-shadow:0 0 6px rgba(212,175,55,0.2) !important;">${t.log_content}</div></div>
                    </div>
                    <div class="prdate sub_priv"><i class="fa fa-check success prview ${privateView(t.view)}" style="color:#d4af37 !important;"> </i>${privateLogDate(t)}</div>
                </div>
                <div class="private_avatar">
                    <img data="${t.user_id}" class="get_info avatar_private" src="${myAvatar(t.user_tumb)}" style="border:2px solid rgba(212,175,55,0.5) !important; border-radius:50% !important; box-shadow:0 0 6px rgba(212,175,55,0.4) !important;"/>
                </div>
            </div>
        </li>
    `;
}

/* ============================================================
   💌 قالب رسائل الخاص - المرسِل (Target)
   ============================================================ */
targetPrivateTemplate = t => {
    var quoted = '';
    if(t.quote !== null){
        quoted = `<div class="pquote${t.quote.qpost} targ_quote" style="border-inline-start:3px solid #d4af37 !important; background:linear-gradient(90deg, rgba(212,175,55,0.08) 0%, rgba(212,175,55,0.02) 100%) !important; border-radius:6px !important; padding:4px 8px !important; box-shadow:0 0 6px rgba(212,175,55,0.2) !important;">${t.quote.qcontent}</div><div class="clear"></div>`;
    }
    return `
        <li data-id="${t.log_id}" data-av="${myAvatar(t.user_tumb)}" data-name="${t.user_name}" class="inpriv privlog" id="priv${t.log_id}">
            <div class="private_logs">
                <div class="private_avatar">
                    <img data="${t.user_id}" class="get_info avatar_private" src="${myAvatar(t.user_tumb)}" style="border:2px solid rgba(212,175,55,0.5) !important; border-radius:50% !important; box-shadow:0 0 6px rgba(212,175,55,0.4) !important;"/>
                </div>
                <div class="priwrap">
                    <div class="privcont">
                        <div class="prbox">${quoted}<div class="target_private ${bubbleColor(t)}" style="border:1px solid rgba(212,175,55,0.35) !important; box-shadow:0 0 6px rgba(212,175,55,0.2) !important;">${t.log_content}</div></div>
                        <div class="privopt sub_priv"></div>
                    </div>
                    <div class="prdate sub_priv prviewed">${privateLogDate(t)}</div>
                </div>
            </div>
        </li>
    `;
}

privateView = t => {
    return 'prview_hide';
}

createPrivateLog = t => {
    if(t === null){
        return;
    }
    if(mySelf(t.user_id)) {
        return `${hunterPrivateTemplate(t)}`;
    } 
    else {
        return `${targetPrivateTemplate(t)}`;
    }
}

/* ============================================================
   📋 دوال بناء القوائم - بتصميم ذهبي
   ============================================================ */
renderRightMenu = function(aIcon, aText, aCall, aMenu){
    var qmenu = `
        <div class="fmenu_item bhover mmenu_item" onclick="${aCall}">
            <div class="fmenu_icon">
                <i class="fa fa-${aIcon} menui" style="color:#d4af37 !important; filter:drop-shadow(0 0 2px rgba(212,175,55,0.5)) !important;"></i>
            </div>
            <div class="fmenu_text">
                ${aText}
            </div>
        </div>
    `;
    $('#'+aMenu).append(qmenu);
}

renderSideMenu = function(aIcon, aText, aCall, aMenu, aClass){
    var qmenu = `
        <div class="fmenu_item bhover" onclick="${aCall}">
            <div class="${aClass}">
                <img src="${aIcon}" style="filter:drop-shadow(0 0 3px rgba(212,175,55,0.6)) !important;"/>
            </div>
            <div class="fmenu_text">
                ${aText}
            </div>
        </div>
    `;
    $('#'+aMenu).append(qmenu);
}

renderLeftMenu = (aIcon, aText, aCall, optMenu = '') => {
    let qmenu = '';
    if(leftMode == 1) {
        qmenu = `
            <div title="${aText}" onclick="${aCall}" class="bhover left_menu_item">
                <div class="left_menu_icon">
                    <i class="fa fa-${aIcon} leftmenui" style="color:#d4af37 !important;"></i>
                    ${optMenu ? `<div id="${optMenu}" class="head_notify side_notify bnotify"></div>` : ''}
                </div>
            </div>
        `;
        $('#left_menu_content').append(qmenu);
    }
    if(leftMode == 2){
        qmenu = `
            <div class="fmenu_item bhover lmenu_item" onclick="${aCall}">
                <div class="fmenu_icon">
                    <i class="fa fa-${aIcon} menui" style="color:#d4af37 !important;"></i>
                </div>
                <div class="fmenu_text">
                    ${aText}
                </div>
                ${optMenu ? `<div class="fmenu_notify"><div id="'${optMenu}" class="fnotify bnotify"></div></div>` : ''}
            </div>
        `;
        $('#left_main_content').append(qmenu);
    }
}

/* ============================================================
   ⏳ Spinners - بلمسة ذهبية
   ============================================================ */
var regSpinner = `<i class="fa fa-circle-notch fa-spin fa-fw bspin reg_spinner" style="color:#d4af37 !important; filter:drop-shadow(0 0 4px rgba(212,175,55,0.7)) !important;"></i>`;
var menuSpinner = `<div class="menu_spinner_wrap"><i class="fa fa-circle-notch fa-spin fa-fw bspin menu_spinner" style="color:#d4af37 !important; filter:drop-shadow(0 0 4px rgba(212,175,55,0.7)) !important;"></i></div>`;
var largeSpinner = `<div class="large_spinner"><i class="fa fa-circle-notch fa-spin fa-fw bspin boom_spinner" style="color:#d4af37 !important; filter:drop-shadow(0 0 6px rgba(212,175,55,0.8)) !important;"></i></div>`;