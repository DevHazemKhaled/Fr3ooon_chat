<?php
$load_addons = 'gradient_hf';
require('../../../system/config_addons.php');
if (!boomAllow(100)) { die(); }

$addon_set = addonsDetails('gradient_hf');$addon_status = !empty($addon_set) ? (int)$addon_set['custom1'] : 1;
$target_theme = !empty($addon_set['custom3']) ?$addon_set['custom3'] : 'all';

// القيم الافتراضية للتدرجات
$def = [
    'hc1'=>'#1e5799','hc2'=>'#2989d8','hc3'=>'#207cca','hp1'=>0,'hp2'=>50,'hp3'=>100,
    'fc1'=>'#1e5799','fc2'=>'#2989d8','fc3'=>'#207cca','fp1'=>0,'fp2'=>50,'fp3'=>100,
    'pc1'=>'#1e5799','pc2'=>'#2989d8','pc3'=>'#207cca','pp1'=>0,'pp2'=>50,'pp3'=>100,
    'lc1'=>'#1e5799','lc2'=>'#2989d8','lc3'=>'#207cca','lp1'=>0,'lp2'=>50,'lp3'=>100
];

$d =$def;
if(!empty($addon_set['custom2'])){
    $parsed = json_decode($addon_set['custom2'], true);
    if(is_array($parsed)) {$d = array_merge($def,$parsed); }
}

// سحب أسماء الثيمات المتوفرة في النظام
$themes_dir = '../../../css/themes/';$themes_options = '<option value="all" ' . ($target_theme == 'all' ? 'selected' : '') . '>يعمل مع جميع الثيمات (دائماً)</option>';
if (is_dir($themes_dir)) {
    $scanned = scandir($themes_dir);
    foreach ($scanned as$t) {
        if ($t != '.' &&$t != '..' && is_dir($themes_dir .$t)) {
            $sel = ($target_theme == $t) ? 'selected' : '';$themes_options .= '<option value="'.$t.'" '.$sel.'>ثيم '.$t.'</option>';
        }
    }
}
?>
<?php echo elementTitle('تدرج الهيدر والفوتر والقوائم', 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">
    <div class="page_element">
        
        <div class="setting_element back_box" style="padding: 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 20px;">
            <p class="label">تفعيل الإضافة</p>
            <select id="grad_status" class="full_input" style="margin-bottom: 15px;">
                <option value="1" <?php if($addon_status == 1) echo 'selected'; ?>>مفعل</option>
                <option value="0" <?php if($addon_status == 0) echo 'selected'; ?>>معطل</option>
            </select>

            <p class="label bold theme_co"><i class="fa fa-paint-roller"></i> الثيم المستهدف</p>
            <select id="grad_target_theme" class="full_input">
                <?php echo $themes_options; ?>
            </select>
            <p class="sub_text text_xsmall">اختر الثيم الذي تريد أن يعمل التدرج اللوني عند اختياره فقط.</p>
        </div>

        <!-- 1. تدرج الهيدر -->
        <div class="setting_element back_box" style="padding: 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 20px;">
            <p class="label bold theme_co"><i class="fa fa-arrow-up"></i> تدرج الهيدر (العلوي)</p>
            <div style="margin: 15px 0; border-radius: 8px; padding: 10px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <div id="h_preview" style="width: 100%; height: 50px; border-radius: 5px;"></div>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="hc1" value="<?php echo $d['hc1']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="hp1" min="0" max="100" value="<?php echo $d['hp1']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_hp1" class="bold" style="width:40px; text-align:center;"><?php echo $d['hp1']; ?>%</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="hc2" value="<?php echo $d['hc2']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="hp2" min="0" max="100" value="<?php echo $d['hp2']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_hp2" class="bold" style="width:40px; text-align:center;"><?php echo $d['hp2']; ?>%</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="hc3" value="<?php echo $d['hc3']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="hp3" min="0" max="100" value="<?php echo $d['hp3']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_hp3" class="bold" style="width:40px; text-align:center;"><?php echo $d['hp3']; ?>%</span>
            </div>
        </div>

        <!-- 2. تدرج الفوتر -->
        <div class="setting_element back_box" style="padding: 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 20px;">
            <p class="label bold theme_co"><i class="fa fa-arrow-down"></i> تدرج الفوتر (السفلي)</p>
            <div style="margin: 15px 0; border-radius: 8px; padding: 10px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <div id="f_preview" style="width: 100%; height: 50px; border-radius: 5px;"></div>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="fc1" value="<?php echo $d['fc1']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="fp1" min="0" max="100" value="<?php echo $d['fp1']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_fp1" class="bold" style="width:40px; text-align:center;"><?php echo $d['fp1']; ?>%</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="fc2" value="<?php echo $d['fc2']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="fp2" min="0" max="100" value="<?php echo $d['fp2']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_fp2" class="bold" style="width:40px; text-align:center;"><?php echo $d['fp2']; ?>%</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="fc3" value="<?php echo $d['fc3']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="fp3" min="0" max="100" value="<?php echo $d['fp3']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_fp3" class="bold" style="width:40px; text-align:center;"><?php echo $d['fp3']; ?>%</span>
            </div>
        </div>

        <!-- 3. تدرج شريط الأزرار اليمنى -->
        <div class="setting_element back_box" style="padding: 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 20px;">
            <p class="label bold theme_co"><i class="fa fa-align-right"></i> تدرج حاوية الأزرار اليمنى</p>
            <div style="margin: 15px 0; border-radius: 8px; padding: 10px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <div id="p_preview" style="width: 100%; height: 50px; border-radius: 5px;"></div>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="pc1" value="<?php echo $d['pc1']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="pp1" min="0" max="100" value="<?php echo $d['pp1']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_pp1" class="bold" style="width:40px; text-align:center;"><?php echo $d['pp1']; ?>%</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="pc2" value="<?php echo $d['pc2']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="pp2" min="0" max="100" value="<?php echo $d['pp2']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_pp2" class="bold" style="width:40px; text-align:center;"><?php echo $d['pp2']; ?>%</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="pc3" value="<?php echo $d['pc3']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="pp3" min="0" max="100" value="<?php echo $d['pp3']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_pp3" class="bold" style="width:40px; text-align:center;"><?php echo $d['pp3']; ?>%</span>
            </div>
        </div>

        <!-- 4. تدرج القائمة اليسرى -->
        <div class="setting_element back_box" style="padding: 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 20px;">
            <p class="label bold theme_co"><i class="fa fa-align-left"></i> تدرج القائمة اليسرى</p>
            <div style="margin: 15px 0; border-radius: 8px; padding: 10px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <div id="l_preview" style="width: 100%; height: 50px; border-radius: 5px;"></div>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="lc1" value="<?php echo $d['lc1']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="lp1" min="0" max="100" value="<?php echo $d['lp1']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_lp1" class="bold" style="width:40px; text-align:center;"><?php echo $d['lp1']; ?>%</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="lc2" value="<?php echo $d['lc2']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="lp2" min="0" max="100" value="<?php echo $d['lp2']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_lp2" class="bold" style="width:40px; text-align:center;"><?php echo $d['lp2']; ?>%</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <input type="color" id="lc3" value="<?php echo $d['lc3']; ?>" style="width:40px; height:35px; border:none; cursor:pointer;" oninput="updateGradPreviews();">
                <input type="range" id="lp3" min="0" max="100" value="<?php echo $d['lp3']; ?>" class="full_input" style="flex-grow:1; padding:0; cursor:pointer;" oninput="updateGradPreviews();">
                <span id="val_lp3" class="bold" style="width:40px; text-align:center;"><?php echo $d['lp3']; ?>%</span>
            </div>
        </div>

        <div class="form_control">
            <button onclick="saveHfGradient();" type="button" class="reg_button ok_btn"><i class="fa fa-save"></i> حفظ التدرجات</button>
        </div>
    </div>
    
    <script data-cfasync="false">
    function updateGradPreviews() {
        var hc1 = $('#hc1').val(), hc2 = $('#hc2').val(), hc3 = $('#hc3').val();
        var hp1 = $('#hp1').val(), hp2 = $('#hp2').val(), hp3 = $('#hp3').val();
        $('#val_hp1').text(hp1 + '%'); $('#val_hp2').text(hp2 + '\%'); $('#val_hp3').text(hp3 + '%');
        $('#h_preview').css('background', `linear-gradient(to bottom, ${hc1} ${hp1}%, ${hc2} ${hp2}%, ${hc3} ${hp3}%)`);

        var fc1 = $('#fc1').val(), fc2 = $('#fc2').val(), fc3 = $('#fc3').val();
        var fp1 = $('#fp1').val(), fp2 = $('#fp2').val(), fp3 = $('#fp3').val();
        $('#val_fp1').text(fp1 + '%'); $('#val_fp2').text(fp2 + '\%'); $('#val_fp3').text(fp3 + '%');
        $('#f_preview').css('background', `linear-gradient(to bottom, ${fc1} ${fp1}%, ${fc2} ${fp2}%, ${fc3} ${fp3}%)`);

        var pc1 = $('#pc1').val(), pc2 = $('#pc2').val(), pc3 = $('#pc3').val();
        var pp1 = $('#pp1').val(), pp2 = $('#pp2').val(), pp3 = $('#pp3').val();
        $('#val_pp1').text(pp1 + '%'); $('#val_pp2').text(pp2 + '\%'); $('#val_pp3').text(pp3 + '%');
        $('#p_preview').css('background', `linear-gradient(to bottom, ${pc1} ${pp1}%, ${pc2} ${pp2}%, ${pc3} ${pp3}%)`);

        var lc1 = $('#lc1').val(), lc2 = $('#lc2').val(), lc3 = $('#lc3').val();
        var lp1 = $('#lp1').val(), lp2 = $('#lp2').val(), lp3 = $('#lp3').val();
        $('#val_lp1').text(lp1 + '%'); $('#val_lp2').text(lp2 + '\%'); $('#val_lp3').text(lp3 + '%');
        $('#l_preview').css('background', `linear-gradient(to bottom, ${lc1} ${lp1}%, ${lc2} ${lp2}%, ${lc3} ${lp3}%)`);
    }
    updateGradPreviews();

    function saveHfGradient() {
        $.post('addons/gradient_hf/system/action.php', {
            save_gradient: 1, 
            status: $('#grad_status').val(),
            target_theme: $('#grad_target_theme').val(),
            hc1: $('#hc1').val(), hc2: $('#hc2').val(), hc3: $('#hc3').val(),
            hp1: $('#hp1').val(), hp2: $('#hp2').val(), hp3: $('#hp3').val(),
            fc1: $('#fc1').val(), fc2: $('#fc2').val(), fc3: $('#fc3').val(),
            fp1: $('#fp1').val(), fp2: $('#fp2').val(), fp3: $('#fp3').val(),
            pc1: $('#pc1').val(), pc2: $('#pc2').val(), pc3: $('#pc3').val(),
            pp1: $('#pp1').val(), pp2: $('#pp2').val(), pp3: $('#pp3').val(),
            lc1: $('#lc1').val(), lc2: $('#lc2').val(), lc3: $('#lc3').val(),
            lp1: $('#lp1').val(), lp2: $('#lp2').val(), lp3: $('#lp3').val(),
            token: utk
        }, function(res) {
            if($.trim(res) === '1') { callSaved('تم الحفظ بنجاح!', 1); } 
            else { callSaved('حدث خطأ', 3); }
        });
    }
    </script>
</div>
