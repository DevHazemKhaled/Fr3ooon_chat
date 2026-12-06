# Knowledge Base: اضافة welcome bot

> تعديل اضافة الترحيب

## AI Project Overview

This document is a smart, AI-optimized representation of the project source code.
Generated files are filtered to keep relevant source code while excluding dependencies, generated assets, secrets, caches, logs and unnecessary duplicates.

## Project Directory Tree

```text
├── Project_Knowledge_Base.md.tmp
├── files
│   ├── icon.png
│   └── welcomebot.php
├── language
│   ├── Arabic.php
│   └── English.php
└── system
    ├── action.php
    ├── addons_function.php
    ├── box
    │   ├── add_welcomebot.php
    │   └── edit_welcomebot.php
    ├── config.php
    ├── install.php
    ├── run.php
    ├── template
    │   └── welcomebot_data.php
    └── uninstall.php
```

## Source Code Files

### File: `files/welcomebot.php`

```php
<script data-cfasync="false">
function triggerWelcomeBot() {
    // إرسال طلب صامت لملف البوت
    $.post('addons/welcomebot/system/run.php', { welcome_check: 1, token: utk });
}

$(document).ready(function(){
    // التشغيل عند تحديث الصفحة إذا كان العضو داخل الغرفة فعلياً
    triggerWelcomeBot();
});

// الاستماع لطلبات الأجاكس في الشات لالتقاط لحظة دخول غرفة جديدة
$(document).ajaxSuccess(function(event, xhr, settings) {
    if (settings.data && typeof settings.data === 'string') {
        // إذا كان الطلب هو دخول غرفة عادية، أو غرفة برقم سري، أو إنشاء غرفة جديدة
        if (settings.data.includes('acu_join_room') || settings.data.includes('acu_join_proom') || settings.data.includes('user_add_room')) {
            // ننتظر ثانيتين حتى يكتمل الدخول ثم نشغل البوت
            setTimeout(triggerWelcomeBot, 2000);
        }
    }
});
</script>

```

### File: `language/Arabic.php`

```php
<?php
// ملف اللغة الإجباري لمنع خطأ 500
?>

```

### File: `language/English.php`

```php
<?php
// ملف اللغة الإجباري لمنع خطأ 500
?>

```

### File: `system/action.php`

```php
<?php
error_reporting(0);
ini_set('display_errors', 0);

$load_addons = 'welcomebot';
require('../../../system/config_addons.php');

if(!canManageAddons()){
    die();
}

if(isset($_POST['wb_status'])){
    $status = $mysqli->real_escape_string($_POST['wb_status']);
    $botid = $mysqli->real_escape_string($_POST['wb_botid']);
    $target = $mysqli->real_escape_string($_POST['wb_target']);
    $msg_guest = $mysqli->real_escape_string($_POST['wb_msg_guest']);
    $msg_member = $mysqli->real_escape_string($_POST['wb_msg_member']);
    $reg = $mysqli->real_escape_string($_POST['wb_reg']);
    $color = $mysqli->real_escape_string($_POST['wb_color']);
    $size = $mysqli->real_escape_string($_POST['wb_size']);
    $font = $mysqli->real_escape_string($_POST['wb_font']);
    
    // الحفظ في قاعدة البيانات
    $mysqli->query("UPDATE boom_addons SET 
        custom1 = '$status', 
        custom2 = '$botid', 
        custom3 = '$msg_guest', 
        custom4 = '$target', 
        custom5 = '$reg',
        custom6 = '$msg_member',
        custom7 = '$color',
        custom8 = '$size',
        custom9 = '$font' 
        WHERE addons = '$load_addons'");
    
    echo 1;
    die();
}
?>

```

### File: `system/addons_function.php`

```php
<?php
function welcomebotData(){
	global $mysqli;
	$list = '';
	$get_data = $mysqli->query("SELECT * FROM boom_welcomebot WHERE welcomebot_id > 0 LIMIT 500");
	if($get_data->num_rows > 0){
		while($welcomebot = $get_data->fetch_assoc()){
			$list .= boomTemplate('../addons/welcomebot/system/template/welcomebot_data', $welcomebot);
		}
	}
	return $list;
}
function welcomebotEscape($t){
	global $mysqli;
	$t = addslashes($t);
	return $mysqli->real_escape_string(trim($t));
}
?>

```

### File: `system/box/add_welcomebot.php`

```php
<?php
$load_addons = 'welcomebot';
require_once('../../../../system/config_addons.php');
if(!boomAllow($cody['can_manage_addons'])){ die(); }
?>
<div class="pad_box" dir="rtl">
	<div class="boom_form">
		<div class="setting_element ">
			<p class="label">عنوان الرسالة (للتنظيم)</p>
			<input id="welcomebot_title" class="full_input" type="text"/>
		</div>
		<div class="setting_element ">
			<p class="label">محتوى رسالة الترحيب</p>
			<textarea id="welcomebot_content" class="full_textarea large_textarea" type="text"></textarea>
		</div>
	</div>
	<button onclick="addWelcomebotData();" type="button" class="reg_button theme_btn"><i class="fa fa-plus"></i> إضافة</button>
</div>

```

### File: `system/box/edit_welcomebot.php`

```php
<?php
$load_addons = 'welcomebot';
require_once('../../../../system/config_addons.php');
if(!boomAllow($cody['can_manage_addons'])){ die(); }
if(!isset($_POST['edit_welcomebot'])){ die(); }

$id = escape($_POST['edit_welcomebot']);
$get_data = $mysqli->query("SELECT * FROM boom_welcomebot WHERE welcomebot_id = '$id'");
if($get_data->num_rows > 0){ $welcomebot = $get_data->fetch_assoc(); } else { die(); }
?>
<div class="pad_box" dir="rtl">
	<div class="boom_form">
		<div class="setting_element ">
			<p class="label">عنوان الرسالة</p>
			<input id="welcomebot_title" class="full_input" type="text" value="<?php echo $welcomebot['welcomebot_title']; ?>"/>
		</div>
		<div class="setting_element ">
			<p class="label">محتوى رسالة الترحيب</p>
			<textarea id="welcomebot_content" class="full_textarea large_textarea" type="text"><?php echo stripslashes($welcomebot['welcomebot_content']); ?></textarea>
		</div>
	</div>
	<button onclick="changeWelcomebot(<?php echo $welcomebot['welcomebot_id']; ?>);" type="button" class="reg_button theme_btn"><i class="fa fa-save"></i> حفظ التعديلات</button>
</div>

```

### File: `system/config.php`

```php
<?php
error_reporting(0);
ini_set('display_errors', 0);

$load_addons = 'welcomebot';
require('../../../system/config_addons.php');

if (!canManageAddons()) {
    die();
}
?>
<?php echo elementTitle(@$addons['addons'], 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    <div>
        <div class="tab_menu">
            <ul>
                <li class="tab_menu_item tab_selected" data="wb" data-z="wb_settings">إعدادات البوت</li>
            </ul>
        </div>
    </div>
    <div class="page_element">
        <div class="tpad15">
            <div id="wb">
                <div id="wb_settings" class="tab_zone">
                    
                    <div class="setting_element">
                        <p class="label">حالة البوت (تشغيل / إيقاف)</p>
                        <select id="set_welcomebot_status">
                            <option value="1" <?php if (@$addons['custom1'] == '1') echo 'selected'; ?>>تشغيل</option>
                            <option value="0" <?php if (@$addons['custom1'] == '0') echo 'selected'; ?>>إيقاف</option>
                        </select>
                    </div>
                    
                    <div class="setting_element">
                        <p class="label">المستهدفون بالرسالة</p>
                        <select id="set_welcomebot_target">
                            <option value="0" <?php if (@$addons['custom4'] == '0') echo 'selected'; ?>>الجميع (الزوار والأعضاء)</option>
                            <option value="1" <?php if (@$addons['custom4'] == '1') echo 'selected'; ?>>الأعضاء فقط</option>
                            <option value="2" <?php if (@$addons['custom4'] == '2') echo 'selected'; ?>>الزوار فقط</option>
                        </select>
                    </div>

                    <div class="setting_element">
                        <p class="label">رقم ID الخاص بالبوت</p>
                        <input id="set_welcomebot_botid" type="number" class="full_input" value="<?php echo @$addons['custom2']; ?>">
                    </div>
                    
                    <hr>
                    <!-- رسائل الترحيب المنفصلة -->
                    <div class="setting_element">
                        <p class="label">رسالة الزوار (اكتب <b>%user%</b> ليقوم البوت بذكر اسم الزائر)</p>
                        <textarea id="set_wb_msg_guest" class="full_textarea large_textarea"><?php echo @$addons['custom3']; ?></textarea>
                    </div>

                    <div class="setting_element">
                        <p class="label">رسالة الأعضاء المسجلين (اكتب <b>%user%</b> لذكر اسم العضو)</p>
                        <textarea id="set_wb_msg_member" class="full_textarea large_textarea"><?php echo @$addons['custom6']; ?></textarea>
                    </div>

                    <div class="setting_element">
                        <p class="label">كلمة فتح لوحة التسجيل (تظهر للزوار فقط أسفل الرسالة)</p>
                        <input id="set_welcomebot_reg" type="text" class="full_input" value="<?php echo @$addons['custom5']; ?>" placeholder="مثال: اضغط هنا لتسجيل حساب جديد">
                    </div>
                    
                    <hr>
                    <!-- تنسيقات الخطوط -->
                    <div class="setting_element">
                        <p class="label">لون خط الرسالة</p>
                        <input id="set_wb_color" type="color" class="full_input" style="height:40px; cursor:pointer;" value="<?php echo (!empty(@$addons['custom7'])) ? @$addons['custom7'] : '#000000'; ?>">
                    </div>

                    <div class="setting_element">
                        <p class="label">حجم الخط</p>
                        <select id="set_wb_size">
                            <option value="12" <?php if(@$addons['custom8'] == '12') echo 'selected'; ?>>12px</option>
                            <option value="14" <?php if(@$addons['custom8'] == '14') echo 'selected'; ?>>14px</option>
                            <option value="16" <?php if(@$addons['custom8'] == '16' || empty(@$addons['custom8'])) echo 'selected'; ?>>16px (افتراضي)</option>
                            <option value="18" <?php if(@$addons['custom8'] == '18') echo 'selected'; ?>>18px</option>
                            <option value="20" <?php if(@$addons['custom8'] == '20') echo 'selected'; ?>>20px</option>
                            <option value="24" <?php if(@$addons['custom8'] == '24') echo 'selected'; ?>>24px</option>
                        </select>
                    </div>

                    <div class="setting_element">
                        <p class="label">نوع الخط (من Google Fonts)</p>
                        <select id="set_wb_font">
                            <option value="Cairo" <?php if(@$addons['custom9'] == 'Cairo') echo 'selected'; ?>>Cairo (كايرو)</option>
                            <option value="Tajawal" <?php if(@$addons['custom9'] == 'Tajawal') echo 'selected'; ?>>Tajawal (تجول)</option>
                            <option value="Almarai" <?php if(@$addons['custom9'] == 'Almarai') echo 'selected'; ?>>Almarai (المراعي)</option>
                            <option value="Changa" <?php if(@$addons['custom9'] == 'Changa') echo 'selected'; ?>>Changa (تشانجا)</option>
                            <option value="Lemonada" <?php if(@$addons['custom9'] == 'Lemonada') echo 'selected'; ?>>Lemonada (ليموناضة)</option>
                        </select>
                    </div>

                    <button onclick="save_welcomebot();" type="button" class="tmargin10 reg_button theme_btn"><i class="fa fa-floppy-o"></i> حفظ التعديلات</button>
                </div>
            </div>
        </div>
        <div class="config_section">
            <script data-cfasync="false" type="text/javascript">
                save_welcomebot = function() {
                    $.post('addons/welcomebot/system/action.php', {
                        wb_status: $('#set_welcomebot_status').val(),
                        wb_target: $('#set_welcomebot_target').val(),
                        wb_botid: $('#set_welcomebot_botid').val(),
                        wb_msg_guest: $('#set_wb_msg_guest').val(),
                        wb_msg_member: $('#set_wb_msg_member').val(),
                        wb_reg: $('#set_welcomebot_reg').val(),
                        wb_color: $('#set_wb_color').val(),
                        wb_size: $('#set_wb_size').val(),
                        wb_font: $('#set_wb_font').val()
                    }, function(response) {
                        callSaved(system.saved, 1);
                    }); 
                }
            </script>
        </div>
    </div>
</div>

```

### File: `system/install.php`

```php
<?php
error_reporting(0);
if(!defined('BOOM')){
    die();
}

$ad = array(
    'name' => 'welcomebot',
    'addons_access' => 100,
    'custom1' => '1',
    'custom2' => '160',
    'custom3' => 'أهلاً وسهلاً بك في الدردشة! نورتنا 🌹',
    'custom4' => '0'
);
?>

```

### File: `system/run.php`

```php
<?php
require('../../../system/config_session.php');

if(!isset($_POST['welcome_check'])){ die(); }
if(!boomLogged() || $data['user_roomid'] == 0){ die(); }

$get_wb_addon = $mysqli->query("SELECT * FROM boom_addons WHERE addons = 'welcomebot' LIMIT 1");

if($get_wb_addon && $get_wb_addon->num_rows > 0){
    $wb_setting = $get_wb_addon->fetch_assoc();
    
    if($wb_setting['custom1'] == '1'){ 
        
        $allow_send = false;
        $target_type = $wb_setting['custom4']; 
        
        if($target_type == '0'){ 
            $allow_send = true; 
        } else if ($target_type == '1' && $data['user_rank'] > 0){ 
            $allow_send = true; 
        } else if ($target_type == '2' && $data['user_rank'] == 0){ 
            $allow_send = true; 
        }
        
        if($allow_send){
            $sess_name = 'bot_welcome_' . $data['user_id'];
            
            if(!isset($_SESSION[$sess_name])){
                $_SESSION[$sess_name] = true;
                
                $bot_id = $wb_setting['custom2']; 
                $target_id = $data['user_id']; 
                $reg_word = $wb_setting['custom5']; 
                
                // تحديد الرسالة حسب الرتبة
                if($data['user_rank'] == 0){
                    $raw_msg = $wb_setting['custom3'];
                } else {
                    $raw_msg = $wb_setting['custom6'];
                }
                
                if(empty($raw_msg) || $raw_msg == '0'){
                    $raw_msg = 'أهلاً وسهلاً بك في الدردشة! نورتنا 🌹';
                }
                
                // استبدال الاسم
                $raw_msg = str_replace('%user%', $data['user_name'], $raw_msg);
                
                // جلب التنسيقات
                $color = !empty($wb_setting['custom7']) ? $wb_setting['custom7'] : '';
                $font = !empty($wb_setting['custom9']) ? $wb_setting['custom9'] : 'Cairo';
                $size = !empty($wb_setting['custom8']) ? $wb_setting['custom8'] : '16';
                
                $font_size = 4;
                if($size == '12') $font_size = 2;
                if($size == '14') $font_size = 3;
                if($size == '16') $font_size = 4;
                if($size == '18') $font_size = 5;
                if($size == '20') $font_size = 6;
                if($size == '24') $font_size = 7;
                
                // فتح وسم الخط الشامل (يغلف الرسالة وزر التسجيل معاً)
                // تم وضع sans-serif كداعم أساسي في حال لم يكن خط جوجل مثبتاً في الشات
                $bot_msg = "<font size=\"{$font_size}\" face=\"{$font}, Arial, sans-serif\"";
                if(!empty($color) && $color != '#000000'){
                    $bot_msg .= " color=\"{$color}\"";
                }
                $bot_msg .= ">";
                
                // وضع الرسالة
                $bot_msg .= $raw_msg;
                
                // إضافة زر التسجيل (بدون كلاس theme_color لكي يكتسب لون الخط المخصص)
                if(!empty($reg_word) && $data['user_rank'] == 0){
                    $bot_msg .= '<br><br><span class="boom_request" data-boom="system/box/guest_register.php" style="cursor:pointer; font-weight:bold; text-decoration:underline;">' . $reg_word . '</span>';
                }
                
                // إغلاق الوسم ليشمل الزر
                $bot_msg .= "</font>";
                
                botPostPrivate($bot_id, $target_id, $bot_msg);
                
                if(function_exists('redisUpdatePrivate')){
                    redisUpdatePrivate($target_id);
                }
            }
        }
    }
}
echo 1;
?>

```

### File: `system/template/welcomebot_data.php`

```php
<div class="sub_list_item welcomebot<?php echo $boom['welcomebot_id']; ?>" dir="rtl">
	<div class="sub_list_content hpad5">
		<?php echo $boom['welcomebot_title']; ?>
	</div>
	<div onclick="editWelcomebot(<?php echo $boom['welcomebot_id']; ?>);" class="sub_list_option">
		<i class="fa fa-edit"></i>
	</div>
	<div onclick="deleteWelcomebot(<?php echo $boom['welcomebot_id']; ?>);" class="sub_list_option">
		<i class="fa fa-times"></i>
	</div>
</div>

```

### File: `system/uninstall.php`

```php
<?php
if(!defined('BOOM')){
	die();
}
$mysqli->query("DROP TABLE IF EXISTS `boom_welcomebot`");
?>

```


---

## Generation Statistics

- Files included: 12
- Files skipped by smart filter: 0
- Source bytes included: 16.53 KB
