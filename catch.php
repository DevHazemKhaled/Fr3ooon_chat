<?php
/* ============================================================
   🚫 no_cache.php — إزالة كامل الكاش من السيرفر والمتصفح
   المكان: htdocs/no_cache.php
   الاستخدام: require_once('no_cache.php'); في أعلى الملف
   ============================================================ */

/* ============================================================
   1️⃣ هيدرات HTTP لمنع الكاش
   ============================================================ */
if (!headers_sent()) {
    // منع كاش المتصفح نهائياً
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0');
    header('Pragma: no-cache');
    header('Expires: Wed, 11 Jan 1984 05:00:00 GMT');
    
    // منع كاش البروكسي والـ CDN
    header('Surrogate-Control: no-store');
    header('X-Accel-Expires: 0');
    header('X-LiteSpeed-Cache-Control: no-cache');
    header('CDN-Cache-Control: no-store');
    
    // منع كاش Cloudflare وInfinityFree
    header('CF-Cache-Status: BYPASS');
    
    // تحديد تاريخ الملف الحالي
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
}

/* ============================================================
   2️⃣ إضافة بصمة زمنية لكل ملفات CSS و JS لتفادي الكاش
   ============================================================ */
if (!defined('NO_CACHE_VERSION')) {
    define('NO_CACHE_VERSION', time());
}

/* ============================================================
   3️⃣ دالة لإضافة بصمة زمنية على أي رابط ملف
   ============================================================ */
if (!function_exists('nocache_url')) {
    function nocache_url($url) {
        if (empty($url)) return $url;
        $separator = (strpos($url, '?') === false) ? '?' : '&';
        return $url . $separator . 'v=' . NO_CACHE_VERSION;
    }
}

/* ============================================================
   4️⃣ إضافة بصمة زمنية تلقائياً عبر output buffer
   - يمسح كل رابط CSS أو JS بدون بصمة ويضيف له ?v=TIMESTAMP
   ============================================================ */
if (!function_exists('nocache_buffer_start')) {
    function nocache_buffer_start() {
        ob_start(function($buffer) {
            if (empty($buffer)) return $buffer;
            
            // إضافة بصمة لكل ملف CSS
            $buffer = preg_replace_callback(
                '/(<link[^>]+href=["\'])([^"\']+\.css)(["\'][^>]*>)/i',
                function($m) {
                    if (strpos($m[2], 'v=') !== false) return $m[0];
                    $sep = (strpos($m[2], '?') === false) ? '?' : '&';
                    return $m[1] . $m[2] . $sep . 'v=' . NO_CACHE_VERSION . $m[3];
                },
                $buffer
            );
            
            // إضافة بصمة لكل ملف JS
            $buffer = preg_replace_callback(
                '/(<script[^>]+src=["\'])([^"\']+\.js)(["\'][^>]*>)/i',
                function($m) {
                    if (strpos($m[2], 'v=') !== false) return $m[0];
                    $sep = (strpos($m[2], '?') === false) ? '?' : '&';
                    return $m[1] . $m[2] . $sep . 'v=' . NO_CACHE_VERSION . $m[3];
                },
                $buffer
            );
            
            // إضافة بصمة لكل صورة داخل <img src> (اختياري - قد يبطئ الموقع)
            // $buffer = preg_replace_callback(
            //     '/(<img[^>]+src=["\'])([^"\']+)(["\'][^>]*>)/i',
            //     function($m) {
            //         if (strpos($m[2], 'v=') !== false || strpos($m[2], 'data:') === 0) return $m[0];
            //         $sep = (strpos($m[2], '?') === false) ? '?' : '&';
            //         return $m[1] . $m[2] . $sep . 'v=' . NO_CACHE_VERSION . $m[3];
            //     },
            //     $buffer
            // );
            
            return $buffer;
        });
    }
}

// تشغيل الـ buffer تلقائياً
if (!defined('NO_CACHE_BUFFER_OFF')) {
    nocache_buffer_start();
}

/* ============================================================
   5️⃣ إضافة meta tags لمنع الكاش (احتياطي)
   ============================================================ */
if (!function_exists('nocache_meta_tags')) {
    function nocache_meta_tags() {
        echo '<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">' . "\n";
        echo '<meta http-equiv="Pragma" content="no-cache">' . "\n";
        echo '<meta http-equiv="Expires" content="0">' . "\n";
    }
}

/* ============================================================
   6️⃣ دالة مسح كاش السيرفر (Apache/OPcache)
   ============================================================ */
if (!function_exists('nocache_clear_server')) {
    function nocache_clear_server() {
        // مسح OPcache لو مفعل
        if (function_exists('opcache_reset')) {
            @opcache_reset();
        }
        
        // مسح APCu cache لو مفعل
        if (function_exists('apcu_clear_cache')) {
            @apcu_clear_cache();
        }
        
        // مسح Realpath cache
        if (function_exists('clearstatcache')) {
            @clearstatcache(true);
        }
        
        // مسح session cache
        if (session_status() === PHP_SESSION_ACTIVE) {
            @session_regenerate_id(true);
        }
    }
}

/* ============================================================
   7️⃣ رابط سريع لمسح الكاش يدوياً
   الاستخدام: زيارة /no_cache.php?clear=1
   ============================================================ */
if (isset($_GET['clear']) && $_GET['clear'] === '1') {
    nocache_clear_server();
    
    // مسح جميع جلسات المستخدمين (اختياري - يطرد كل المستخدمين)
    if (isset($_GET['sessions']) && $_GET['sessions'] === '1') {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        @session_unset();
        @session_destroy();
        
        // مسح كوكيز الجلسة
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
    }
    
    header('Content-Type: text/plain; charset=utf-8');
    echo "✅ تم مسح الكاش بنجاح!\n";
    echo "🕐 الوقت: " . date('Y-m-d H:i:s') . "\n";
    echo "🔢 البصمة الجديدة: " . time() . "\n";
    if (isset($_GET['sessions']) && $_GET['sessions'] === '1') {
        echo "🚪 تم مسح الجلسات أيضاً!\n";
    }
    exit;
}