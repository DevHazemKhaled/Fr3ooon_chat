<?php
/* ============================================================
   🔍 ملف فحص بسيط - check.php
   ============================================================ */

$PASS = 'check123';

if(!isset($_GET['p']) || $_GET['p'] !== $PASS) {
    die('<!DOCTYPE html><html><body style="background:#111;color:#fff;font-family:monospace;padding:20px;direction:rtl;">
        <h2>أداة الفحص</h2>
        <form method="GET">
            <input type="password" name="p" placeholder="كلمة المرور">
            <button type="submit">دخول</button>
        </form>
        </body></html>');
}

$view = isset($_GET['f']) ? $_GET['f'] : '';
$allowed = [
    'function_main.js',
    'function_temp.js',
    'chat_style.php',
    'main.css'
];

$found_file = '';

if($view !== '') {
    // البحث عن الملف في المسارات المحتملة
    $paths = [
        __DIR__ . '/js/' . $view,
        __DIR__ . '/addons/' . $view,
        __DIR__ . '/css/' . $view,
        __DIR__ . '/' . $view,
        __DIR__ . '/control/js/' . $view,
        __DIR__ . '/../js/' . $view,
        __DIR__ . '/../../js/' . $view,
    ];
    
    foreach($paths as $p) {
        if(file_exists($p) && is_file($p)) {
            $found_file = $p;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>فحص الشات</title>
<style>
body { background:#0d0d0d; color:#e5e5e5; font-family:monospace; padding:15px; line-height:1.6; margin:0; }
h1 { color:#d4af37; font-size:20px; }
h2 { color:#f5d76e; font-size:16px; border-bottom:2px solid #d4af37; padding-bottom:5px; }
a.btn {
    display:inline-block;
    background:#d4af37;
    color:#000;
    padding:10px 15px;
    border-radius:6px;
    font-weight:bold;
    margin:5px 5px 5px 0;
    text-decoration:none;
    font-size:13px;
}
pre {
    background:#000;
    color:#f5d76e;
    padding:10px;
    border-radius:5px;
    overflow-x:auto;
    font-size:11px;
    direction:ltr;
    text-align:left;
    white-space:pre-wrap;
    word-wrap:break-word;
    border:1px solid #333;
    max-height:400px;
    overflow-y:auto;
}
.box { background:#1a1a1a; border:1px solid #333; border-radius:8px; padding:12px; margin-bottom:12px; }
.info { background:rgba(212,175,55,0.1); border-right:3px solid #d4af37; padding:10px; border-radius:5px; margin:10px 0; font-size:12px; }
.warn { background:rgba(239,68,68,0.15); border-right:3px solid #ef4444; padding:10px; border-radius:5px; margin:10px 0; font-size:12px; }
.ok { background:rgba(34,197,94,0.15); border-right:3px solid #22c55e; padding:10px; border-radius:5px; margin:10px 0; font-size:12px; }
.tag { display:inline-block; padding:2px 6px; background:#3b82f6; color:#fff; border-radius:3px; font-size:10px; margin:2px; }
.path { color:#f5d76e; font-size:11px; word-break:break-all; }
</style>
</head>
<body>

<h1>🔍 فحص ملفات الشات</h1>

<div class="info">
    اختر ملفاً لعرض محتواه. ابحث فيه عن <code>textLogTemplate</code> أو <code>btable</code>.
</div>

<h2>📁 الملفات</h2>

<div class="box">
    <a class="btn" href="?p=check123&f=function_main.js">📄 function_main.js</a>
    <a class="btn" href="?p=check123&f=function_temp.js">📄 function_temp.js</a>
    <a class="btn" href="?p=check123&f=chat_style.php">🎨 chat_style.php</a>
    <a class="btn" href="?p=check123&f=main.css">🎨 main.css</a>
</div>

<?php if($view !== ''): ?>

    <h2>📄 عرض: <?php echo htmlspecialchars($view); ?></h2>

    <?php if($found_file === ''): ?>
        <div class="warn">
            ❌ الملف غير موجود في المسارات المتوقعة.<br><br>
            <strong>المسارات التي تم فحصها:</strong><br>
            <?php foreach($paths as $p): ?>
                <div class="path"><?php echo htmlspecialchars($p); ?></div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        
        <div class="ok">
            ✅ تم العثور على الملف في:<br>
            <span class="path"><?php echo htmlspecialchars($found_file); ?></span><br><br>
            <strong>حجم الملف:</strong> <?php echo number_format(filesize($found_file)); ?> بايت<br>
            <strong>عدد الأسطر:</strong> <?php echo count(file($found_file)); ?>
        </div>

        <?php
        /* عرض الملف - أول 500 سطر */
        $lines = file($found_file, FILE_IGNORE_NEW_LINES);
        $first_lines = array_slice($lines, 0, 500);
        ?>
        
        <h2>📜 أول 500 سطر من الملف</h2>
        
        <pre><?php
        foreach($first_lines as $n => $line) {
            echo htmlspecialchars(sprintf("%4d | %s", $n+1, $line)) . "\n";
        }
        ?></pre>

    <?php endif; ?>

    <div style="margin-top:15px;">
        <a class="btn" href="?p=check123">← رجوع</a>
    </div>

<?php endif; ?>

<div class="warn" style="margin-top:20px;">
    ⚠️ احذف هذا الملف بعد الانتهاء من التشخيص!
</div>

</body>
</html>