<?php
$vr_settings = addonsDetails('voice_rooms');
if(!empty($vr_settings) && isset($vr_settings['custom1']) && $vr_settings['custom1'] == '1'){
    global $data, $mysqli;
    
    $c5_data = isset($vr_settings['custom5']) ? explode(',', $vr_settings['custom5']) : array(90, 1, 90);
    $vr_ban_rank = isset($c5_data[0]) && is_numeric($c5_data[0]) ? (int)$c5_data[0] : 90;
    
    $vr_can_mute = isset($data['user_rank']) && $data['user_rank'] >= (int)($vr_settings['custom2'] ?? 90);
    $vr_can_kick = isset($data['user_rank']) && $data['user_rank'] >= (int)($vr_settings['custom3'] ?? 90);
    $vr_can_ban  = isset($data['user_rank']) && $data['user_rank'] >= $vr_ban_rank;
    $vr_can_direct = isset($data['user_rank']) && $data['user_rank'] >= (int)($c5_data[2] ?? 90);
    $vr_is_admin_server = $vr_can_mute || $vr_can_kick || $vr_can_ban || (isset($data['user_rank']) && $data['user_rank'] >= 90);

    $vr_custom4 = isset($vr_settings['custom4']) ? array_map('trim', explode(',', $vr_settings['custom4'])) : array('all');
    $vr_all_enabled_js = in_array('all', $vr_custom4) ? 'true' : 'false';
    $vr_allowed_rooms_js = json_encode(array_map('intval', array_filter($vr_custom4, 'is_numeric')));
    
    $vr_db_settings = array();
    if(isset($mysqli)){
        $vrq_all = $mysqli->query("SELECT room_id, enabled FROM boom_voice_rooms_settings");
        if($vrq_all) {
            while($r = $vrq_all->fetch_assoc()){
                $vr_db_settings[(int)$r['room_id']] = (int)$r['enabled'];
            }
        }
    }
    $vr_db_settings_js = json_encode($vr_db_settings);

    $current_room = isset($data['user_roomid']) ? (int)$data['user_roomid'] : 0;
    $vr_room_enabled = true;
    if($current_room > 0 && isset($vr_db_settings[$current_room])){
        $vr_room_enabled = ($vr_db_settings[$current_room] === 1);
    } else {
        $vr_room_enabled = in_array('all', $vr_custom4, true) || in_array((string)$current_room, $vr_custom4, true);
    }

    if($vr_room_enabled){
        $vr_request_count = 0;
        if($vr_is_admin_server && isset($mysqli)){
            $vr_requests_table_check = $mysqli->query("SELECT COUNT(*) AS total FROM boom_voice_rooms_requests_v53 WHERE status='pending'");
            if($vr_requests_table_check){
                $vr_request_count = (int)$vr_requests_table_check->fetch_assoc()['total'];
            }
        }
?>
<style id="vr_custom_style">
#voice_rooms_container{
 position:absolute!important; top:-5px!important; left:0!important; right:0!important;
 width:100%!important; height:58px!important; min-height:58px!important;
 display:flex!important; align-items:center!important; justify-content:center!important;
 gap:8px!important; padding:5px!important; margin:0!important; box-sizing:border-box!important;
 direction:ltr!important; z-index:90!important; pointer-events:auto!important;
 background: rgba(0 ,0 ,0,0.5) !important;
}
#voice_rooms_container .vr_toggle_btn,#voice_rooms_container .vr_mic_slot,#voice_rooms_container .vr_speaker_btn{box-sizing:border-box!important;cursor:pointer!important;display:flex!important;align-items:center!important;justify-content:center!important;}
#voice_rooms_container .vr_toggle_btn{width:34px!important;height:34px!important;min-width:34px!important;border-radius:50%!important; background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.2) !important; color: #fff !important; backdrop-filter: blur(2px) !important;}
#voice_rooms_container .vr_mic_slot,
#voice_rooms_container .vr_speaker_btn,
#voice_rooms_container .vr_requests_btn {
 border: 2px solid rgba(255,255,255,0.4) !important;
 box-shadow: 0 2px 8px rgba(0,0,0,0.2) !important;
 transition: all 0.2s ease-in-out !important;
 background: rgba(0,0,0,0.3) !important;
 backdrop-filter: blur(2px) !important;
}
#voice_rooms_container .vr_requests_btn{position:relative!important;width:38px!important;height:38px!important;min-width:38px!important;border-radius:50%!important;cursor:pointer!important;display:<?php echo $vr_is_admin_server ? 'flex' : 'none'; ?>!important;align-items:center!important;justify-content:center!important;z-index:20!important; background: rgba(0,0,0,0.4) !important; border-color: rgba(255,255,255,0.5) !important;}
#voice_rooms_container .vr_requests_btn i{font-size:20px!important;color:#fff!important;}
#voice_rooms_container .vr_requests_badge{position:absolute!important;top:-7px!important;right:-7px!important;min-width:18px!important;height:18px!important;padding:0 4px!important;border-radius:10px!important;background:#e53935!important;color:#fff!important;border:2px solid #fff!important;font-size:10px!important;font-weight:bold!important;line-height:14px!important;text-align:center!important;display:flex!important;align-items:center!important;justify-content:center!important;z-index:30!important;}
#voice_rooms_container .vr_mics_wrapper{display:flex!important;align-items:center!important;justify-content:center!important;gap:7px!important;flex:0 0 auto!important;}
#voice_rooms_container .vr_mic_slot{position:relative!important;width:42px!important;height:42px!important;min-width:42px!important;max-width:42px!important;border-radius:50%!important;}
#voice_rooms_container .vr_mic_avatar {
 position:absolute!important; top:0!important; left:0!important;
 width:100%!important; height:100%!important; border-radius:50%!important;
 object-fit:cover!important; z-index:1!important; display:none!important; opacity:1!important;
}
#voice_rooms_container .vr_mic_slot.vr_occupied .vr_mic_avatar {display:block!important;}
#voice_rooms_container .vr_mic_slot i{display:block!important;color:#fff!important;font-size:19px!important;line-height:1!important; z-index:2!important; position:relative!important; text-shadow:0 1px 2px #000!important;}
#voice_rooms_container .vr_mic_slot.vr_occupied i { display: none !important; }
#voice_rooms_container .vr_mic_slot.vr_occupied.vr_mic_muted i { 
 display: block !important; 
 color: #ff3333 !important; 
 text-shadow: 0 0 5px rgba(0,0,0,0.9), 0 0 2px #fff !important; 
 font-size: 26px !important; 
 z-index: 10 !important; 
 position: absolute !important;
 top: 50% !important; left: 50% !important;
 transform: translate(-50%, -50%) !important;
}
#voice_rooms_container .vr_mic_num{position:absolute!important;bottom:-6px!important;right:-6px!important;width:17px!important;height:17px!important;border-radius:50%!important;display:flex!important;align-items:center!important;justify-content:center!important;border:2px solid #fff!important;font-size:10px!important;font-weight:bold!important;line-height:1!important; z-index:3!important; background: #ff9800 !important; color: #fff !important;}
#voice_rooms_container .vr_mic_slot.vr_is_speaking{ transform: scale(1.08) !important; box-shadow: 0 0 12px rgba(255,255,255,0.7) !important; border-color: #fff !important; z-index: 10 !important; } 
#voice_rooms_container .vr_mic_slot.vr_mic_muted{ opacity: 0.8 !important; }
#voice_rooms_container .vr_speaker_btn{width:58px!important;height:42px!important;min-width:58px!important;border-radius:10px!important;}
#voice_rooms_container .vr_speaker_btn i{color:#fff!important;font-size:20px!important;}
#voice_rooms_container .vr_speaker_btn.vr_muted{ background: #333 !important; opacity: 0.6 !important; border-color: #555 !important; }
#voice_rooms_container.vr_collapsed .vr_mics_wrapper,
#voice_rooms_container.vr_collapsed .vr_speaker_btn {display:none!important;}
@media(max-width:700px){#voice_rooms_container{gap:4px!important;overflow:visible!important;}#voice_rooms_container .vr_mics_wrapper{gap:4px!important;}#voice_rooms_container .vr_mic_slot{width:38px!important;min-width:38px!important;max-width:38px!important;height:38px!important;}#voice_rooms_container .vr_speaker_btn{width:48px!important;min-width:48px!important;height:38px!important;}}
#voice_rooms_container .vr_mic_name{position:absolute!important;left:50%!important;bottom:1px!important;transform:translateX(-50%)!important;max-width:36px!important;white-space:nowrap!important;overflow:hidden!important;text-overflow:ellipsis!important;font-size:7px!important;line-height:9px!important;color:#fff!important;text-shadow:0 1px 2px #000!important;display:none!important;z-index:3!important;pointer-events:none!important;}
#voice_rooms_container .vr_mic_slot.vr_occupied .vr_mic_name{display:block!important;}
.vr_list_container::-webkit-scrollbar { width: 5px; }
.vr_list_container::-webkit-scrollbar-thumb { background: #bbb; border-radius: 10px; }
</style>

<!-- الحاوية الخارجية لضمان التوسط والتوافق -->
<div style="width: 100%; text-align: center; display: block; clear: both;">

 <div id="voice_rooms_container" style="display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 8px !important; background-color: transparent !important; padding: 8px 14px !important; border-radius: 20px !important; box-shadow: none !important; border: none !important; width: fit-content !important; max-width: 500px !important; margin: 10px auto !important; box-sizing: border-box !important; max-width: fit-content !important;">
  
  <!-- زر التقليص (الإخفاء) -->
  <div class="vr_toggle_btn theme_btn" id="vr_toggle" style="width: 36px; height: 36px; background: rgba(0,0,0,0.4); color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 1px solid rgba(255,255,255,0.3); flex-shrink: 0; backdrop-filter: blur(2px);"><i class="fa fa-chevron-up"></i></div>
  
  <!-- حاوية المايكات -->
  <div class="vr_mics_wrapper" id="vr_mics_box" style="display: flex; gap: 8px; align-items: center;">
   
   <!-- Slot 1 -->
   <div class="vr_mic_slot theme_btn" data-slot="1" style="position: relative; width: 46px; height: 46px; background: rgba(0,0,0,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.4); box-shadow: 0 2px 8px rgba(0,0,0,0.2); cursor: pointer; flex-shrink: 0; backdrop-filter: blur(2px);">
    <img class="vr_mic_avatar" src="" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
    <img src="../../../custom_icons/mics.png" class="fa fa-microphone" alt="mic" style="width: 24px; height: 24px; object-fit: contain; filter: drop-shadow(0px 2px 3px rgba(0,0,0,0.8)); z-index: 1;">
    <div class="vr_mic_num theme_btn" style="position: absolute; bottom: -2px; right: -2px; background: #ff9800; color: #fff; font-size: 10px; font-weight: bold; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #1e1e24; z-index: 2;">4</div>
    <div class="vr_mic_name" style="position: absolute; bottom: -18px; font-size: 10px; color: #fff; text-shadow: 0 1px 2px #000; white-space: nowrap;"></div>
   </div>

   <!-- Slot 2 -->
   <div class="vr_mic_slot theme_btn" data-slot="2" style="position: relative; width: 46px; height: 46px; background: rgba(0,0,0,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.4); box-shadow: 0 2px 8px rgba(0,0,0,0.2); cursor: pointer; flex-shrink: 0; backdrop-filter: blur(2px);">
    <img class="vr_mic_avatar" src="" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
    <img src="../../../custom_icons/mics.png" class="fa fa-microphone" alt="mic" style="width: 24px; height: 24px; object-fit: contain; filter: drop-shadow(0px 2px 3px rgba(0,0,0,0.8)); z-index: 1;">
    <div class="vr_mic_num theme_btn" style="position: absolute; bottom: -2px; right: -2px; background: #ff9800; color: #fff; font-size: 10px; font-weight: bold; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #1e1e24; z-index: 2;">3</div>
    <div class="vr_mic_name" style="position: absolute; bottom: -18px; font-size: 10px; color: #fff; text-shadow: 0 1px 2px #000; white-space: nowrap;"></div>
   </div>

   <!-- Slot 3 
   <div class="vr_mic_slot theme_btn" data-slot="3" style="position: relative; width: 46px; height: 46px; background: rgba(0,0,0,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.4); box-shadow: 0 2px 8px rgba(0,0,0,0.2); cursor: pointer; flex-shrink: 0; backdrop-filter: blur(2px);">
    <img class="vr_mic_avatar" src="" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
    <img src="../../../custom_icons/mics.png" class="fa fa-microphone" alt="mic" style="width: 24px; height: 24px; object-fit: contain; filter: drop-shadow(0px 2px 3px rgba(0,0,0,0.8)); z-index: 1;">
    <div class="vr_mic_num theme_btn" style="position: absolute; bottom: -2px; right: -2px; background: #ff9800; color: #fff; font-size: 10px; font-weight: bold; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #1e1e24; z-index: 2;">3</div>
    <div class="vr_mic_name" style="position: absolute; bottom: -18px; font-size: 10px; color: #fff; text-shadow: 0 1px 2px #000; white-space: nowrap;"></div>
   </div> -->

   <!-- Slot 4 -->
   <div class="vr_mic_slot theme_btn" data-slot="4" style="position: relative; width: 46px; height: 46px; background: rgba(0,0,0,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.4); box-shadow: 0 2px 8px rgba(0,0,0,0.2); cursor: pointer; flex-shrink: 0; backdrop-filter: blur(2px);">
    <img class="vr_mic_avatar" src="" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
    <img src="../../../custom_icons/mics.png" class="fa fa-microphone" alt="mic" style="width: 24px; height: 24px; object-fit: contain; filter: drop-shadow(0px 2px 3px rgba(0,0,0,0.8)); z-index: 1;">
    <div class="vr_mic_num theme_btn" style="position: absolute; bottom: -2px; right: -2px; background: #ff9800; color: #fff; font-size: 10px; font-weight: bold; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #1e1e24; z-index: 2;">2</div>
    <div class="vr_mic_name" style="position: absolute; bottom: -18px; font-size: 10px; color: #fff; text-shadow: 0 1px 2px #000; white-space: nowrap;"></div>
   </div>

   <!-- Slot 5 -->
   <div class="vr_mic_slot theme_btn" data-slot="5" style="position: relative; width: 46px; height: 46px; background: rgba(0,0,0,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.4); box-shadow: 0 2px 8px rgba(0,0,0,0.2); cursor: pointer; flex-shrink: 0; backdrop-filter: blur(2px);">
    <img class="vr_mic_avatar" src="" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
    <img src="../../../custom_icons/mics.png" class="fa fa-microphone" alt="mic" style="width: 24px; height: 24px; object-fit: contain; filter: drop-shadow(0px 2px 3px rgba(0,0,0,0.8)); z-index: 1;">
    <div class="vr_mic_num theme_btn" style="position: absolute; bottom: -2px; right: -2px; background: #ff9800; color: #fff; font-size: 10px; font-weight: bold; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #1e1e24; z-index: 2;">1</div>
    <div class="vr_mic_name" style="position: absolute; bottom: -18px; font-size: 10px; color: #fff; text-shadow: 0 1px 2px #000; white-space: nowrap;"></div>
   </div>

  </div>

  <!-- زر السماعة -->
  <div class="vr_speaker_btn theme_btn" id="vr_speaker" style="width: 46px; height: 46px; background: rgba(0,0,0,0.3); color: #ffffff; border-radius: 50px !important; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 2px solid rgba(255,255,255,0.4); flex-shrink: 0; backdrop-filter: blur(2px);"><i class="fa fa-volume-up" ></i></div>
  
  <!-- زر الطلبات/الإعدادات (يختفي مع زر التقليص) -->
  <div class="vr_requests_btn theme_btn" id="vr_requests_btn" style="position: relative; width: 36px; height: 36px; background: rgba(0,0,0,0.4); color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 1px solid rgba(255,255,255,0.3); flex-shrink: 0; backdrop-filter: blur(2px);">
   <i class="fa fa-cog"></i>
   <span class="vr_requests_badge" id="vr_requests_badge" style="position: absolute; top: -5px; right: -5px; background: #e53935; color: #fff; font-size: 10px; font-weight: bold; padding: 2px 5px; border-radius: 10px; border: 2px solid #1e1e24;"><?php echo (int)$vr_request_count; ?></span>
  </div>

 </div>

</div>

<script>
var vrGlobalGeneration=(window.__voiceRoomsGeneration||0)+1;
var vrRuntime=window.__voiceRoomsRuntime || (window.__voiceRoomsRuntime={clients:[],tracks:[],generation:0});
function vrRuntimeStopAll(){
  var clients=(vrRuntime.clients||[]).slice();
  var tracks=(vrRuntime.tracks||[]).slice();
  vrRuntime.clients=[]; vrRuntime.tracks=[];
  tracks.forEach(function(t){
    try{ if(t && typeof t.setEnabled==='function') t.setEnabled(false); }catch(e){}
    try{ if(t && typeof t.stop==='function') t.stop(); }catch(e){}
    try{ if(t && typeof t.close==='function') t.close(); }catch(e){}
  });
  clients.forEach(function(c){
    try{ if(c && typeof c.unpublish==='function'){ var ps=c.localTracks||[]; if(ps && ps.length){ try{ c.unpublish(ps).catch(function(){}); }catch(e){} } } }catch(e){}
    try{ if(c && typeof c.leave==='function') c.leave().catch(function(){}); }catch(e){}
  });
}
try{ vrRuntimeStopAll(); }catch(e){}
if(window.__voiceRoomsInstance && typeof window.__voiceRoomsInstance.stop==='function'){
  try{ window.__voiceRoomsInstance.stop(); }catch(e){}
}
window.__voiceRoomsGeneration=vrGlobalGeneration;
vrRuntime.generation=vrGlobalGeneration;
var vrGlobalStopped=false;

var vrCanMute = <?php echo $vr_can_mute ? 'true' : 'false'; ?>;
var vrCanKick = <?php echo $vr_can_kick ? 'true' : 'false'; ?>;
var vrCanBan  = <?php echo $vr_can_ban ? 'true' : 'false'; ?>;
var vrCanDirect = <?php echo $vr_can_direct ? 'true' : 'false'; ?>;

var vrAllRoomsEnabled = <?php echo $vr_all_enabled_js; ?>;
var vrAllowedRoomsList = <?php echo $vr_allowed_rooms_js; ?>;
var vrDbRoomSettings = <?php echo $vr_db_settings_js; ?>;
var vrCurrentAdminTab = 'requests'; 
var vrLocalIgnored = {};

function vrInjectRoomIcons() {
    $('.room_element').each(function() {
        var rid = parseInt($(this).attr('data-room'), 10);
        if (!rid) return;
        var isEnabled = false;
        if (vrDbRoomSettings.hasOwnProperty(rid)) {
            isEnabled = (vrDbRoomSettings[rid] === 1);
        } else {
            isEnabled = vrAllRoomsEnabled || (vrAllowedRoomsList.indexOf(rid) !== -1);
        }
        var existingIcon = $(this).find('.vr_room_list_icon');
        if (isEnabled) {
            if (existingIcon.length === 0) {
                var iconHtml = '<div class="roomcopt bcell_mid vr_room_list_icon"><i class="fa fa-microphone" style="color:#19a83b; font-size:15px; margin:0 5px;"></i></div>';
                $(this).find('.btable .roomcopt').first().after(iconHtml);
            }
        } else {
            if (existingIcon.length > 0) { existingIcon.remove(); }
        }
    });
}

$(document).off('click.vrPanelStop').on('click.vrPanelStop', '#vr_request_panel', function(e){
    e.stopPropagation();
});

$(document).off('click.vrPanelClose').on('click.vrPanelClose', '#vr_req_close, #vr_req_close_top', function(e){
    e.preventDefault(); e.stopPropagation();
    $('#vr_request_panel').remove();
});

$(document).off('click.vrTabs').on('click.vrTabs', '.vr_tab_btn', function(e){
    e.preventDefault(); e.stopPropagation();
    var tab = $(this).attr('data-tab');
    vrCurrentAdminTab = tab;
    var panel = $('#vr_request_panel');
    panel.find('.vr_tab_btn').removeClass('theme_btn').css({'background':'#eee','color':'#555'});
    $(this).addClass('theme_btn').css({'background':'','color':''});
    panel.find('.vr_tab_content').hide();
    panel.find('#vrtab_' + tab).show();
});

$(document).off('click.vrActMute').on('click.vrActMute', '.vr_act_mute', function(e){
    e.preventDefault(); e.stopPropagation();
    var btn = $(this), slot = parseInt(btn.closest('.vr_active_mic').attr('data-slot'), 10);
    if (!slot) return; btn.prop('disabled', true);
    $.post('addons/voice_rooms/system/action.php', {vr_action: 'mute_slot', slot: slot, token: (typeof utk !== 'undefined' ? utk : '')}, function(r){
        if (r && r.code === 1) { _refreshAdminPanelData(); }
        else if (r && r.message === 'rank_protect') { btn.prop('disabled', false); showVRNotice('مرفوض', false); }
    }, 'json');
});

$(document).off('click.vrActKick').on('click.vrActKick', '.vr_act_kick', function(e){
    e.preventDefault(); e.stopPropagation();
    var btn = $(this), slot = parseInt(btn.closest('.vr_active_mic').attr('data-slot'), 10);
    if (!slot) return; btn.prop('disabled', true);
    $.post('addons/voice_rooms/system/action.php', {vr_action: 'kick_slot', slot: slot, token: (typeof utk !== 'undefined' ? utk : '')}, function(r){
        if (r && r.code === 1) { showVRNotice('تم الطرد', true); _refreshAdminPanelData(); }
        else if (r && r.message === 'rank_protect') { btn.prop('disabled', false); showVRNotice('مرفوض', false); }
    }, 'json');
});

$(document).off('click.vrActBan').on('click.vrActBan', '.vr_act_ban', function(e){
    e.preventDefault(); e.stopPropagation();
    var btn = $(this), uid = parseInt(btn.closest('.vr_active_mic').attr('data-uid'), 10), slot = parseInt(btn.closest('.vr_active_mic').attr('data-slot'), 10);
    if (!uid) return;
    if(confirm('متأكد؟')) {
        btn.prop('disabled', true);
        $.post('addons/voice_rooms/system/action.php', {vr_action: 'ban_mic', user_id: uid, slot: slot, token: (typeof utk !== 'undefined' ? utk : '')}, function(r){
            if (r && r.code === 1) { showVRNotice('تم الحظر', true); _refreshAdminPanelData(); }
            else if (r && r.message === 'rank_protect') { btn.prop('disabled', false); showVRNotice('مرفوض', false); }
            else { $.post('addons/voice_rooms/system/action.php', {vr_action: 'kick_slot', slot: slot, token: (typeof utk !== 'undefined' ? utk : '')}); _refreshAdminPanelData(); }
        }, 'json');
    }
});

$(document).off('click.vrActUnban').on('click.vrActUnban', '.vr_act_unban', function(e){
    e.preventDefault(); e.stopPropagation();
    var btn = $(this), uid = parseInt(btn.closest('.vr_banned_user').attr('data-uid'), 10);
    if (!uid) return; btn.prop('disabled', true);
    $.post('addons/voice_rooms/system/action.php', {vr_action: 'unban_mic', user_id: uid, token: (typeof utk !== 'undefined' ? utk : '')}, function(r){
        if (r && r.code === 1) { showVRNotice('تم فك الحظر', true); _refreshAdminPanelData(); }
    }, 'json');
});

$(document).off('click.vrReqAllow').on('click.vrReqAllow', '.vr_req_allow', function(e){
    e.preventDefault(); e.stopPropagation();
    var btn = $(this), id = parseInt(btn.closest('.vr_req').attr('data-id'), 10);
    if (!id) return; btn.prop('disabled', true);
    $.post('addons/voice_rooms/system/action.php', {vr_action: 'approve_request', request_id: id, token: (typeof utk !== 'undefined' ? utk : '')}, function(r){
        if (r && r.code === 1) { showVRNotice('تم السماح', true); vrUpdateRequestBadge(); _refreshAdminPanelData(); }
    }, 'json');
});

$(document).off('click.vrReqDeny').on('click.vrReqDeny', '.vr_req_deny', function(e){
    e.preventDefault(); e.stopPropagation();
    var btn = $(this), id = parseInt(btn.closest('.vr_req').attr('data-id'), 10);
    if (!id) return; btn.prop('disabled', true);
    $.post('addons/voice_rooms/system/action.php', {vr_action: 'reject_request', request_id: id, token: (typeof utk !== 'undefined' ? utk : '')}, function(r){
        if (r && r.code === 1) { vrUpdateRequestBadge(); _refreshAdminPanelData(); }
    }, 'json');
});

function vrRenderAdminPanel(reqList, activeList, bannedList, loading) {
    $('#vr_request_panel').remove();
    var h='<div id="vr_request_panel" style="position:fixed;top:62px;right:18px;width:375px;max-width:calc(100vw - 36px);background:#fff;color:#222;z-index:2147483000;border-radius:12px;padding:12px;box-shadow:0 8px 30px rgba(0,0,0,.35);direction:rtl;pointer-events:auto; display:flex; flex-direction:column;">';
    h+='<div style="display:flex;align-items:center;justify-content:space-between;font-size:17px;font-weight:bold;margin-bottom:12px;"><span><i class="fa fa-cog"></i></span><button type="button" id="vr_req_close_top" style="border:0;background:#eee;border-radius:6px;padding:4px 8px;cursor:pointer;font-size:18px;line-height:1;">×</button></div>';
    
    var mutedList = activeList.filter(function(x){return parseInt(x.muted)===1;});
    var tabs = [
        {id: 'requests', name: 'الطلبات', badge: reqList.length},
        {id: 'active', name: 'ع المايك', badge: activeList.length},
        {id: 'muted', name: 'المكتومين', badge: mutedList.length},
        {id: 'banned', name: 'المحظورين', badge: bannedList.length}
    ];
    
    h+='<div style="display:flex; gap:5px; margin-bottom:10px; border-bottom:1px solid #eee; padding-bottom:8px; overflow-x:auto;">';
    tabs.forEach(function(t) {
        var isActive = (vrCurrentAdminTab === t.id);
        var cls = isActive ? 'theme_btn' : ''; 
        var bg = isActive ? '' : '#eee';
        var col = isActive ? '' : '#555';
        h+= '<button type="button" class="vr_tab_btn '+cls+'" data-tab="'+t.id+'" style="flex:1; border:0; border-radius:6px; padding:6px 2px; cursor:pointer; font-size:11px; font-weight:bold; background:'+bg+'; color:'+col+'; white-space:nowrap;">'+t.name+' <span style="background:#e53935;color:#fff;border-radius:10px;padding:1px 4px;font-size:10px;">'+t.badge+'</span></button>';
    });
    h+='</div>';

    h+='<div class="vr_list_container" style="flex:1; max-height:180px; overflow-y:auto; padding-right:5px;">';
    
    if(loading) {
      h+='<div style="text-align:center;color:#777;padding:24px 8px;">...</div>';
    } else {
      h+='<div id="vrtab_requests" class="vr_tab_content" '+(vrCurrentAdminTab==='requests'?'':'style="display:none;"')+'>';
      if(!reqList.length) h+='<div style="text-align:center;color:#777;padding:20px;font-size:13px;">فارغ</div>';
      else reqList.forEach(function(r){
        h+='<div class="vr_req" data-id="'+r.request_id+'" style="display:flex;align-items:center;gap:6px;border-bottom:1px solid #eee;padding:9px 0;">';
        h+='<img src="'+(r.user_avatar||'')+'" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">';
        h+='<div style="flex:1;min-width:0;line-height:1.2;"><b>'+String(r.user_name||'').replace(/[<>]/g,'')+'</b><div style="font-size:11px;color:#777;">'+r.slot+'</div></div>';
        h+='<div style="display:flex;gap:4px;">';
        h+='<button type="button" class="vr_req_allow theme_btn" style="border:0;border-radius:4px;padding:5px 10px;cursor:pointer;font-size:11px;">سماح</button>';
        h+='<button type="button" class="vr_req_deny" style="background:#d32f2f;color:#fff;border:0;border-radius:4px;padding:5px 10px;cursor:pointer;font-size:11px;">رفض</button>';
        h+='</div></div>';
      });
      h+='</div>';

      h+='<div id="vrtab_active" class="vr_tab_content" '+(vrCurrentAdminTab==='active'?'':'style="display:none;"')+'>';
      if(!activeList.length) h+='<div style="text-align:center;color:#777;padding:20px;font-size:13px;">فارغ</div>';
      else activeList.forEach(function(s){
        var isMuted = parseInt(s.muted,10)===1;
        h+='<div class="vr_active_mic" data-slot="'+s.slot+'" data-uid="'+s.user_id+'" style="display:flex;align-items:center;gap:6px;border-bottom:1px solid #eee;padding:9px 0;">';
        h+='<img src="'+(s.user_avatar||'')+'" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">';
        h+='<div style="flex:1;min-width:0;line-height:1.2;"><b>'+String(s.user_name||'').replace(/[<>]/g,'')+'</b><div style="font-size:11px;color:#777;">'+s.slot+'</div></div>';
        h+='<div style="display:flex;gap:4px;">';
        if(vrCanMute) h+='<button type="button" class="vr_act_mute" style="background:'+(isMuted?'#888':'#f39c12')+';color:#fff;border:0;border-radius:4px;padding:5px 8px;cursor:pointer;font-size:11px;">'+(isMuted?'فتح':'كتم')+'</button>';
        if(vrCanKick) h+='<button type="button" class="vr_act_kick" style="background:#e67e22;color:#fff;border:0;border-radius:4px;padding:5px 8px;cursor:pointer;font-size:11px;">طرد</button>';
        if(vrCanBan) h+='<button type="button" class="vr_act_ban" style="background:#d32f2f;color:#fff;border:0;border-radius:4px;padding:5px 8px;cursor:pointer;font-size:11px;">حظر</button>';
        h+='</div></div>';
      });
      h+='</div>';

      h+='<div id="vrtab_muted" class="vr_tab_content" '+(vrCurrentAdminTab==='muted'?'':'style="display:none;"')+'>';
      if(!mutedList.length) h+='<div style="text-align:center;color:#777;padding:20px;font-size:13px;">فارغ</div>';
      else mutedList.forEach(function(s){
        h+='<div class="vr_active_mic" data-slot="'+s.slot+'" data-uid="'+s.user_id+'" style="display:flex;align-items:center;gap:6px;border-bottom:1px solid #eee;padding:9px 0;">';
        h+='<img src="'+(s.user_avatar||'')+'" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">';
        h+='<div style="flex:1;min-width:0;line-height:1.2;"><b>'+String(s.user_name||'').replace(/[<>]/g,'')+'</b><div style="font-size:11px;color:#777;">'+s.slot+'</div></div>';
        h+='<div style="display:flex;gap:4px;">';
        if(vrCanMute) h+='<button type="button" class="vr_act_mute" style="background:#888;color:#fff;border:0;border-radius:4px;padding:5px 8px;cursor:pointer;font-size:11px;">فتح</button>';
        h+='</div></div>';
      });
      h+='</div>';

      h+='<div id="vrtab_banned" class="vr_tab_content" '+(vrCurrentAdminTab==='banned'?'':'style="display:none;"')+'>';
      if(!bannedList.length) h+='<div style="text-align:center;color:#777;padding:20px;font-size:13px;">فارغ</div>';
      else bannedList.forEach(function(b){
        h+='<div class="vr_banned_user" data-uid="'+b.user_id+'" style="display:flex;align-items:center;gap:6px;border-bottom:1px solid #eee;padding:9px 0;">';
        h+='<img src="'+(b.user_avatar||'')+'" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">';
        h+='<div style="flex:1;min-width:0;line-height:1.2;"><b>'+String(b.user_name||'').replace(/[<>]/g,'')+'</b></div>';
        if(vrCanBan) h+='<button type="button" class="vr_act_unban theme_btn" style="border:0;border-radius:4px;padding:5px 10px;cursor:pointer;font-size:11px;">فك</button>';
        h+='</div>';
      });
      h+='</div>';
    }
    
    h+='</div>'; 
    h+='<div style="text-align:center;padding-top:12px;border-top:1px solid #eee;margin-top:10px;"><button type="button" id="vr_req_close" class="theme_btn" style="padding:6px 20px;border:0;border-radius:6px;cursor:pointer;">إغلاق</button></div></div>';
    $('body').append(h);
}

function _refreshAdminPanelData() {
    var tk = (typeof utk !== 'undefined' ? utk : '');
    var p1 = $.post('addons/voice_rooms/system/action.php', {vr_action: 'pending_requests', token: tk}, null, 'json');
    var p2 = $.post('addons/voice_rooms/system/action.php', {vr_action: 'state', token: tk}, null, 'json');
    var p3 = $.post('addons/voice_rooms/system/action.php', {vr_action: 'banned_list', token: tk}, null, 'json');
    
    $.when(p1, p2, p3).done(function(r1, r2, r3) {
        var reqList = (r1[0] && r1[0].code === 1) ? r1[0].data : [];
        var activeList = (r2[0] && r2[0].code === 1) ? r2[0].data.filter(function(s){return s.user_id;}) : [];
        var banList = (r3[0] && r3[0].code === 1) ? r3[0].data : [];
        vrRenderAdminPanel(reqList, activeList, banList, false);
        $('#vr_requests_badge').text(reqList.length).show();
    });
}

function showVRRequests(tab) {
    if (tab) vrCurrentAdminTab = tab;
    vrRenderAdminPanel([], [], [], true);
    _refreshAdminPanelData();
}

$(function(){
'use strict';
if(window.__voiceRoomsGeneration!==vrGlobalGeneration || vrGlobalStopped)return;
var vrClient=null, vrLocalTrack=null, vrJoined=false, vrStarting=false, vrMySlot=0, vrVoluntaryLeave=false, vrSpeakerMuted=false, vrRemoteTracks={}, vrUidMap={}, vrLocalMuted=false, vrStoppingMic=false, vrMissingSlotChecks=0, vrCleanupDone=false, vrConnectTimer=null, vrHeartbeatTimer=null, vrStateTimer=null, vrControlTimer=null, vrPublished=false, vrApprovalHandled=false, vrPageStarted=Math.floor(Date.now()/1000), vrControlStarted=Math.floor(Date.now()/1000), vrLastControlId=0;

function post(action,data,cb){
 if(vrGlobalStopped || window.__voiceRoomsGeneration!==vrGlobalGeneration)return;
 data=data||{}; data.vr_action=action; data.token=(typeof utk!=='undefined'?utk:''); data.cp=(typeof curPage!=='undefined'?curPage:'chat');
 return $.ajax({url:'addons/voice_rooms/system/action.php',type:'POST',data:data,dataType:'json',cache:false,success:cb,error:function(x){}});
}

async function vrStopLocalMic(){
 if(vrStoppingMic)return;
 vrStoppingMic=true;
 var track=vrLocalTrack, client=vrClient;
 try{
   if(track){ try{track.setEnabled(false);}catch(e){} }
   if(client && vrJoined && track && vrPublished){ try{ client.unpublish([track]).catch(function(){}); }catch(e){} }
   if(client && vrJoined){ try{ client.leave().catch(function(){}); }catch(e){} }
 }finally{
   if(track){ try{track.stop();}catch(e){} try{track.close();}catch(e){} }
   try{
     vrRuntime.tracks=(vrRuntime.tracks||[]).filter(function(t){return t!==track;});
     vrRuntime.clients=(vrRuntime.clients||[]).filter(function(c){return c!==client;});
   }catch(e){}
   vrLocalTrack=null; vrLocalMuted=false; vrPublished=false; vrApprovalHandled=false;
   vrJoined=false; vrClient=null; vrRemoteTracks={}; vrUidMap={}; vrStoppingMic=false;
 }
}

function vrHardStopAllLocalAudio(){
  try{ vrRuntimeStopAll(); }catch(e){}
  vrLocalTrack=null; vrPublished=false; vrJoined=false; vrClient=null;
  vrLocalMuted=false; vrApprovalHandled=false; vrRemoteTracks={}; vrUidMap={};
  vrStoppingMic=false;
}

function vrForceLeaveMic(){
 vrVoluntaryLeave=true;
 vrMySlot=0;
 vrHardStopAllLocalAudio();
}

window.__voiceRoomsInstance={
 generation:vrGlobalGeneration,
 stop:function(){
   if(vrCleanupDone)return;
   vrGlobalStopped=true;
   try{if(vrConnectTimer)clearTimeout(vrConnectTimer);}catch(e){}
   try{if(vrHeartbeatTimer)clearInterval(vrHeartbeatTimer);}catch(e){}
   try{if(vrStateTimer)clearInterval(vrStateTimer);}catch(e){}
   try{if(vrControlTimer)clearInterval(vrControlTimer);}catch(e){}
   try{vrHardStopAllLocalAudio();}catch(e){}
 }
};
window.__voiceRoomsGlobalStop=window.__voiceRoomsInstance.stop;

function render(state){
 if(!state)return; var oldMySlot=vrMySlot; vrMySlot=0; vrUidMap={};
 state.forEach(function(s){
  var b=$('#voice_rooms_container .vr_mic_slot[data-slot="'+s.slot+'"]'); if(!b.length)return;
  b.removeClass('vr_occupied vr_mic_active vr_mic_muted vr_is_speaking'); 
  b.find('.vr_mic_name').text(''); 
  b.find('.vr_mic_avatar').hide().attr('src', '');
  
  if(s.user_id){
   vrUidMap[s.user_id] = s.slot; 
   b.addClass('vr_occupied'); 
   b.find('.vr_mic_name').text(s.user_name||'');
   
   if(s.user_avatar) { b.find('.vr_mic_avatar').attr('src', s.user_avatar).show(); }

   if(s.muted){
       b.addClass('vr_mic_muted');
       b.find('i').attr('class','fa fa-microphone-slash');
   } else {
       b.addClass('vr_mic_active');
       b.find('i').attr('class','fa fa-microphone');
   }
   
   if(s.mine){vrMySlot=s.slot;vrLocalMuted=(parseInt(s.muted,10)===1);}
  }
 });
 if(oldMySlot>0 && vrMySlot===0){
   vrMissingSlotChecks++;
   if(vrMissingSlotChecks>=2){ vrMissingSlotChecks=0; vrStopLocalMic(); }
 } else if(vrMySlot>0){
   vrMissingSlotChecks=0;
 }
}

function loadAgora(cb){
 if(typeof AgoraRTC!=='undefined'){cb();return;}
 var sc=document.createElement('script'); sc.src='js/agora/agora.js'+(typeof bbfv!=='undefined'?bbfv:''); sc.onload=cb; document.head.appendChild(sc);
}

function connect(cb){
 if(vrJoined){if(cb)cb(true);return;}
 if(vrStarting){var t=setInterval(function(){if(!vrStarting){clearInterval(t);if(cb)cb(vrJoined);}},50);return;}
 vrStarting=true;
 post('join_channel',{},function(res){
  if(!res||res.code!==1){vrStarting=false;if(cb)cb(false);return;}
  loadAgora(async function(){
   try{
    vrClient=AgoraRTC.createClient({mode:'rtc',codec:'vp8'});
    try{ if(vrRuntime.clients.indexOf(vrClient)<0) vrRuntime.clients.push(vrClient); }catch(e){}
    vrClient.on('user-published',async function(user,mediaType){
        try{
            await vrClient.subscribe(user,mediaType);
            if(mediaType==='audio'){
                vrRemoteTracks[user.uid]=user.audioTrack;
                if(vrSpeakerMuted || vrLocalIgnored[user.uid]) {
                    user.audioTrack.setVolume(0);
                } else {
                    user.audioTrack.play().catch(function(){});
                }
            }
        }catch(e){}
    });
    vrClient.on('user-unpublished',function(user){delete vrRemoteTracks[user.uid];});
    vrClient.on('user-left',function(user){delete vrRemoteTracks[user.uid];});
    await vrClient.join(res.data.appid,res.data.channel,res.data.token,parseInt(res.data.uid,10));
    vrJoined=true; render(res.data.state||[]);
    
    try{
      var existing=vrClient.remoteUsers||[];
      for(var ri=0;ri<existing.length;ri++){
        (async function(u){
            try{
                if(u.hasAudio){
                    await vrClient.subscribe(u,'audio');
                    if(u.audioTrack){
                        vrRemoteTracks[u.uid]=u.audioTrack;
                        if(vrSpeakerMuted || vrLocalIgnored[u.uid]){
                            u.audioTrack.setVolume(0);
                        } else {
                            u.audioTrack.play().catch(function(){});
                        }
                    }
                }
            }catch(e){}
        })(existing[ri]);
      }
    }catch(e){}

    vrClient.enableAudioVolumeIndicator();
    vrClient.on("volume-indicator", function(volumes){
        $('.vr_mic_slot').removeClass('vr_is_speaking'); 
        volumes.forEach(function(vol){
            if(vol.level > 5 && !vrLocalIgnored[vol.uid]){ 
                var slot = vrUidMap[vol.uid];
                if(slot){
                    var mic = $('.vr_mic_slot[data-slot="'+slot+'"]');
                    if(!mic.hasClass('vr_mic_muted')){ 
                        mic.addClass('vr_is_speaking');
                    }
                }
            }
        });
    });
   }catch(e){vrJoined=false;}
   finally{vrStarting=false;if(cb)cb(vrJoined);}
  });
 });
}

function showVRNotice(text,ok){
 var id='vr_notice_box'; $('#'+id).remove();
 $('body').append('<div id="'+id+'" style="position:fixed;top:65px;right:20px;z-index:100001;background:'+(ok?'#19a83b':'#d32f2f')+';color:#fff;padding:10px 16px;border-radius:8px;font-weight:bold;direction:rtl;box-shadow:0 5px 18px rgba(0,0,0,.3);">'+text+'</div>');
 setTimeout(function(){$('#'+id).fadeOut(250,function(){$(this).remove();});},3200);
}

function vrShowMicMenu(slot, isMine, isMuted, userName, userId) {
    $('#vr_action_menu, #vr_action_overlay').remove();
    
    var h = '<div id="vr_action_menu" style="position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;z-index:2147483000;padding:15px;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,0.5);direction:rtl;width:260px;text-align:center;">';
    h += '<div style="font-weight:bold;margin-bottom:15px;font-size:16px;">' + slot + '</div>';
    
    if (isMine) {
        h += '<button class="theme_btn vr_menu_act" data-act="toggle_mute" style="width:100%;margin-bottom:10px;padding:10px;border:0;border-radius:6px;cursor:pointer;font-weight:bold;">' + (isMuted ? 'فتح المايك' : 'كتم المايك') + '</button>';
        h += '<button class="vr_menu_act" data-act="leave_mic" style="width:100%;margin-bottom:10px;padding:10px;border:0;border-radius:6px;background:#d32f2f;color:#fff;cursor:pointer;font-weight:bold;">النزول من المايك</button>';
    } else {
        h += '<div style="margin-bottom:15px;font-size:14px;color:#555;"><b>' + userName + '</b></div>';
        
        var isLocallyIgnored = vrLocalIgnored[userId] === true;
        h += '<button class="theme_btn vr_menu_act" data-act="local_ignore" data-uid="'+userId+'" style="width:100%;margin-bottom:8px;padding:8px;border:0;border-radius:6px;cursor:pointer;font-weight:bold;">' + (isLocallyIgnored ? 'إلغاء التجاهل' : 'تجاهل العضو (كتم شخصي)') + '</button>';

        if (vrCanMute) {
            h += '<button class="theme_btn vr_menu_act" data-act="admin_mute" data-slot="'+slot+'" style="width:100%;margin-bottom:8px;padding:8px;border:0;border-radius:6px;cursor:pointer;font-weight:bold;">' + (isMuted ? 'فتح (إدارة)' : 'كتم (إدارة)') + '</button>';
        }
        if (vrCanKick) {
            h += '<button class="vr_menu_act" data-act="admin_kick" data-slot="'+slot+'" style="width:100%;margin-bottom:8px;padding:8px;border:0;border-radius:6px;background:#e67e22;color:#fff;cursor:pointer;font-weight:bold;">طرد (إدارة)</button>';
        }
        if (vrCanBan) {
            h += '<button class="vr_menu_act" data-act="admin_ban" data-uid="'+userId+'" data-slot="'+slot+'" style="width:100%;margin-bottom:8px;padding:8px;border:0;border-radius:6px;background:#d32f2f;color:#fff;cursor:pointer;font-weight:bold;">حظر (إدارة)</button>';
        }
    }
    
    h += '<button class="vr_menu_close" style="width:100%;padding:8px;border:0;border-radius:6px;background:#eee;color:#333;cursor:pointer;margin-top:5px;font-weight:bold;">إلغاء</button>';
    h += '</div>';
    h += '<div id="vr_action_overlay" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:2147482999;"></div>';
    $('body').append(h);
}

$(document).off('click.vrMenuClose', '#vr_action_overlay, .vr_menu_close').on('click.vrMenuClose', '#vr_action_overlay, .vr_menu_close', function(){
    $('#vr_action_menu, #vr_action_overlay').remove();
});

$(document).off('click.vrMenuAct', '.vr_menu_act').on('click.vrMenuAct', '.vr_menu_act', function(){
    var act = $(this).attr('data-act');
    var slot = $(this).attr('data-slot');
    var uid = $(this).attr('data-uid');
    
    if (act === 'toggle_mute') { toggleMute(); } 
    else if (act === 'leave_mic') {
        vrVoluntaryLeave = true;
        post('leave',{},function(r){
          vrMySlot=0;
          vrHardStopAllLocalAudio();
          if(r&&r.code===1)render(r.data||[]);
          showVRNotice('تم',true);
        });
    } else if (act === 'local_ignore') {
        if (vrLocalIgnored[uid]) {
            delete vrLocalIgnored[uid];
            showVRNotice('تم إلغاء التجاهل', true);
            if (!vrSpeakerMuted && vrRemoteTracks[uid]) {
                vrRemoteTracks[uid].setVolume(100);
                if (!vrRemoteTracks[uid].isPlaying) vrRemoteTracks[uid].play().catch(function(){});
            }
        } else {
            vrLocalIgnored[uid] = true;
            showVRNotice('تم تجاهل العضو', true);
            if (vrRemoteTracks[uid]) vrRemoteTracks[uid].setVolume(0);
        }
    } else if (act === 'admin_mute') {
        post('mute_slot',{slot:slot},function(r){ 
            if(r&&r.code===1) render(r.data||[]); 
            else if(r&&r.message==='rank_protect') showVRNotice('مرفوض', false);
        });
    } else if (act === 'admin_kick') {
        post('kick_slot',{slot:slot},function(r){ 
            if(r&&r.code===1) { render(r.data||[]); showVRNotice('تم', true); }
            else if(r&&r.message==='rank_protect') showVRNotice('مرفوض', false);
        });
    } else if (act === 'admin_ban') {
        if(confirm('متأكد؟')) {
            post('ban_mic',{user_id:uid, slot:slot},function(r){ 
                if(r&&r.code===1) { render(r.data||[]); showVRNotice('تم',true); }
                else if(r&&r.message==='rank_protect') showVRNotice('مرفوض', false);
                else { post('kick_slot',{slot:slot}); showVRNotice('...',true); }
            });
        }
    }
    $('#vr_action_menu, #vr_action_overlay').remove();
});

function sendMicRequest(slot){
 vrVoluntaryLeave=false;
 post('request_mic',{slot:slot},function(r){
  if(!r)return;
  if(r.code===1){
      vrVoluntaryLeave=false;
      showVRNotice('تم الارسال',true);
      try{if(navigator.mediaDevices&&navigator.mediaDevices.getUserMedia){navigator.mediaDevices.getUserMedia({audio:true}).then(function(st){st.getTracks().forEach(function(t){t.stop();});}).catch(function(){});}}catch(e){}
  }
  else if(r.code===2) showVRNotice('قيد الانتظار',true);
  else if(r.message==='occupied') showVRNotice('مشغول',false);
  else if(r.message==='already_on_mic') showVRNotice('موجود',false);
  else if(r.message==='banned_from_mic') showVRNotice('محظور',false);
  else if(r.message==='rank_too_low') showVRNotice('مرفوض',false);
  else showVRNotice('خطأ',false);
 });
}

async function autoApprovedMic(slot){
 if(vrVoluntaryLeave || vrApprovalHandled || vrPublished)return;
 if(!vrMySlot)return;

 vrApprovalHandled=true;
 connect(async function(ok){
  if(!ok){vrApprovalHandled=false;return;}
  try{
   if(!vrLocalTrack){ vrLocalTrack=await AgoraRTC.createMicrophoneAudioTrack(); try{ if(vrRuntime.tracks.indexOf(vrLocalTrack)<0) vrRuntime.tracks.push(vrLocalTrack); }catch(e){} }
   if(!vrPublished){await vrClient.publish([vrLocalTrack]);vrPublished=true;}
   post('state',{},function(res){if(res&&res.code===1)render(res.data||[]);});
   showVRNotice('تم',true);
  }catch(e){
   vrApprovalHandled=false;
  }
 });
}

async function vrEnsureAdminPublisher(){
  if(!vrClient || !vrJoined) throw new Error('error');
  if(vrLocalTrack){
    try{ if(vrLocalTrack.isClosed){ vrLocalTrack=null; } }catch(e){}
  }
  if(!vrLocalTrack){
    vrLocalTrack=await AgoraRTC.createMicrophoneAudioTrack();
    try{ if(vrRuntime.tracks.indexOf(vrLocalTrack)<0) vrRuntime.tracks.push(vrLocalTrack); }catch(e){}
  }
  try{ await vrLocalTrack.setEnabled(true); }catch(e){}
  if(!vrPublished){
    await vrClient.publish(vrLocalTrack);
    vrPublished=true;
  }
}

async function takeSlot(slot){
 vrVoluntaryLeave=false;
 
 if(!vrCanDirect){ sendMicRequest(slot); return; }
 
 if(!vrLocalTrack){
     try {
         vrLocalTrack = await AgoraRTC.createMicrophoneAudioTrack();
         try{ if(vrRuntime.tracks.indexOf(vrLocalTrack)<0) vrRuntime.tracks.push(vrLocalTrack); }catch(e){}
     } catch(e) {
         showVRNotice('يجب تفعيل المايك', false);
         return;
     }
 }

 connect(async function(ok){
  if(!ok){showVRNotice('خطأ', false); return;}
  
  post('join_slot',{slot:slot},async function(res){
   if(!res)return;
   if(res.code===2){render(res.data&&res.data.state||[]);showVRNotice('مشغول', false);return;}
   if(res.code!==1){
       if(res.message==='banned_from_mic') showVRNotice('محظور',false);
       else if(res.message==='not_allowed') showVRNotice('مرفوض',false);
       else showVRNotice('خطأ',false);
       return;
   }
   render(res.data.state||[]);
   try{
    await vrEnsureAdminPublisher();
    post('state',{},function(r){if(r&&r.code===1)render(r.data||[]);});
   }catch(e){
    vrPublished=false;
    try{if(vrLocalTrack){vrLocalTrack.setEnabled(false);vrLocalTrack.stop();vrLocalTrack.close();}}catch(x){}
    vrLocalTrack=null;
    post('leave',{},function(r){render(r.data||[]);});
    showVRNotice('خطأ', false);
   }
  });
 });
}

async function toggleMute(){
 if(!vrLocalTrack||!vrMySlot)return;
 var next=!vrLocalMuted;
 post('mute_state',{muted:next?1:0},async function(res){
   if(!res)return;
   if(res.code===2 && res.message==='admin_muted'){
      vrLocalMuted=true;
      try{ await vrLocalTrack.setEnabled(false); }catch(e){}
      render(res.data||[]);
      showVRNotice('مكتوم',false);
      return;
   }
   if(res.code!==1){ showVRNotice('خطأ',false); return; }
   try{
      await vrLocalTrack.setEnabled(!next);
      vrLocalMuted=next;
      render(res.data||[]);
   }catch(e){}
 });
}

function placeVR(){
 var box=$('#voice_rooms_container'), center=$('#chat_center'); if(!box.length||!center.length)return;
 if(box.parent()[0]!==center[0])center.prepend(box);
 box.css({'position':'absolute','top':'10px','left':'0','right':'0','width':'100%','z-index':'90'}).show();
}

function restoreInput(){
 var input=$('#container_input'), disabled=$('#main_disabled');
 if(input.length&&input.hasClass('hidden')&&(!disabled.length||disabled.hasClass('hidden'))){input.removeClass('hidden');$('#main_load').addClass('hidden');if(typeof adjustHeight==='function')adjustHeight();}
}

vrInjectRoomIcons();
setInterval(vrInjectRoomIcons, 2000);

placeVR(); setTimeout(function(){placeVR();restoreInput();},250); setTimeout(function(){placeVR();restoreInput();},900);
$(window).on('resize',function(){placeVR();if(typeof adjustHeight==='function')adjustHeight();});
$(document).off('click.vr','#vr_toggle').on('click.vr','#vr_toggle',function(e){
    e.preventDefault();e.stopPropagation();
    var b=$('#voice_rooms_container'),i=$(this).find('i');
    b.toggleClass('vr_collapsed');
    if(b.hasClass('vr_collapsed')) {
        i.removeClass('fa-chevron-up').addClass('fa-chevron-down');
        // إخفاء زر الإعدادات والسماعة والمايكات (إخفاء تام)
        $('.vr_mics_wrapper, #vr_speaker, #vr_requests_btn').hide();
    } else {
        i.removeClass('fa-chevron-down').addClass('fa-chevron-up');
        $('.vr_mics_wrapper, #vr_speaker, #vr_requests_btn').show();
    }
});

$(document).off('click.vrMic','#voice_rooms_container .vr_mic_slot').on('click.vrMic','#voice_rooms_container .vr_mic_slot',function(e){
 e.preventDefault();e.stopPropagation();var slot=parseInt($(this).attr('data-slot'),10);
 post('state',{},function(res){if(!res||res.code!==1)return;var state=res.data||[],s=state.find(function(x){return parseInt(x.slot,10)===slot;});render(state);
  if(s&&s.user_id){
      vrShowMicMenu(slot, s.mine, parseInt(s.muted,10)===1, s.user_name, s.user_id);
  } else {
      if(vrCanDirect) takeSlot(slot);
      else sendMicRequest(slot);
  }
 });
});

$(document).off('click.vrSpeaker','#vr_speaker').on('click.vrSpeaker','#vr_speaker',function(e){
  e.preventDefault();e.stopPropagation();
  vrSpeakerMuted=!vrSpeakerMuted;
  
  Object.keys(vrRemoteTracks).forEach(function(k){
      try{
          if(vrSpeakerMuted || vrLocalIgnored[k]) {
              vrRemoteTracks[k].setVolume(0);
          } else {
              vrRemoteTracks[k].setVolume(100);
              if(!vrRemoteTracks[k].isPlaying) vrRemoteTracks[k].play().catch(function(){});
          }
      }catch(e){}
  });
  $(this).toggleClass('vr_muted',vrSpeakerMuted).find('i').toggleClass('fa-volume-up',!vrSpeakerMuted).toggleClass('fa-volume-off',vrSpeakerMuted);
});

post('leave',{},function(){ vrForceLeaveMic(); post('state',{},function(res){if(res&&res.code===1)render(res.data||[]);}); });
if(<?php echo $vr_is_admin_server ? 'true' : 'false'; ?>){ $('#vr_requests_btn').css({'display':'flex','pointer-events':'auto'}); }

window.voiceRoomsCleanup=function(){
 if(vrCleanupDone)return;
 vrCleanupDone=true; vrGlobalStopped=true;
 if(window.__voiceRoomsInstance && window.__voiceRoomsInstance.generation===vrGlobalGeneration){
   try{delete window.__voiceRoomsInstance;}catch(e){}
 }
 try{ if(vrConnectTimer)clearTimeout(vrConnectTimer); }catch(e){}
 try{ if(vrHeartbeatTimer)clearInterval(vrHeartbeatTimer); }catch(e){}
 try{ if(vrStateTimer)clearInterval(vrStateTimer); }catch(e){}
 try{ if(vrControlTimer)clearInterval(vrControlTimer); }catch(e){}
 try{ $(document).off('.vrMic').off('.vr').off('.vrSpeaker').off('.vrRequests').off('.vrTabs').off('.vrPanelStop').off('.vrPanelClose').off('.vrActMute').off('.vrActKick').off('.vrActBan').off('.vrActUnban').off('.vrReqAllow').off('.vrReqDeny').off('.vrMenuClose').off('.vrMenuAct').off('.vrNotify').off('.vrAudioResume'); }catch(e){}
 try{ $(window).off('.vrAudioResume').off('beforeunload'); }catch(e){}
 try{ vrMySlot=0; vrHardStopAllLocalAudio(); }catch(e){}
};

function vrUpdateRequestBadge(){
 if(!<?php echo $vr_is_admin_server ? 'true' : 'false'; ?>)return;
 post('pending_count',{},function(res){
  if(!res||res.code!==1)return;
  var n=(res.data&&typeof res.data.count!=='undefined')?parseInt(res.data.count,10):0;
  if(isNaN(n)||n<0)n=0;
  $('#vr_requests_badge').text(n).show();
 });
}

var vrReqLastOpen=0, vrLastDecisionId=0;
function vrOpenRequestsNow(e){
 var now=Date.now();if(now-vrReqLastOpen<350)return;vrReqLastOpen=now;
 if(e){e.preventDefault();e.stopPropagation();if(e.stopImmediatePropagation)e.stopImmediatePropagation();}
 showVRRequests();
}

var vrReqBtn=document.getElementById('vr_requests_btn');
if(vrReqBtn){
 vrReqBtn.style.pointerEvents='auto';
 vrReqBtn.addEventListener('pointerdown',vrOpenRequestsNow,true);
 vrReqBtn.addEventListener('click',vrOpenRequestsNow,true);
}

$(document).off('click.vrRequests','#vr_requests_btn').on('click.vrRequests','#vr_requests_btn',function(e){vrOpenRequestsNow(e);return false;});
window.voiceRoomsOpenRequests=function(){showVRRequests();};
vrUpdateRequestBadge();
vrConnectTimer=setTimeout(function(){if(!vrCleanupDone)connect(function(){});},700);
vrHeartbeatTimer=setInterval(function(){post('heartbeat',{},function(res){if(res&&res.code===1)render(res.data||[]);});},8000);
vrStateTimer=setInterval(function(){if(vrGlobalStopped || window.__voiceRoomsGeneration!==vrGlobalGeneration)return;post('state',{},function(res){if(res&&res.code===1)render(res.data||[]);});},1000);
vrControlTimer=setInterval(function(){
  if(vrGlobalStopped || window.__voiceRoomsGeneration!==vrGlobalGeneration)return;
  if(<?php echo $vr_is_admin_server ? 'true' : 'false'; ?>){ vrUpdateRequestBadge(); }
  else {
    post('mic_control',{since:vrControlStarted},function(res){
      if(res&&res.code===1){
        var cid=parseInt(res.data&&res.data.control_id||0,10), act=res.data&&res.data.action;
        if(cid && cid!==vrLastControlId){ vrLastControlId=cid; if(act==='kick_mic' || act==='kick_room'){ vrVoluntaryLeave=true; vrMySlot=0; vrHardStopAllLocalAudio(); showVRNotice(act==='kick_room'?'طرد':'تم',false); } else if(act==='mute_mic'){ vrLocalMuted=true; if(vrLocalTrack){ try{vrLocalTrack.setEnabled(false);}catch(e){} } post('mute_state',{muted:1},function(){}); showVRNotice('مكتوم',false); } else if(act==='unmute_mic'){ vrLocalMuted=false; if(vrLocalTrack){ try{vrLocalTrack.setEnabled(true);}catch(e){} } post('mute_state',{muted:0},function(){}); showVRNotice('مفتوح',true); } }
      }
    });
    post('request_status',{since:vrPageStarted},function(res){
      if(res&&res.code===1){ autoApprovedMic(parseInt(res.data.slot,10)); }
      else if(res&&res.code===2){
        var did=parseInt(res.data&&res.data.request_id||0,10);
        if(did && did!==vrLastDecisionId){ vrLastDecisionId=did; showVRNotice('مرفوض',false); }
      }
    });
  }
},1500);

$(document).on('click.vrAudioResume touchstart.vrAudioResume',function(){Object.keys(vrRemoteTracks).forEach(function(k){try{if(!vrSpeakerMuted&&!vrLocalIgnored[k]&&vrRemoteTracks[k]&&!vrRemoteTracks[k].isPlaying)vrRemoteTracks[k].play().catch(function(){});}catch(e){}});});
$(window).on('beforeunload',function(){try{vrHardStopAllLocalAudio(); navigator.sendBeacon('addons/voice_rooms/system/action.php',newSearchParams({vr_action:'leave',token:(typeof utk!=='undefined'?utk:''),cp:(typeof curPage!=='undefined'?curPage:'chat')}));}catch(e){}});

$(document).off('click.vrNotify','.notify_item.vr_mic_request').on('click.vrNotify','.notify_item.vr_mic_request',function(e){
  e.preventDefault(); e.stopPropagation();
  var rid=parseInt($(this).attr('data')||$(this).attr('data-id')||'0',10);
  if(!rid){ return false; }
  if(!<?php echo $vr_is_admin_server ? 'true' : 'false'; ?>){
    post('pending_requests',{},function(res){
      if(res&&res.code===1){ showVRRequests(); }
    });
  } else {
    showVRRequests();
  }
  return false;
});
});
</script>
<?php } } ?>