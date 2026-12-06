<?php
ini_set('max_execution_time', 300); 
ini_set('memory_limit', '256M'); 

$allowed_extensions = ['php', 'css', 'js', 'html', 'txt', 'json', 'zip', 'jpg', 'png'];
$exclude_dirs = ['images', 'uploads', 'cache', 'vendor', 'logs', 'default_images']; 
$message = '';

// ---------------------------------------------------------
// 🛡️ نظام حماية المسارات وإدارة المجلد الحالي
// ---------------------------------------------------------
$base_dir = realpath('./'); // المسار الجذري للسكربت
$req_dir = isset($_GET['dir']) ? trim($_GET['dir']) : '';
$current_dir = realpath($base_dir . '/' . $req_dir);

// منع محاولات اختراق المسارات (Directory Traversal)
if ($current_dir === false || strpos($current_dir, $base_dir) !== 0) {
    $current_dir = $base_dir;
}

$rel_dir = substr($current_dir, strlen($base_dir));
if (empty($rel_dir)) $rel_dir = '/';
else $rel_dir = str_replace('\\', '/', $rel_dir);

// ---------------------------------------------------------
// ⚙️ معالجة العمليات (حفظ، إنشاء، حذف، رفع، إعادة تسمية)
// ---------------------------------------------------------

// 1. حفظ التعديلات على الملفات
if (isset($_POST['save_file']) && isset($_POST['file_path']) && isset($_POST['file_content'])) {
    $file_path = $_POST['file_path'];
    $new_content = $_POST['file_content'];
    
    if (realpath($file_path) && strpos(realpath($file_path), $base_dir) === 0) {
        if (is_writable($file_path)) {
            file_put_contents($file_path, $new_content);
            $message = "<div class='success'>✅ تم حفظ التعديلات بنجاح في الملف: <strong>" . htmlspecialchars(basename($file_path)) . "</strong></div>";
        } else {
            $message = "<div class='error'>❌ عذراً، لا توجد صلاحية للكتابة على هذا الملف. (تأكد من الـ Permissions)</div>";
        }
    }
}

// 2. إنشاء ملف أو مجلد جديد
if (isset($_POST['create_item'])) {
    $item_name = trim($_POST['new_item_name']);
    $item_type = $_POST['item_type'];
    
    // تنظيف الاسم للحماية
    $item_name = basename($item_name); 
    
    if (!empty($item_name)) {
        $new_path = $current_dir . '/' . $item_name;
        if (!file_exists($new_path)) {
            if ($item_type === 'file') {
                file_put_contents($new_path, "<!-- ملف جديد: $item_name -->\n");
                $message = "<div class='success'>✅ تم إنشاء الملف: $item_name</div>";
            } else {
                mkdir($new_path, 0755);
                $message = "<div class='success'>✅ تم إنشاء المجلد: $item_name</div>";
            }
        } else {
            $message = "<div class='error'>❌ الاسم موجود مسبقاً في هذا المجلد!</div>";
        }
    }
}

// 3. حذف ملف أو مجلد
if (isset($_POST['delete_item'])) {
    $target_delete = $_POST['target_path'];
    if (realpath($target_delete) && strpos(realpath($target_delete), $base_dir) === 0) {
        if (is_file($target_delete)) {
            unlink($target_delete);
            $message = "<div class='success'>🗑️ تم حذف الملف بنجاح.</div>";
        } elseif (is_dir($target_delete)) {
            function deleteDir($dirPath) {
                if (!is_dir($dirPath)) return;
                $files = glob($dirPath . '*', GLOB_MARK);
                foreach ($files as $file) {
                    if (is_dir($file)) deleteDir($file);
                    else unlink($file);
                }
                rmdir($dirPath);
            }
            deleteDir($target_delete);
            $message = "<div class='success'>🗑️ تم حذف المجلد بنجاح.</div>";
        }
    }
}

// 4. رفع ملف جديد
if (isset($_POST['upload_file']) && isset($_FILES['file_to_upload'])) {
    $file = $_FILES['file_to_upload'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $target_file = $current_dir . '/' . basename($file['name']);
        if (!file_exists($target_file)) {
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $message = "<div class='success'>📤 تم رفع الملف بنجاح: " . htmlspecialchars(basename($file['name'])) . "</div>";
            } else {
                $message = "<div class='error'>❌ حدث خطأ أثناء نقل الملف المرفوع.</div>";
            }
        } else {
            $message = "<div class='error'>❌ يوجد ملف بنفس الاسم بالفعل!</div>";
        }
    } else {
        $message = "<div class='error'>❌ فشل الرفع، كود الخطأ: " . $file['error'] . "</div>";
    }
}

// 5. إعادة تسمية ملف أو مجلد
if (isset($_POST['rename_item']) && isset($_POST['old_path']) && isset($_POST['new_name'])) {
    $old_path = $_POST['old_path'];
    // حماية: نأخذ فقط اسم الملف بدون مسارات لمنع الخروج من المجلد
    $new_name = basename(trim($_POST['new_name'])); 
    
    if (realpath($old_path) && strpos(realpath($old_path), $base_dir) === 0) {
        if (!empty($new_name)) {
            $new_path = dirname($old_path) . '/' . $new_name;
            if (!file_exists($new_path)) {
                if (rename($old_path, $new_path)) {
                    $message = "<div class='success'>✏️ تم تغيير الاسم بنجاح إلى: $new_name</div>";
                } else {
                    $message = "<div class='error'>❌ حدث خطأ أثناء تغيير الاسم. (تحقق من الصلاحيات)</div>";
                }
            } else {
                $message = "<div class='error'>❌ يوجد ملف أو مجلد بنفس الاسم الجديد!</div>";
            }
        }
    }
}

// ---------------------------------------------------------
// 🔎 نظام البحث المتقدم
// ---------------------------------------------------------
$search_term = isset($_POST['search_term']) ? trim($_POST['search_term']) : '';
$file_search = isset($_POST['file_search']) ? trim($_POST['file_search']) : '';
$results = [];

if (!empty($search_term) || !empty($file_search)) {
    try {
        $dir_iterator = new RecursiveDirectoryIterator($base_dir, RecursiveDirectoryIterator::SKIP_DOTS);
        $iterator = new RecursiveIteratorIterator($dir_iterator, RecursiveIteratorIterator::SELF_FIRST);

        foreach ($iterator as $file) {
            $skip = false;
            foreach ($exclude_dirs as $ex_dir) {
                if (strpos($file->getPathname(), DIRECTORY_SEPARATOR . $ex_dir . DIRECTORY_SEPARATOR) !== false || strpos($file->getPathname(), './' . $ex_dir . '/') !== false) {
                    $skip = true; break;
                }
            }
            if ($skip) continue;

            if ($file->isFile()) {
                $ext = strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION));
                if (in_array($ext, $allowed_extensions)) {
                    $filename_matches = true;
                    if (!empty($file_search) && stripos($file->getFilename(), $file_search) === false) {
                        $filename_matches = false;
                    }

                    if ($filename_matches) {
                        $content_matches = [];
                        $content_matches_flag = true;

                        if (!empty($search_term)) {
                            $content_matches_flag = false;
                            $handle = @fopen($file->getPathname(), "r");
                            if ($handle) {
                                $line_num = 1;
                                while (($line = fgets($handle)) !== false) {
                                    if (stripos($line, $search_term) !== false) {
                                        $content_matches[] = ['line' => $line_num, 'text' => htmlspecialchars(trim($line))];
                                        $content_matches_flag = true;
                                    }
                                    $line_num++;
                                }
                                fclose($handle);
                            }
                        }
                        if ($content_matches_flag) {
                            $results[$file->getPathname()] = $content_matches;
                        }
                    }
                }
            }
        }
    } catch (Exception $e) {}
}

// ---------------------------------------------------------
// 📁 جلب محتويات المجلد الحالي للعرض
// ---------------------------------------------------------
$scanned_items = scandir($current_dir);
$folders_list = [];
$files_list = [];
foreach ($scanned_items as $item) {
    if ($item === '.') continue;
    if ($item === '..' && $current_dir === $base_dir) continue;
    if (is_dir($current_dir . '/' . $item)) $folders_list[] = $item;
    else $files_list[] = $item;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدير الملفات والبحث | سكرات الموت</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #ecf0f1; padding: 10px; color: #333; margin: 0; }
        .container { max-width: 1050px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 30px; }
        h2 { text-align: center; color: #2c3e50; font-size: 22px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        
        .success { background: #d4efdf; border: 1px solid #27ae60; padding: 10px; text-align: center; border-radius: 5px; color: #27ae60; margin-bottom: 15px; font-weight: bold; }
        .error { background: #f2d7d5; border: 1px solid #c0392b; padding: 10px; text-align: center; border-radius: 5px; color: #c0392b; margin-bottom: 15px; font-weight: bold; }
        
        .search-container { display: flex; gap: 10px; margin-bottom: 10px; flex-wrap: wrap; }
        input[type="text"] { flex: 1; min-width: 200px; padding: 12px; border: 1px solid #bdc3c7; border-radius: 5px; font-size: 15px; text-align: center; }
        button.action-btn { padding: 10px 15px; background: #3498db; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 15px; font-weight: bold; transition: 0.3s; }
        button.action-btn:hover { background: #2980b9; }
        
        /* أزرار الجدول */
        .btn-actions-group { display: flex; gap: 5px; justify-content: flex-end; }
        button.btn-danger { background: #e74c3c; padding: 6px 12px; font-size: 12px; border-radius: 3px; }
        button.btn-danger:hover { background: #c0392b; }
        button.btn-warning { background: #f39c12; padding: 6px 12px; font-size: 12px; border-radius: 3px; }
        button.btn-warning:hover { background: #d68910; }
        
        /* مربعات الإجراءات العلوية */
        .path-bar { background: #34495e; color: #fff; padding: 10px 15px; border-radius: 5px; margin-bottom: 15px; font-weight: bold; direction: ltr; text-align: left; }
        .top-actions { display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 15px; }
        .action-box { flex: 1; min-width: 300px; background: #f9f9f9; padding: 15px; border-radius: 5px; border: 1px solid #ddd; display: flex; gap: 10px; align-items: center; }
        
        /* الجدول */
        .file-manager { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .file-manager th { background: #ecf0f1; padding: 12px; text-align: right; border-bottom: 2px solid #bdc3c7; }
        .file-manager td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .file-manager tr:hover { background: #fdfefe; }
        .item-link { color: #2c3e50; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px; }
        .item-link:hover { color: #3498db; }
        
        /* المحرر */
        .result-box { margin-top: 20px; border-top: 2px solid #eee; padding-top: 20px; }
        .item { background: #fdfefe; border: 1px solid #dcdcdc; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
        .code-line { background: #2c3e50; color: #ecf0f1; padding: 10px; border-radius: 5px; margin-top: 5px; margin-bottom: 15px; direction: ltr; text-align: left; overflow-x: auto; white-space: pre; font-family: monospace; font-size: 13px; border-left: 4px solid #e74c3c; }
        textarea.inline-editor { width: 100%; height: 400px; background: #1e272e; color: #00ff00; border: 1px solid #7f8c8d; padding: 15px; font-family: monospace; font-size: 14px; direction: ltr; text-align: left; resize: vertical; border-radius: 5px; margin-top: 10px; }
        .btn-save { width: 100%; background: #27ae60; color: #fff; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; }
        .btn-save:hover { background: #2ecc71; }
    </style>
</head>
<body>

<div class="container">
    <h2>📁 الإمبراطور: مدير الملفات والبحث</h2>
    <?php echo $message; ?>

    <!-- ========================================== -->
    <!-- 1. قسم إدارة الملفات والمجلدات -->
    <!-- ========================================== -->
    <div class="path-bar">
        📍 Current Path: <?php echo htmlspecialchars($rel_dir); ?>
    </div>
    
    <div class="top-actions">
        <!-- مربع إنشاء ملف أو مجلد -->
        <div class="action-box">
            <form method="POST" style="display: flex; gap: 10px; width: 100%;">
                <input type="text" name="new_item_name" placeholder="اسم الملف/المجلد..." required style="flex: 2; padding: 8px;">
                <select name="item_type" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                    <option value="file">ملف</option>
                    <option value="folder">مجلد</option>
                </select>
                <button type="submit" name="create_item" class="action-btn" style="background: #27ae60;">➕ إنشاء</button>
            </form>
        </div>

        <!-- مربع رفع ملف -->
        <div class="action-box">
            <form method="POST" enctype="multipart/form-data" style="display: flex; gap: 10px; width: 100%;">
                <input type="file" name="file_to_upload" required style="flex: 2; padding: 5px;">
                <button type="submit" name="upload_file" class="action-btn" style="background: #e67e22;">📤 رفع ملف</button>
            </form>
        </div>
    </div>

    <!-- نموذج مخفي لتمرير طلب تغيير الاسم عبر الـ JavaScript -->
    <form id="renameForm" method="POST" style="display: none;">
        <input type="hidden" name="old_path" id="renameOldPath">
        <input type="hidden" name="new_name" id="renameNewName">
        <input type="hidden" name="rename_item" value="1">
    </form>

    <table class="file-manager">
        <tr>
            <th>الاسم</th>
            <th width="200" style="text-align: left;">إجراءات</th>
        </tr>
        
        <?php if ($current_dir !== $base_dir): ?>
        <tr>
            <td>
                <?php 
                    $up_dir = dirname($rel_dir);
                    if ($up_dir === '\\' || $up_dir === '/') $up_dir = '';
                ?>
                <a href="?dir=<?php echo urlencode($up_dir); ?>" class="item-link">🔙 <span>.. (الرجوع للخلف)</span></a>
            </td>
            <td></td>
        </tr>
        <?php endif; ?>

        <!-- عرض المجلدات -->
        <?php foreach ($folders_list as $folder): ?>
        <tr>
            <td>
                <a href="?dir=<?php echo urlencode(ltrim($rel_dir . '/' . $folder, '/')); ?>" class="item-link">
                    📁 <span><?php echo htmlspecialchars($folder); ?></span>
                </a>
            </td>
            <td>
                <div class="btn-actions-group">
                    <button type="button" onclick="askRename('<?php echo addslashes($current_dir . '/' . $folder); ?>', '<?php echo addslashes($folder); ?>')" class="action-btn btn-warning">✏️ تعديل الاسم</button>
                    <form method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المجلد وكل ما بداخله؟');" style="margin:0;">
                        <input type="hidden" name="target_path" value="<?php echo htmlspecialchars($current_dir . '/' . $folder); ?>">
                        <button type="submit" name="delete_item" class="action-btn btn-danger">🗑️ حذف</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>

        <!-- عرض الملفات -->
        <?php foreach ($files_list as $file): ?>
        <tr>
            <td>
                <a href="?dir=<?php echo urlencode(ltrim($rel_dir, '/')); ?>&edit=<?php echo urlencode($file); ?>" class="item-link">
                    📄 <span><?php echo htmlspecialchars($file); ?></span>
                </a>
            </td>
            <td>
                <div class="btn-actions-group">
                    <button type="button" onclick="askRename('<?php echo addslashes($current_dir . '/' . $file); ?>', '<?php echo addslashes($file); ?>')" class="action-btn btn-warning">✏️ تعديل الاسم</button>
                    <form method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الملف؟');" style="margin:0;">
                        <input type="hidden" name="target_path" value="<?php echo htmlspecialchars($current_dir . '/' . $file); ?>">
                        <button type="submit" name="delete_item" class="action-btn btn-danger">🗑️ حذف</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- ========================================== -->
    <!-- 2. قسم المحرر المباشر -->
    <!-- ========================================== -->
    <?php 
    if (isset($_GET['edit'])) {
        $edit_file = $current_dir . '/' . $_GET['edit'];
        if (is_file($edit_file)) {
            $file_content = file_get_contents($edit_file);
            echo "<div class='item' id='editor_section'>";
            echo "<h3 style='margin-top:0; color:#e67e22;'>✏️ تحرير مباشر: " . htmlspecialchars($_GET['edit']) . "</h3>";
            echo "<form method='POST'>";
            echo "<input type='hidden' name='file_path' value='" . htmlspecialchars($edit_file) . "'>";
            echo "<textarea name='file_content' spellcheck='false' class='inline-editor'>" . htmlspecialchars($file_content) . "</textarea>";
            echo "<button type='submit' name='save_file' class='btn-save'>💾 حفظ التعديلات</button>";
            echo "</form></div>";
            echo "<script>document.getElementById('editor_section').scrollIntoView({behavior: 'smooth'});</script>";
        }
    }
    ?>

    <hr style="border: 1px solid #eee; margin: 30px 0;">

    <!-- ========================================== -->
    <!-- 3. قسم البحث المتقدم -->
    <!-- ========================================== -->
    <h3 style="text-align: center; color: #2c3e50;">🔎 أداة البحث الشامل</h3>
    <form method="POST">
        <div class="search-container">
            <input type="text" name="file_search" placeholder="ابحث عن اسم ملف (مثال: index)..." value="<?php echo htmlspecialchars($file_search); ?>">
            <input type="text" name="search_term" placeholder="ابحث عن كود بالداخل..." value="<?php echo htmlspecialchars($search_term); ?>">
        </div>
        <button type="submit" style="width: 100%;" class="action-btn">ابحث الآن 🚀</button>
    </form>

    <?php if (!empty($search_term) || !empty($file_search)): ?>
        <div class="result-box">
            <?php if (empty($results)): ?>
                <p style="text-align: center; color: #7f8c8d; font-weight: bold;">لم يتم العثور على نتائج تطابق بحثك!</p>
            <?php else: ?>
                <p style="text-align: center; color: #27ae60; font-weight: bold;">تم اصطياد <?php echo count($results); ?> ملفات!</p>
                <?php foreach ($results as $file_path => $matches): ?>
                    <?php 
                        $file_content = file_exists($file_path) ? file_get_contents($file_path) : ''; 
                        $first_match_line = !empty($matches) ? $matches[0]['line'] : 1; 
                    ?>
                    <div class="item">
                        📄 <span style="color: #e74c3c; font-weight: bold;">الملف:</span> <?php echo str_replace($base_dir, '', $file_path); ?> <br><br>
                        
                        <?php if (!empty($matches)): ?>
                            <?php foreach ($matches as $match): ?>
                                🔢 <span style="color: #e74c3c; font-weight: bold;">السطر (<?php echo $match['line']; ?>):</span>
                                <div class="code-line"><?php echo $match['text']; ?></div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <input type="hidden" name="search_term" value="<?php echo htmlspecialchars($search_term); ?>">
                            <input type="hidden" name="file_search" value="<?php echo htmlspecialchars($file_search); ?>">
                            <input type="hidden" name="file_path" value="<?php echo htmlspecialchars($file_path); ?>">
                            <textarea name="file_content" spellcheck="false" wrap="off" class="inline-editor" data-line="<?php echo $first_match_line; ?>"><?php echo htmlspecialchars($file_content); ?></textarea>
                            <button type="submit" name="save_file" class="btn-save">💾 حفظ التعديلات</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script>
// دالة طلب الاسم الجديد (تنبثق للمستخدم)
function askRename(oldPath, oldName) {
    let newName = prompt("أدخل الاسم الجديد:", oldName);
    
    // إذا لم يضغط إلغاء، ولم يترك الحقل فارغاً، وكان الاسم الجديد مختلفاً
    if (newName !== null && newName.trim() !== "" && newName.trim() !== oldName) {
        document.getElementById('renameOldPath').value = oldPath;
        document.getElementById('renameNewName').value = newName.trim();
        document.getElementById('renameForm').submit(); // إرسال النموذج المخفي
    }
}

// توجيه المحرر للسطر المطلوب أثناء البحث
document.addEventListener("DOMContentLoaded", function() {
    var editors = document.querySelectorAll('.inline-editor');
    editors.forEach(function(editor) {
        var targetLine = parseInt(editor.getAttribute('data-line'));
        if (targetLine && targetLine > 1) {
            var totalLines = editor.value.split('\n').length;
            if (totalLines > 0) {
                var lineHeight = editor.scrollHeight / totalLines;
                var scrollToPosition = (targetLine - 5) * lineHeight;
                editor.scrollTop = scrollToPosition > 0 ? scrollToPosition : 0;
            }
        }
    });
});
</script>

</body>
</html>