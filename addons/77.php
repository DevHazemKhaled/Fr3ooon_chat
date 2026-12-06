<?php
/**
 * Knowledge Base Generator for NotebookLM (V3 - Stable & Fully Compatible)
 * File: 77.php
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// عرض الأخطاء أثناء التطوير والتشخيص
ini_set('display_errors', 1);
error_reporting(E_ALL);

// توليد CSRF Token لحماية العمليات الحساسة
function verifyCsrfToken($token) {
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

if (empty($_SESSION['csrf_token'])) {
    if (function_exists('random_bytes')) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } else {
        $_SESSION['csrf_token'] = md5(uniqid(rand(), true));
    }
}

$config_file = __DIR__ . '/.project_viewer_config.json';
$knowledge_base_file = __DIR__ . '/Project_Knowledge_Base.md';

function getKnowledgeBaseUrl() {
    return basename($_SERVER['PHP_SELF']) . '?download_md=1';
}

function knowledgeBaseExists($file) {
    return is_file($file) && is_readable($file) && (int) @filesize($file) > 0;
}

function humanSize($bytes) {
    $bytes = (float)$bytes;
    $units = ['B','KB','MB','GB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units)-1) {
        $bytes /= 1024;
        $i++;
    }
    return number_format($bytes, $i === 0 ? 0 : 2) . ' ' . $units[$i];
}


// --- قائمة الاستبعاد والأمان ---
$default_ignored_folders = ['node_modules', 'vendor', '.git', '.idea', '.vscode', 'storage', 'dist', 'build', 'uploads', 'assets', 'cache', 'tmp', 'temp', 'coverage', 'logs', 'public/storage', 'NotebookLM_Knowledge'];
$blocked_files = ['.env', '.env.local', '.env.production', '.env.example','77.php' , 'credentials.json', 'id_rsa', 'id_rsa.pub', '.htaccess', '.project_viewer_config.json', 'Project_Knowledge_Base.md', 'NotebookLM_Knowledge.zip'];
$allowed_extensions = ['php', 'js', 'json', 'css', 'html', 'sql', 'md', 'py', 'ts', 'jsx', 'tsx', 'vue', 'sh', 'yaml', 'yml'];

// الحد الأقصى لحجم الملف الواحد المسموح بقراءته (2 ميجابايت)
if (!defined('MAX_FILE_SIZE_BYTES')) {
    define('MAX_FILE_SIZE_BYTES', 2 * 1024 * 1024);
}
if (!defined('MAX_TOTAL_FILES')) {
    define('MAX_TOTAL_FILES', 1500);
}
if (!defined('MAX_TOTAL_BYTES')) {
    define('MAX_TOTAL_BYTES', 30 * 1024 * 1024);
}

// --- معالجة طلب إعادة الضبط (Reset) مع حماية CSRF ---
if (isset($_GET['reset']) && $_GET['reset'] === '1') {
    $token = $_GET['csrf_token'] ?? '';

    if (!verifyCsrfToken($token)) {
        die('خطأ أمني: رمز CSRF غير صالح.');
    }

    if (file_exists($config_file) && !is_writable($config_file)) {
        die('تعذر إعادة الضبط: ملف الإعدادات غير قابل للحذف. تأكد من صلاحيات الكتابة/الحذف للمجلد.');
    }

    if (file_exists($config_file) && !@unlink($config_file)) {
        die('تعذر حذف ملف الإعدادات. تأكد من صلاحيات المجلد.');
    }

    unset($_SESSION['db_pass_temp']);

    if (is_file($knowledge_base_file)) {
        @unlink($knowledge_base_file);
    }

    // لا نعتمد على اسم 77.php حتى لو تم تغيير اسم الملف.
    header('Location: ' . basename($_SERVER['PHP_SELF']));
    exit;
}

// --- معالجة حفظ الإعدادات من النموذج ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_config'])) {
    $token =$_POST['csrf_token'] ?? '';
    if (!verifyCsrfToken($token)) {
        die('خطأ أمني: رمز CSRF غير صالح.');
    }

    $ignored_folders_input = array_map('trim', explode(',', $_POST['ignored_folders'] ?? ''));
    $ignored_folders = array_unique(array_filter(array_merge($default_ignored_folders, $ignored_folders_input)));

    $allowed_drivers = ['mysql', 'sqlite'];
    $db_driver = in_array($_POST['db_driver'] ?? '', $allowed_drivers, true) ?$_POST['db_driver'] : 'mysql';

    $config_data = [
        'title'            => trim($_POST['title'] ?? 'مشروعي'),
        'description'      => trim($_POST['description'] ?? ''),
        'ignored_folders'  => array_values($ignored_folders),
        'include_db'       => isset($_POST['include_db']) ? '1' : '0',
        'db_driver'        => $db_driver,
        'db_host'          => trim($_POST['db_host'] ?? 'localhost'),
        'db_name'          => trim($_POST['db_name'] ?? ''),
        'db_user'          => trim($_POST['db_user'] ?? 'root'),
        'db_sqlite_path'   => trim($_POST['db_sqlite_path'] ?? ''),
        'created_at'       => date('Y-m-d H:i:s')
    ];

    // حفظ كلمة المرور في الجلسة المؤقتة فقط وعدم تخزينها في ملف JSON للأمان
    if (!empty($_POST['db_pass'])) {
        $_SESSION['db_pass_temp'] =$_POST['db_pass'];
    }

    $json = json_encode($config_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false || file_put_contents($config_file, $json) === false) {
        die('تعذر حفظ ملف الإعدادات. تأكد من صلاحيات الكتابة على مجلد المشروع.');
    }
    header('Location: ' . basename($_SERVER['PHP_SELF']));
    exit;
}

// --- تحميل الإعدادات الحالية ---
$config = null;
if (file_exists($config_file)) {
    $config = json_decode(file_get_contents($config_file), true);
}

// --- دالة فحص الاستبعاد الأمنية ---
function isIgnored($path, $ignoredFolders, $blockedFiles) {
    $filename = basename($path);
    if (in_array(strtolower($filename), array_map('strtolower',$blockedFiles), true)) {
        return true;
    }

    $normalizedPath = str_replace('\\', '/',$path);
    foreach ($ignoredFolders as $folder) {
        $folder = trim($folder, '/');
        if (empty($folder)) continue;
        if (strpos($normalizedPath, '/' .$folder . '/') !== false || strpos($normalizedPath, '/' .$folder) === 0) {
            return true;
        }
    }
    return false;
}

// --- دالة إنشاء شجرة المجلدات ---
function generateDirectoryTree($dir, $ignoredFolders, $blockedFiles, $prefix = '') {$tree = '';
    if (!is_dir($dir)) return$tree;

    $files = scandir($dir);
    if ($files === false) return$tree;

    $files = array_diff($files, ['.', '..']);
    
    // تصفية الملفات والمجلدات المستبعدة مسبقاً لإصلاح الـ Bug في حساب الأطراف
    $validFiles = [];
    foreach ($files as $file) {$fullPath = $dir . '/' .$file;
        if (!isIgnored($fullPath, $ignoredFolders, $blockedFiles)) {
            $validFiles[] =$file;
        }
    }

    $count = count($validFiles);
    foreach ($validFiles as$i => $file) {$fullPath = $dir . '/' .$file;
        $isLast = ($i ===$count - 1);
        $pointer =$isLast ? '└── ' : '├── ';

        $tree .=$prefix . $pointer .$file . "\n";

        if (is_dir($fullPath) && !is_link($fullPath)) {
            $newPrefix = $prefix . ($isLast ? '    ' : '│   ');
            $tree .= generateDirectoryTree($fullPath, $ignoredFolders, $blockedFiles, $newPrefix);
        }
    }
    return $tree;
}

// --- Smart Knowledge Base filtering ---
function shouldSkipSmartFile($path, $relativePath = '') {
    $name = strtolower(basename($path));
    $rel = strtolower(str_replace('\\', '/', $relativePath));

    // Generated/minified/source-map files add noise and little reasoning value.
    if (preg_match('/\.min\.(js|css)$/i', $name)) return true;
    if (preg_match('/\.(map|lock)$/i', $name)) return true;
    if (preg_match('/\.(log|tmp|bak|old)$/i', $name)) return true;

    // Common generated documentation/build artifacts.
    foreach (['/node_modules/', '/vendor/', '/dist/', '/build/', '/coverage/', '/cache/', '/tmp/', '/storage/logs/'] as $needle) {
        if (strpos('/' . $rel . '/', $needle) !== false) return true;
    }

    return false;
}

function smartCategoryForExtension($ext, $path) {
    $ext = strtolower($ext);
    if ($ext === 'php' || $ext === 'blade.php') return 'PHP_Backend';
    if (in_array($ext, ['js','ts','jsx','tsx','vue'], true)) return 'JavaScript_Frontend';
    if (in_array($ext, ['html','css'], true)) return 'UI_Styles';
    if (in_array($ext, ['py','sh','yaml','yml'], true)) return 'Scripts_Config';
    if (in_array($ext, ['sql'], true)) return 'Database';
    if (in_array($ext, ['md'], true)) return 'Documentation';
    if ($ext === 'json') {
        $base = strtolower(basename($path));
        if (in_array($base, ['package.json','composer.json','tsconfig.json','vite.config.json'], true)) return 'Project_Config';
        return 'Project_Config';
    }
    return 'Other';
}

// --- دالة تجميع ملفات المشروع ---
function getProjectFiles($dir, $ignoredFolders, $blockedFiles, $allowedExtensions) {$result = [];
    if (!is_dir($dir)) return$result;

    $items = scandir($dir);
    if ($items === false) return$result;

    foreach ($items as$item) {
        if ($item === '.' ||$item === '..') {
            continue;
        }

        $fullPath = $dir . '/' .$item;

        if (isIgnored($fullPath, $ignoredFolders, $blockedFiles)) {
            continue;
        }

        if (is_dir($fullPath) && !is_link($fullPath)) {$result = array_merge($result, getProjectFiles($fullPath, $ignoredFolders, $blockedFiles, $allowedExtensions));
        } else {
            // معالجة متوافقة مع PHP 7.x و PHP 8.x لقوالب Blade
            $lowerItem = strtolower($item);
            if (substr($lowerItem, -10) === '.blade.php') {$ext = 'blade.php';
            } else {
                $ext = strtolower(pathinfo($item, PATHINFO_EXTENSION));
            }

            if (in_array($ext,$allowedExtensions, true)) {
                $size = @filesize($fullPath);
                if ($size !== false &&$size <= MAX_FILE_SIZE_BYTES) {
                    $result[] =$fullPath;
                }
            }
        }
    }
    return $result;
}

// --- دالة استخراج هيكل قاعدة البيانات ---
function getDatabaseSchema($config) {$schema = '';
    if (empty($config['include_db']) ||$config['include_db'] !== '1') {
        return $schema;
    }

    try {
        if ($config['db_driver'] === 'sqlite') {
            $sqlitePath = realpath(__DIR__ . '/' .$config['db_sqlite_path']);
            if (!$sqlitePath || !file_exists($sqlitePath) || strpos($sqlitePath, realpath(__DIR__)) !== 0) {
                return "## Database Schema (SQLite)\n\n> ⚠️ لم يتم العثور على ملف قاعدة بيانات SQLite في المسار المحدد أو المسار غير مسموح به.\n\n";
            }
            $pdo = new PDO("sqlite:" . $sqlitePath);$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $tables =$pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_COLUMN);

            $schema .= "## Database Schema (SQLite)\n\n";
            foreach ($tables as $table) {$schema .= "### Table: `$table`\n\n```sql\n";
                $stmt = $pdo->prepare("SELECT sql FROM sqlite_master WHERE type='table' AND name = ?");
                $stmt->execute([$table]);
                $createSql = $stmt->fetchColumn();
                $schema .= $createSql . ";\n```\n\n";
            }
        } else {
            $host =$config['db_host'] ?: 'localhost';
            $dbname =$config['db_name'];
            $user =$config['db_user'];
            $pass =$_SESSION['db_pass_temp'] ?? '';

            if (empty($dbname)) {
                return "## Database Schema (MySQL)\n\n> ⚠️ لم يتم تحديد اسم قاعدة البيانات.\n\n";
            }

            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user,$pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);

            $tables =$pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

            $schema .= "## Database Schema (MySQL: `$dbname`)\n\n";
            foreach ($tables as $table) {$schema .= "### Table: `$table`\n\n```sql\n";
                $createTable = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
                $schema .= $createTable['Create Table'] . ";\n```\n\n";
            }
        }
    } catch (Exception $e) {
        $schema .= "## Database Schema\n\n> ⚠️ تعذر الاتصال بقاعدة البيانات: " . htmlspecialchars($e->getMessage()) . "\n\n";
    }

    return $schema;
}


// كتابة ملفات المشروع مباشرة إلى الملف المؤقت بدون بناء Markdown ضخم داخل الذاكرة.
function appendProjectFilesToMarkdown($handle, $dir, $ignoredFolders, $blockedFiles, $allowedExtensions, &$stats) {
    if ($stats['files'] >= MAX_TOTAL_FILES || $stats['bytes'] >= MAX_TOTAL_BYTES) {
        return;
    }

    if (!is_dir($dir)) {
        return;
    }

    $items = @scandir($dir);
    if ($items === false) {
        return;
    }

    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }

        if ($stats['files'] >= MAX_TOTAL_FILES || $stats['bytes'] >= MAX_TOTAL_BYTES) {
            fwrite($handle, "\n> ⚠️ تم إيقاف التجميع بعد الوصول إلى الحد الآمن لحجم/عدد الملفات.\n");
            return;
        }

        $fullPath = $dir . DIRECTORY_SEPARATOR . $item;

        if (isIgnored($fullPath, $ignoredFolders, $blockedFiles)) {
            continue;
        }

        if (is_dir($fullPath)) {
            appendProjectFilesToMarkdown(
                $handle,
                $fullPath,
                $ignoredFolders,
                $blockedFiles,
                $allowedExtensions,
                $stats
            );
            continue;
        }

        $lowerItem = strtolower($item);
        $ext = (substr($lowerItem, -10) === '.blade.php')
            ? 'blade.php'
            : strtolower(pathinfo($item, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions, true)) {
            continue;
        }

        $size = @filesize($fullPath);
        if ($size === false || $size > MAX_FILE_SIZE_BYTES) {
            continue;
        }

        $remaining = MAX_TOTAL_BYTES - $stats['bytes'];
        if ($size > $remaining) {
            continue;
        }

        $content = @file_get_contents($fullPath);
        if ($content === false) {
            continue;
        }

        $relativePath = ltrim(str_replace(__DIR__, '', $fullPath), '/\\');
        $lang = ($ext === 'blade.php') ? 'html' : $ext;

        fwrite($handle, "### File: `" . $relativePath . "`\n\n");
        fwrite($handle, "```" . $lang . "\n");
        fwrite($handle, $content);
        fwrite($handle, "\n```\n\n");

        $stats['files']++;
        $stats['bytes'] += $size;
    }
}

// --- توليد/تنزيل ملف الـ Markdown على السيرفر ---
if ($config && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_md'])) {
    $token = $_POST['csrf_token'] ?? '';

    if (!verifyCsrfToken($token)) {
        die('خطأ أمني: رمز CSRF غير صالح.');
    }

    @set_time_limit(600);
    @ini_set('memory_limit', '512M');

    $tempFile = $knowledge_base_file . '.tmp';

    try {
        $fp = @fopen($tempFile, 'wb');
        if (!$fp) {
            throw new RuntimeException('تعذر إنشاء ملف Knowledge Base داخل Root. تأكد من صلاحيات الكتابة.');
        }

        $title = $config['title'] ?? 'مشروعي';
        $description = $config['description'] ?? '';
        $ignoredFolders = $config['ignored_folders'] ?? $default_ignored_folders;

        $stats = ['files' => 0, 'bytes' => 0, 'skipped' => 0];

        $write = function ($data) use ($fp) {
            if (@fwrite($fp, $data) === false) {
                throw new RuntimeException('حدث خطأ أثناء كتابة ملف Knowledge Base.');
            }
        };

        $write("# Knowledge Base: " . $title . "\n\n");
        if ($description) {
            $write("> " . str_replace("\n", "\n> ", $description) . "\n\n");
        }

        $write("## AI Project Overview\n\n");
        $write("This document is a smart, AI-optimized representation of the project source code.\n");
        $write("Generated files are filtered to keep relevant source code while excluding dependencies, generated assets, secrets, caches, logs and unnecessary duplicates.\n\n");

        $write("## Project Directory Tree\n\n```text\n");
        $write(generateDirectoryTree($dir = __DIR__, $ignoredFolders, $blocked_files));
        $write("```\n\n");

        $dbSchema = getDatabaseSchema($config);
        if ($dbSchema) {
            $write($dbSchema);
        }

        $write("## Source Code Files\n\n");

        $files = getProjectFiles(
            __DIR__,
            $ignoredFolders,
            $blocked_files,
            $allowed_extensions
        );

        foreach ($files as $filePath) {
            if ($stats['files'] >= MAX_TOTAL_FILES || $stats['bytes'] >= MAX_TOTAL_BYTES) {
                $write("\n> ⚠️ تم الوصول إلى الحد الآمن لحجم/عدد الملفات.\n");
                break;
            }

            $relativePath = ltrim(str_replace(__DIR__, '', $filePath), '/\\');

            if (shouldSkipSmartFile($filePath, $relativePath)) {
                $stats['skipped']++;
                continue;
            }

            $size = @filesize($filePath);
            if ($size === false || $size > MAX_FILE_SIZE_BYTES) {
                $stats['skipped']++;
                continue;
            }

            $remaining = MAX_TOTAL_BYTES - $stats['bytes'];
            if ($size > $remaining) {
                $stats['skipped']++;
                continue;
            }

            $content = @file_get_contents($filePath);
            if ($content === false) {
                $stats['skipped']++;
                continue;
            }

            if (substr($content, 0, 3) === "\xEF\xBB\xBF") {
                $content = substr($content, 3);
            }

            $lowerPath = strtolower($filePath);
            $ext = (substr($lowerPath, -10) === '.blade.php')
                ? 'blade.php'
                : strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

            $lang = ($ext === 'blade.php') ? 'html' : $ext;

            $write("### File: `" . $relativePath . "`\n\n");
            $write("```" . $lang . "\n");
            $write($content);
            $write("\n```\n\n");

            $stats['files']++;
            $stats['bytes'] += $size;
        }

        $write("\n---\n\n## Generation Statistics\n\n");
        $write("- Files included: " . $stats['files'] . "\n");
        $write("- Files skipped by smart filter: " . $stats['skipped'] . "\n");
        $write("- Source bytes included: " . humanSize($stats['bytes']) . "\n");

        if (!@fclose($fp)) {
            throw new RuntimeException('تعذر إغلاق ملف Knowledge Base المؤقت.');
        }

        if (is_file($knowledge_base_file) && !@unlink($knowledge_base_file)) {
            @unlink($tempFile);
            throw new RuntimeException('يوجد ملف Knowledge Base قديم ولكن لا يمكن استبداله.');
        }

        if (!@rename($tempFile, $knowledge_base_file)) {
            @unlink($tempFile);
            throw new RuntimeException('تعذر حفظ ملف Knowledge Base النهائي داخل Root.');
        }

        header('Location: ' . basename($_SERVER['PHP_SELF']) . '?generated=1');
        exit;

    } catch (Throwable $e) {
        if (isset($fp) && is_resource($fp)) {
            @fclose($fp);
        }
        @unlink($tempFile);

        http_response_code(500);
        die(
            '<div style="font-family:Arial,sans-serif;padding:30px;direction:rtl">' .
            '<h2>❌ فشل توليد Knowledge Base</h2>' .
            '<p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>' .
            '<p><strong>المكان:</strong> ' .
            htmlspecialchars($e->getFile() . ':' . $e->getLine(), ENT_QUOTES, 'UTF-8') .
            '</p></div>'
        );
    }
}

// تنزيل ملف Markdown الموجود فقط — لا يتم إعادة توليده.
if ($config && isset($_GET['download_md']) && $_GET['download_md'] === '1') {
    $token = $_GET['csrf_token'] ?? '';

    if (!verifyCsrfToken($token)) {
        die('خطأ أمني: رمز CSRF غير صالح.');
    }

    if (!knowledgeBaseExists($knowledge_base_file)) {
        header('Location: ' . basename($_SERVER['PHP_SELF']));
        exit;
    }

    $filename = 'Project_Knowledge_Base.md';

    header('Content-Type: text/markdown; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . (int) @filesize($knowledge_base_file));
    header('Cache-Control: private, max-age=0, must-revalidate');

    readfile($knowledge_base_file);
    exit;
}

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Codengy Knowledge Base</title>
    <style>
        :root{
            --bg:#070a12;--panel:rgba(15,23,42,.82);--panel2:rgba(17,24,39,.72);
            --line:rgba(148,163,184,.16);--text:#eef2ff;--muted:#94a3b8;
            --cyan:#22d3ee;--blue:#6366f1;--purple:#a855f7;--green:#22c55e;
            --danger:#f43f5e;--shadow:0 25px 80px rgba(0,0,0,.45)
        }
        *{box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{
            margin:0;min-height:100vh;color:var(--text);
            font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;
            background:
                radial-gradient(circle at 10% 10%,rgba(34,211,238,.13),transparent 28%),
                radial-gradient(circle at 90% 15%,rgba(168,85,247,.14),transparent 30%),
                radial-gradient(circle at 50% 100%,rgba(99,102,241,.13),transparent 35%),
                var(--bg);
            overflow-x:hidden
        }
        body:before{
            content:"";position:fixed;inset:0;pointer-events:none;opacity:.18;
            background-image:linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),
                             linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);
            background-size:42px 42px;
            mask-image:linear-gradient(to bottom,#000,transparent)
        }
        .orb{position:fixed;border-radius:50%;filter:blur(80px);opacity:.16;pointer-events:none}
        .orb.one{width:280px;height:280px;background:var(--cyan);top:-100px;right:8%}
        .orb.two{width:340px;height:340px;background:var(--purple);bottom:-160px;left:4%}
        .wrap{width:min(1080px,calc(100% - 28px));margin:0 auto;padding:42px 0 70px;position:relative}
        .hero{
            display:flex;align-items:center;justify-content:space-between;gap:24px;
            margin-bottom:22px;padding:30px;border:1px solid var(--line);
            border-radius:26px;background:linear-gradient(135deg,rgba(15,23,42,.9),rgba(10,15,28,.72));
            box-shadow:var(--shadow);backdrop-filter:blur(18px)
        }
        .brand{display:flex;align-items:center;gap:17px}
        .logo{
            width:58px;height:58px;border-radius:18px;display:grid;place-items:center;
            font-size:27px;font-weight:900;color:white;
            background:linear-gradient(135deg,var(--cyan),var(--blue),var(--purple));
            box-shadow:0 0 35px rgba(99,102,241,.38)
        }
        h1{margin:0;font-size:clamp(25px,4vw,39px);letter-spacing:-1px}
        .gradient{background:linear-gradient(90deg,var(--cyan),#818cf8,var(--purple));-webkit-background-clip:text;background-clip:text;color:transparent}
        .sub{margin:7px 0 0;color:var(--muted);font-size:14px}
        .version{border:1px solid rgba(34,211,238,.25);background:rgba(34,211,238,.08);color:#67e8f9;padding:8px 12px;border-radius:999px;font-size:12px;font-weight:800}
        .panel{
            border:1px solid var(--line);border-radius:26px;background:var(--panel);
            box-shadow:var(--shadow);backdrop-filter:blur(18px);overflow:hidden
        }
        .panel-head{padding:25px 28px;border-bottom:1px solid var(--line)}
        .panel-head h2{margin:0 0 5px;font-size:22px}
        .panel-head p{margin:0;color:var(--muted);font-size:13px}
        form{padding:28px}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
        .field{margin-bottom:18px}
        .full{grid-column:1/-1}
        label{display:block;font-weight:700;font-size:13px;margin-bottom:8px;color:#dbeafe}
        input,textarea,select{
            width:100%;border:1px solid var(--line);outline:none;border-radius:13px;
            background:rgba(2,6,23,.68);color:var(--text);padding:13px 14px;
            font:inherit;transition:.2s
        }
        textarea{resize:vertical;min-height:105px}
        input:focus,textarea:focus,select:focus{border-color:rgba(34,211,238,.6);box-shadow:0 0 0 4px rgba(34,211,238,.08)}
        .hint{display:block;color:var(--muted);font-size:11px;margin-top:7px}
        .toggle{
            display:flex;align-items:center;gap:12px;padding:16px;border-radius:15px;
            background:rgba(99,102,241,.07);border:1px solid rgba(99,102,241,.16);cursor:pointer
        }
        .toggle input{width:19px;height:19px;accent-color:#6366f1}
        .toggle label{margin:0;cursor:pointer}
        .db-fields{margin-top:15px;padding:20px;border-radius:18px;border:1px solid var(--line);background:rgba(2,6,23,.35)}
        .actions{display:flex;gap:11px;flex-wrap:wrap;margin-top:22px}
        .btn{
            border:0;text-decoration:none;cursor:pointer;border-radius:13px;padding:13px 18px;
            color:white;font-weight:800;font-size:13px;display:inline-flex;align-items:center;gap:9px;
            transition:.2s;box-shadow:0 10px 30px rgba(0,0,0,.22)
        }
        .btn:hover{transform:translateY(-2px)}
        .primary{background:linear-gradient(135deg,#06b6d4,#4f46e5)}
        .success{background:linear-gradient(135deg,#10b981,#059669)}
        .danger{background:rgba(244,63,94,.12);border:1px solid rgba(244,63,94,.25);color:#fda4af}
        .ready{padding:28px}
        .ready-box{display:flex;align-items:flex-start;gap:16px;padding:19px;border-radius:18px;background:rgba(34,197,94,.07);border:1px solid rgba(34,197,94,.18)}
        .ready-icon{font-size:28px}
        .ready h2{margin:0 0 5px;font-size:21px}
        .ready p{margin:0;color:var(--muted);font-size:13px}
        .meta{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:18px}
        .meta-card{padding:16px;border-radius:15px;background:rgba(2,6,23,.45);border:1px solid var(--line)}
        .meta-card span{display:block;color:var(--muted);font-size:11px;margin-bottom:5px}.meta-card strong{font-size:14px}
        .tree{margin-top:22px}
        .tree-title{font-size:14px;font-weight:800;margin-bottom:10px}
        pre{
            margin:0;background:#020617;border:1px solid var(--line);border-radius:16px;padding:18px;
            color:#cbd5e1;overflow:auto;direction:ltr;text-align:left;font:12px/1.7 ui-monospace,SFMono-Regular,Menlo,monospace;max-height:430px
        }
        .footer{text-align:center;color:#64748b;font-size:11px;margin-top:20px}
        @media(max-width:720px){
            .wrap{width:min(100% - 18px,1080px);padding-top:18px}.hero{padding:22px;align-items:flex-start}
            .version{display:none}.grid,.meta{grid-template-columns:1fr}form,.ready{padding:20px}.panel-head{padding:20px}
        }
    </style>
</head>
<body>
<div class="orb one"></div><div class="orb two"></div>
<div class="wrap">
    <section class="hero">
        <div class="brand">
            <div class="logo">&lt;/&gt;</div>
            <div>
                <h1><span class="gradient">Codengy</span> Knowledge Base</h1>
                <p class="sub">حوّل مشروعك البرمجي إلى Knowledge Base منظمة وجاهزة لـ NotebookLM.</p>
            </div>
        </div>
        <div class="version">V8 • SMART SINGLE FILE</div>
    </section>

    <main class="panel">
    <?php if (!$config): ?>
        <div class="panel-head">
            <h2>⚡ إعداد مشروع جديد</h2>
            <p>سيتم تحليل المشروع بذكاء واستبعاد الملفات غير المفيدة للـAI، ثم إنشاء ملف Markdown واحد صغير ومنظم وجاهز لـ NotebookLM.</p>
        </div>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <div class="grid">
                <div class="field">
                    <label>اسم المشروع</label>
                    <input type="text" name="title" required placeholder="مثال: Codengy Forge AI">
                </div>
                <div class="field">
                    <label>المجلدات المستبعدة</label>
                    <input type="text" name="ignored_folders" value="node_modules, vendor, storage, dist">
                    <span class="hint">اكتب المجلدات مفصولة بفاصلة.</span>
                </div>
                <div class="field full">
                    <label>وصف المشروع</label>
                    <textarea name="description" placeholder="اكتب وصفاً مختصراً يساعد NotebookLM على فهم المشروع..."></textarea>
                </div>
                <div class="field full">
                    <label class="toggle">
                        <input type="checkbox" id="include_db" name="include_db" value="1" onchange="toggleDbFields(this.checked)">
                        <span>🗄️ تضمين Database Schema في الـ Knowledge Base</span>
                    </label>
                </div>
            </div>

            <div id="db_fields" class="db-fields" style="display:none">
                <div class="field">
                    <label>نوع قاعدة البيانات</label>
                    <select name="db_driver" onchange="toggleDbDriver(this.value)">
                        <option value="mysql">MySQL / MariaDB</option>
                        <option value="sqlite">SQLite</option>
                    </select>
                </div>
                <div id="mysql_inputs" class="grid">
                    <div class="field"><label>Host</label><input type="text" name="db_host" value="localhost"></div>
                    <div class="field"><label>اسم قاعدة البيانات</label><input type="text" name="db_name"></div>
                    <div class="field"><label>اسم المستخدم</label><input type="text" name="db_user" value="root"></div>
                    <div class="field"><label>كلمة المرور</label><input type="password" name="db_pass"><span class="hint">لا يتم حفظها داخل ملف JSON.</span></div>
                </div>
                <div id="sqlite_inputs" style="display:none">
                    <div class="field"><label>مسار ملف SQLite</label><input type="text" name="db_sqlite_path" placeholder="database.sqlite"></div>
                </div>
            </div>

            <div class="actions">
                <button type="submit" name="save_config" class="btn primary">🚀 حفظ وتجهيز المشروع</button>
            </div>
        </form>
    <?php else: ?>
        <div class="ready">
            <div class="ready-box">
                <div class="ready-icon">✓</div>
                <div><h2>المشروع جاهز للتوليد</h2><p>تم حفظ الإعدادات بنجاح. اضغط على الزر لتوليد ملف Markdown.</p></div>
            </div>
            <div class="meta">
                <div class="meta-card"><span>PROJECT</span><strong><?php echo htmlspecialchars($config['title'] ?? 'مشروعي', ENT_QUOTES, 'UTF-8'); ?></strong></div>
                <div class="meta-card"><span>DATABASE</span><strong><?php echo !empty($config['include_db']) ? htmlspecialchars(strtoupper($config['db_driver'] ?? 'mysql'), ENT_QUOTES, 'UTF-8') : 'غير مفعلة'; ?></strong></div>
            </div>
            <?php if (!empty($config['description'])): ?>
                <div class="meta-card" style="margin-top:12px"><span>DESCRIPTION</span><strong><?php echo htmlspecialchars($config['description'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
            <?php endif; ?>
            <div class="actions">
            <?php if (knowledgeBaseExists($knowledge_base_file)): ?>
                <div style="width:100%">
                    <div class="ready-box" style="margin-bottom:14px">
                        <div class="ready-icon">✓</div>
                        <div>
                            <h2>Knowledge Base جاهزة</h2>
                            <p>ملف Markdown واحد • <?php echo humanSize((int)@filesize($knowledge_base_file)); ?> • محفوظ على السيرفر</p>
                        </div>
                    </div>
                    <div class="actions">
                        <a href="<?php echo htmlspecialchars(getKnowledgeBaseUrl() . '&csrf_token=' . urlencode($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8'); ?>" class="btn success">
                            📥 تنزيل Knowledge Base
                        </a>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" name="generate_md" value="1" class="btn primary">♻️ إعادة التوليد</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" name="generate_md" value="1" class="btn success">
                        ⚡ توليد Smart Knowledge Base
                    </button>
                </form>
                <span class="badge">لم يتم التوليد بعد</span>
            <?php endif; ?>

            <a href="<?php echo htmlspecialchars(basename($_SERVER['PHP_SELF']) . '?reset=1&csrf_token=' . urlencode($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من إعادة الضبط؟');">
                🔄 إعادة تعديل الإعدادات
            </a>
        </div>
            <div class="tree">
                <div class="tree-title">🌳 معاينة شجرة المشروع</div>
                <pre><?php echo htmlspecialchars(generateDirectoryTree(__DIR__, $config['ignored_folders'] ?? $default_ignored_folders, $blocked_files)); ?></pre>
            </div>
        </div>
    <?php endif; ?>
    </main>
    <div class="footer">Codengy • Developer Tools • Built for clean AI-ready project documentation</div>
</div>
<script>
function toggleDbFields(show){document.getElementById('db_fields').style.display=show?'block':'none';}
function toggleDbDriver(driver){
    document.getElementById('mysql_inputs').style.display=driver==='mysql'?'grid':'none';
    document.getElementById('sqlite_inputs').style.display=driver==='sqlite'?'block':'none';
}
</script>
</body>
</html>
