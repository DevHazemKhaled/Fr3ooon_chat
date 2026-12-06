<?php
error_reporting(0);
ini_set('display_errors', 0);
$load_addons = 'voice_rooms';
require('../../../system/config_addons.php');
if (!canManageAddons()) { die(); }

global $mysqli;
$mysqli->query("CREATE TABLE IF NOT EXISTS boom_voice_rooms_settings (
    room_id INT NOT NULL,
    enabled TINYINT(1) NOT NULL DEFAULT 1,
    app_id VARCHAR(255) NOT NULL DEFAULT '',
    app_cert VARCHAR(255) NOT NULL DEFAULT '',
    PRIMARY KEY (room_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$rooms_query = $mysqli->query("SELECT room_id, room_name FROM boom_rooms ORDER BY room_id ASC");
$room_settings = array();
$qset = $mysqli->query("SELECT room_id, enabled, app_id, app_cert FROM boom_voice_rooms_settings");
if($qset){ while($r=$qset->fetch_assoc()){ $room_settings[(int)$r['room_id']]=$r; } }

// استخراج رتبة الحظر، طلب المايك، والصعود المباشر
$c5_data = isset($addons['custom5']) ? explode(',', $addons['custom5']) : array(90, 1, 90);
$vr_ban_rank = isset($c5_data[0]) && is_numeric($c5_data[0]) ? (int)$c5_data[0] : 90;
$vr_req_rank = isset($c5_data[1]) && is_numeric($c5_data[1]) ? (int)$c5_data[1] : 1;
$vr_direct_rank = isset($c5_data[2]) && is_numeric($c5_data[2]) ? (int)$c5_data[2] : 90;
?>
<?php echo elementTitle('إعدادات الغرف الصوتية', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
  <div class="page_element">
    <div class="tpad15">
      <div class="setting_element">
        <p class="label">حالة الإضافة العامة</p>
        <select id="set_vr_status" class="full_input">
          <option value="1" <?php if(@$addons['custom1']=='1') echo 'selected'; ?>>تشغيل</option>
          <option value="0" <?php if(@$addons['custom1']=='0') echo 'selected'; ?>>إيقاف</option>
        </select>
      </div>

      <!-- إعدادات الصلاحيات -->
      <div class="setting_element">
        <p class="label">من يمكنه كتم مايك عضو آخر</p>
        <select id="vr_rank_mute" class="full_input">
          <?php echo listRank(isset($addons['custom2']) ? $addons['custom2'] : 90); ?>
        </select>
      </div>

      <div class="setting_element">
        <p class="label">من يمكنه طرد عضو من المايك</p>
        <select id="vr_rank_kick" class="full_input">
          <?php echo listRank(isset($addons['custom3']) ? $addons['custom3'] : 90); ?>
        </select>
      </div>

      <div class="setting_element">
        <p class="label">من يمكنه حظر عضو من المايك</p>
        <select id="vr_rank_ban" class="full_input">
          <?php echo listRank($vr_ban_rank); ?>
        </select>
      </div>
      
      <div class="setting_element" style="background: #f9f9f9; padding: 10px; border-radius: 8px;">
        <p class="label">من يمكنه إرسال طلبات المايك</p>
        <select id="vr_rank_request" class="full_input">
          <?php echo listRank($vr_req_rank); ?>
        </select>
      </div>

      <div class="setting_element" style="background: #e3f2fd; padding: 10px; border-radius: 8px; margin-top: 10px;">
        <p class="label">من يمكنه الصعود المباشر (بدون موافقة الإدارة)</p>
        <select id="vr_rank_direct" class="full_input">
          <?php echo listRank($vr_direct_rank); ?>
        </select>
      </div>
      <!-- نهاية إعدادات الصلاحيات -->

      <div class="page_warning" style="margin:10px 0;">
        <i class="fa fa-info-circle"></i>
        ضع App ID وApp Certificate الخاصين بكل غرفة.
      </div>

      <div id="vr_rooms_settings_list">
      <?php
      if($rooms_query && $rooms_query->num_rows > 0){
        while($room=$rooms_query->fetch_assoc()){
          $rid=(int)$room['room_id'];
          $rs=isset($room_settings[$rid])?$room_settings[$rid]:array('enabled'=>1,'app_id'=>'','app_cert'=>'');
      ?>
        <div class="setting_element vr_room_card" data-room-id="<?php echo $rid; ?>" style="border:1px solid rgba(0,0,0,.12);border-radius:10px;padding:12px;margin-bottom:12px;">
          <div style="font-weight:bold;font-size:16px;margin-bottom:10px;"><i class="fa fa-microphone"></i> <?php echo htmlspecialchars($room['room_name'],ENT_QUOTES,'UTF-8'); ?> <small>(ID: <?php echo $rid; ?>)</small></div>
          <label style="display:block;margin-bottom:8px;cursor:pointer;">
            <input type="checkbox" class="vr_room_enabled" <?php if((int)$rs['enabled']===1) echo 'checked'; ?>> تفعيل المايكات في هذه الغرفة
          </label>
          <input type="text" class="full_input vr_room_app_id" value="<?php echo htmlspecialchars((string)$rs['app_id'],ENT_QUOTES,'UTF-8'); ?>" placeholder="Agora App ID لهذه الغرفة" style="margin-bottom:8px;">
          <input type="text" class="full_input vr_room_app_cert" value="<?php echo htmlspecialchars((string)$rs['app_cert'],ENT_QUOTES,'UTF-8'); ?>" placeholder="Agora App Certificate لهذه الغرفة">
        </div>
      <?php
        }
      } else {
        echo '<div class="page_warning">لم يتم العثور على غرف.</div>';
      }
      ?>
      </div>

      <button onclick="save_vr_settings();" type="button" class="tmargin10 reg_button theme_btn">
        <i class="fa fa-floppy-o"></i> حفظ التعديلات
      </button>
      <div id="vr_save_result" class="tmargin10"></div>
    </div>
  </div>
  <div class="config_section">
    <script>
    save_vr_settings = function(){
      var rows=[];
      $('.vr_room_card').each(function(){
        rows.push({
          room_id: parseInt($(this).attr('data-room-id'),10),
          enabled: $(this).find('.vr_room_enabled').is(':checked') ? 1 : 0,
          app_id: $(this).find('.vr_room_app_id').val() || '',
          app_cert: $(this).find('.vr_room_app_cert').val() || ''
        });
      });
      $.post('addons/voice_rooms/system/action.php', {
        vr_status: $('#set_vr_status').val(),
        vr_mute: $('#vr_rank_mute').val(),
        vr_kick: $('#vr_rank_kick').val(),
        vr_ban: $('#vr_rank_ban').val(),
        vr_request: $('#vr_rank_request').val(),
        vr_direct: $('#vr_rank_direct').val(), /* أضفنا الصعود المباشر */
        vr_app_id: '',
        vr_app_cert: '',
        vr_rooms: 'all',
        vr_room_settings: JSON.stringify(rows)
      }, function(response){
        if(String(response).trim() === '1'){
          callSaved(system.saved, 1);
        } else {
          callSaved(system.error, 3);
        }
      }).fail(function(){ callSaved(system.error, 3); });
    };
    </script>
  </div>
</div>
