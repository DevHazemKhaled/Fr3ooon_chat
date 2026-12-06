<?php
$load_addons = 'gradient_login';
require('../../../system/config_addons.php');
if (!boomAllow(100)) { die(); }

$addon_set = addonsDetails('gradient_login');
$addon_status = !empty($addon_set) ? (int)$addon_set['custom1'] : 1;
?>
<?php echo elementTitle('منشئ صفحة الدخول (الاستيراد والتصدير)', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    <div class="page_element">
        
        <!-- التحكم بحالة المحرر المباشر -->
        <div class="setting_element back_box" style="padding: 20px; border-radius: 8px; border: 1px solid var(--border); text-align:center; margin-bottom:15px;">
            <i class="fa fa-magic theme_color" style="font-size:30px; margin-bottom:15px;"></i>
            <h3 style="margin-bottom:10px;">المحرر المباشر (Frontend Builder)</h3>
            <p class="text_small bpad15">عند التفعيل، اذهب لصفحة الدخول وصمم واجهتك، ثم اضغط "تحميل التصميم" لتحفظه كملف على جهازك.</p>
            
            <select id="l_grad_status" class="full_input" style="max-width:300px; margin:0 auto 15px auto;">
                <option value="1" <?php if($addon_status == 1) echo 'selected'; ?>>الوضع الطبيعي (مفعل للجميع)</option>
                <option value="2" <?php if($addon_status == 2) echo 'selected'; ?>>🔴 تفعيل المحرر المباشر</option>
                <option value="0" <?php if($addon_status == 0) echo 'selected'; ?>>معطل تماماً</option>
            </select>
            
            <button onclick="saveBuilderMode();" type="button" class="reg_button ok_btn"><i class="fa fa-save"></i> حفظ الحالة</button>
        </div>

        <!-- رفع ملف التصميم بوضعية الـ File Upload الآمنة -->
        <div class="setting_element back_box" style="padding: 20px; border-radius: 8px; border: 1px solid var(--border); text-align:center; margin-bottom:15px; background:rgba(46, 204, 113, 0.1);">
            <i class="fa fa-file-code-o" style="font-size:30px; color:#2ecc71; margin-bottom:10px;"></i>
            <h3 style="margin-bottom:10px;">رفع التصميم وتطبيقه</h3>
            <p class="text_small bpad15">ارفع ملف الـ JSON الذي قمت بتحميله من الواجهة الأمامية لتطبيقه على الموقع.</p>
            
            <input type="file" id="design_file" style="display:none;" onchange="uploadDesignFileSecure(this);">
            <button onclick="$('#design_file').click();" class="reg_button" style="background:#2ecc71;"><i class="fa fa-upload"></i> اختيار ملف التصميم (JSON)</button>
        </div>

        <!-- رفع الخطوط المخصصة -->
        <div class="setting_element back_box" style="padding: 20px; border-radius: 8px; border: 1px solid var(--border); text-align:center; background:rgba(52, 152, 219, 0.1);">
            <i class="fa fa-font" style="font-size:30px; color:#3498db; margin-bottom:10px;"></i>
            <h3 style="margin-bottom:10px;">رفع خط مخصص للوحة الدخول</h3>
            <p class="text_small bpad15">يدعم الصيغ التالية: TTF, OTF, WOFF, WOFF2</p>
            
            <input type="file" id="font_file" style="display:none;" onchange="uploadFontFile(this);">
            <button onclick="$('#font_file').click();" class="reg_button theme_btn"><i class="fa fa-text-height"></i> اختيار ملف الخط</button>
        </div>

    </div>
    
    <script data-cfasync="false">
    function saveBuilderMode() {
        $.post('addons/gradient_login/system/action.php', {
            save_mode: 1, status: $('#l_grad_status').val(), token: utk
        }, function(res) {
            if($.trim(res) === '1') { callSaved('تم تحديث الحالة!', 1); } else { callSaved('حدث خطأ', 3); }
        });
    }

    // 🚀 الرفع الآمن لتصميم JSON كملف (FormData) لتخطي فلاتر الحماية
    function uploadDesignFileSecure(input) {
        if (!input.files[0]) return;
        var formData = new FormData();
        formData.append('design_file', input.files[0]);
        formData.append('token', utk);
        
        callSaved('جاري رفع التصميم... ⏳', 2);
        
        $.ajax({
            url: 'addons/gradient_login/system/action.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if($.trim(res) === '1') { 
                    callSaved('تم رفع وتطبيق التصميم بنجاح! 🚀', 1); 
                } else { 
                    callSaved('الملف غير صالح أو حدث خطأ أثناء الرفع!', 3); 
                }
                $(input).val(''); // تصفير الحقل
            }
        });
    }

    // رفع ملف الخط
    function uploadFontFile(input) {
        if (!input.files[0]) return;
        var formData = new FormData();
        formData.append('font_file', input.files[0]);
        formData.append('token', utk);
        
        callSaved('جاري رفع الخط... ⏳', 2);
        
        $.ajax({
            url: 'addons/gradient_login/system/action.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if($.trim(res) === '1') { callSaved('تم تطبيق الخط الجديد بنجاح! 🎉', 1); }
                else { callSaved('فشل الرفع! تأكد من أن صيغة الخط صحيحة.', 3); }
                $(input).val('');
            }
        });
    }
    </script>
</div>
