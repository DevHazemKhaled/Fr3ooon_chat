<?php
$load_addons = 'rank_editor';
require('../../../system/config_addons.php');
if (!boomAllow(100)) { die(); }

$ranks = getAllRanksData();
$icons_url = getRankIconsUrl();
?>
<?php echo elementTitle($lang['rank_editor_title'], 'loadLob(\'admin/setting_addons.php\');'); ?>
<div class="page_full" dir="rtl">

    <div class="page_element">
        <div class="setting_element bborder pad10" style="background:var(--chat-bg); border-radius:8px; margin-bottom:15px;">
            <p class="label theme_co bold" style="font-size:14px;"><i class="fa fa-info-circle"></i> تحذير مهم</p>
            <p class="sub_text text_xsmall">
                تغيير رقم الرتبة (القوة) يؤثر على قاعدة البيانات، ويتم تحديث جميع الأعضاء الحاصلين على الرقم القديم تلقائياً للرقم الجديد.
            </p>
        </div>

        <div class="setting_element" style="margin-bottom:15px;">
            <button type="button" onclick="openAddRankModal();" class="reg_button theme_btn" style="width:100%;">
                <i class="fa fa-plus-circle"></i> إضافة رتبة جديدة
            </button>
        </div>

        <div id="rank_editor_listing">
            <?php if (empty($ranks)): ?>
                <div class="empty_zone text_center vpad15">لم يتم العثور على أي رتب في الملف.</div>
            <?php else: ?>
                <?php foreach ($ranks as $r): ?>
                    <div class="admin_room_item bmargin10 pad10 bshadow" style="background:var(--chat-bg); border-radius:8px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                            <span class="bold theme_co" style="display:flex; align-items:center; gap:8px;">
                                <img src="<?php echo $icons_url . htmlspecialchars($r['icon']); ?>"
                                     style="width:28px; height:28px; object-fit:contain;"
                                     onerror="this.style.opacity='0.2'">
                                <span>
                                    <?php echo htmlspecialchars($r['title_display']); ?>
                                    <small style="opacity:0.6;">(القوة: <?php echo (int)$r['rank']; ?>)</small>
                                </span>
                            </span>
                            <div style="display:flex; gap:5px; flex-shrink:0;">
                                <button type="button" onclick="moveRank(<?php echo (int)$r['rank']; ?>, 'up');"
                                        class="button default_btn" style="padding:4px 8px; border-radius:5px;" title="فوق">
                                    <i class="fa fa-arrow-up"></i>
                                </button>
                                <button type="button" onclick="moveRank(<?php echo (int)$r['rank']; ?>, 'down');"
                                        class="button default_btn" style="padding:4px 8px; border-radius:5px;" title="تحت">
                                    <i class="fa fa-arrow-down"></i>
                                </button>
                                <button type="button" onclick="openRankEditModal(<?php echo (int)$r['rank']; ?>);"
                                        class="button default_btn"
                                        style="padding:4px 10px; border-radius:5px; background-color:#3498db; color:#fff;">
                                    <i class="fa fa-edit"></i> تعديل
                                </button>
                                <button type="button" onclick="deleteRank(<?php echo (int)$r['rank']; ?>);"
                                        class="button default_btn"
                                        style="padding:4px 10px; border-radius:5px; background-color:#e74c3c; color:#fff;">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script data-cfasync="false">
    var rankEditorData = <?php echo json_encode($ranks, JSON_UNESCAPED_UNICODE); ?>;
    var rankIconsUrl = '<?php echo $icons_url; ?>';

    // =============== نافذة التعديل ===============
    function openRankEditModal(rankId) {
        var rankData = rankEditorData[rankId];
        if (!rankData) { callSaved('<?php echo $lang['rank_editor_error']; ?>', 3); return; }

        var modalContent = `
            <div class="modal_top">
                <div class="modal_top_empty bold">تعديل الرتبة - القوة الحالية: ${rankId}</div>
                <div class="modal_top_element close_modal"><i class="fa fa-times"></i></div>
            </div>
            <div class="modal_content">

                <div class="setting_element">
                    <p class="label">رقم الرتبة (القوة)</p>
                    <input type="number" id="edit_rank_power" class="full_input" value="${rankId}">
                    <p class="sub_text text_xsmall" style="color:#e67e22;">
                        ⚠️ تغيير هذا الرقم ينقل جميع الأعضاء بهذه الرتبة للرقم الجديد في قاعدة البيانات.
                    </p>
                </div>

                <div class="setting_element">
                    <p class="label">عنوان الرتبة</p>
                    <input type="text" id="edit_rank_title" class="full_input"
                           value="${rankData.title_display.replace(/"/g,'&quot;')}"
                           placeholder="مثال: الملك">
                </div>

                <div class="setting_element">
                    <p class="label">أيقونة الرتبة</p>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <input type="text" id="edit_rank_icon" class="full_input"
                               value="${rankData.icon}" dir="ltr" style="flex:1;">
                        <button type="button" class="reg_button theme_btn" onclick="$('#rank_icon_file').click();" style="white-space:nowrap;">
                            <i class="fa fa-upload"></i> رفع
                        </button>
                    </div>
                    <input type="file" id="rank_icon_file" accept=".svg,.png,.jpg,.jpeg,.gif,.webp" style="display:none;">
                </div>

                <div class="setting_element" style="text-align:center; padding:10px;">
                    <img id="edit_rank_preview" src="${rankIconsUrl}${rankData.icon}"
                         style="width:60px;height:60px;object-fit:contain;"
                         onerror="this.style.opacity='0.2'">
                </div>

                <div id="rank_upload_status" style="display:none; text-align:center; padding:5px; font-size:13px;"></div>
            </div>
            <div class="modal_control">
                <button class="reg_button theme_btn" onclick="saveRankChanges(${rankId});">
                    <i class="fa fa-save"></i> حفظ التعديلات
                </button>
            </div>`;

        showModal(modalContent);

        $('#edit_rank_icon').on('input', function() {
            $('#edit_rank_preview').attr('src', rankIconsUrl + $(this).val());
        });

        $('#rank_icon_file').on('change', function() {
            var file = this.files[0];
            if (!file) return;

            var fd = new FormData();
            fd.append('action', 'upload_icon');
            fd.append('icon_file', file);
            fd.append('token', utk);

            $('#rank_upload_status').show().css('color', '#888').text('جاري رفع الصورة...');

            $.ajax({
                url: 'addons/rank_editor/system/action.php',
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'ok') {
                        $('#edit_rank_icon').val(res.filename);
                        $('#edit_rank_preview').attr('src', rankIconsUrl + res.filename);
                        $('#rank_upload_status').css('color', 'green').text('✅ تم رفع الصورة');
                    } else {
                        $('#rank_upload_status').css('color', 'red').text('❌ ' + (res.message || 'فشل الرفع'));
                    }
                },
                error: function() {
                    $('#rank_upload_status').css('color', 'red').text('❌ خطأ في الاتصال');
                }
            });
        });
    }

    function saveRankChanges(oldRankId) {
        var newPower = parseInt($('#edit_rank_power').val(), 10);
        var title    = $('#edit_rank_title').val().trim();
        var icon     = $('#edit_rank_icon').val().trim();

        if (!newPower || newPower <= 0) { callSaved('رقم الرتبة غير صالح', 3); return; }
        if (!title || !icon) { callSaved('<?php echo $lang['rank_editor_error']; ?>', 3); return; }

        if (oldRankId !== newPower) {
            if (!confirm('أنت على وشك تغيير قوة الرتبة من ' + oldRankId + ' إلى ' + newPower + '.\\nسيتم تحديث جميع الأعضاء في قاعدة البيانات.\\nهل أنت متأكد؟')) {
                return;
            }
        }

        $.post('addons/rank_editor/system/action.php', {
            action: 'update_rank',
            old_rank: oldRankId,
            new_rank: newPower,
            rank_title: title,
            rank_icon: icon,
            token: utk
        }, function(res) {
            if (res.status === 'ok') {
                hideModal();
                callSaved(res.message, 1);
                loadLob('addons/rank_editor/system/config.php');
            } else {
                callSaved(res.message || '<?php echo $lang['rank_editor_error']; ?>', 3);
            }
        }, 'json').fail(function() {
            callSaved('Server error', 3);
        });
    }

    // =============== نافذة الإضافة ===============
    function openAddRankModal() {
        var modalContent = `
            <div class="modal_top">
                <div class="modal_top_empty bold">إضافة رتبة جديدة</div>
                <div class="modal_top_element close_modal"><i class="fa fa-times"></i></div>
            </div>
            <div class="modal_content">
                <div class="setting_element">
                    <p class="label">رقم الرتبة (القوة)</p>
                    <input type="number" id="add_rank_power" class="full_input" placeholder="مثال: 60">
                    <p class="sub_text text_xsmall">يجب أن يكون رقم غير مستخدم. الاقتراح: 60 (بين vip=50 و mod=70)</p>
                </div>

                <div class="setting_element">
                    <p class="label">عنوان الرتبة</p>
                    <input type="text" id="add_rank_title" class="full_input" placeholder="مثال: رتبة ذهبية">
                </div>

                <div class="setting_element">
                    <p class="label">أيقونة الرتبة</p>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <input type="text" id="add_rank_icon" class="full_input" value="user.svg" dir="ltr" style="flex:1;">
                        <button type="button" class="reg_button theme_btn" onclick="$('#add_rank_icon_file').click();" style="white-space:nowrap;">
                            <i class="fa fa-upload"></i> رفع
                        </button>
                    </div>
                    <input type="file" id="add_rank_icon_file" accept=".svg,.png,.jpg,.jpeg,.gif,.webp" style="display:none;">
                </div>

                <div class="setting_element" style="text-align:center; padding:10px;">
                    <img id="add_rank_preview" src="${rankIconsUrl}user.svg"
                         style="width:60px;height:60px;object-fit:contain;">
                </div>

                <div id="rank_add_status" style="display:none; text-align:center; padding:5px; font-size:13px;"></div>
            </div>
            <div class="modal_control">
                <button class="reg_button theme_btn" onclick="submitNewRank();">
                    <i class="fa fa-plus-circle"></i> إضافة الرتبة
                </button>
            </div>`;

        showModal(modalContent);

        $('#add_rank_icon').on('input', function() {
            $('#add_rank_preview').attr('src', rankIconsUrl + $(this).val());
        });

        $('#add_rank_icon_file').on('change', function() {
            var file = this.files[0];
            if (!file) return;

            var fd = new FormData();
            fd.append('action', 'upload_icon');
            fd.append('icon_file', file);
            fd.append('token', utk);

            $('#rank_add_status').show().css('color', '#888').text('جاري رفع الصورة...');

            $.ajax({
                url: 'addons/rank_editor/system/action.php',
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'ok') {
                        $('#add_rank_icon').val(res.filename);
                        $('#add_rank_preview').attr('src', rankIconsUrl + res.filename);
                        $('#rank_add_status').css('color', 'green').text('✅ تم رفع الصورة');
                    } else {
                        $('#rank_add_status').css('color', 'red').text('❌ ' + (res.message || 'فشل الرفع'));
                    }
                }
            });
        });
    }

    function submitNewRank() {
        var power = parseInt($('#add_rank_power').val(), 10);
        var title = $('#add_rank_title').val().trim();
        var icon  = $('#add_rank_icon').val().trim();

        if (!power || power <= 0) { callSaved('رقم الرتبة غير صالح', 3); return; }
        if (!title || !icon) { callSaved('الرجاء إكمال جميع الحقول', 3); return; }

        $.post('addons/rank_editor/system/action.php', {
            action: 'add_rank',
            rank: power,
            rank_title: title,
            rank_icon: icon,
            token: utk
        }, function(res) {
            if (res.status === 'ok') {
                hideModal();
                callSaved(res.message, 1);
                loadLob('addons/rank_editor/system/config.php');
            } else {
                callSaved(res.message || 'حدث خطأ', 3);
            }
        }, 'json').fail(function() {
            callSaved('Server error', 3);
        });
    }

    // =============== حذف رتبة ===============
    function deleteRank(rankId) {
        if (!confirm('هل أنت متأكد من حذف الرتبة (القوة: ' + rankId + ')؟\\nهذا الإجراء لا يمكن التراجع عنه.')) return;

        $.post('addons/rank_editor/system/action.php', {
            action: 'delete_rank',
            rank: rankId,
            token: utk
        }, function(res) {
            if (res.status === 'ok') {
                callSaved(res.message, 1);
                loadLob('addons/rank_editor/system/config.php');
            } else {
                callSaved(res.message || 'حدث خطأ', 3);
            }
        }, 'json');
    }

    // =============== ترتيب ===============
    function moveRank(rankId, direction) {
        $.post('addons/rank_editor/system/action.php', {
            action: 'move_rank',
            rank: rankId,
            direction: direction,
            token: utk
        }, function(res) {
            if (res.status === 'ok') {
                callSaved(res.message, 1);
                loadLob('addons/rank_editor/system/config.php');
            } else {
                callSaved(res.message || 'حدث خطأ', 3);
            }
        }, 'json');
    }
    </script>
</div>