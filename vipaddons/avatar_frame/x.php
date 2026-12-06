<?php
// =========================================================
// 🚀 الرافع سكرات الموت الخارق (يقرأ ويفك الضغط من المتصفح) 🚀
// =========================================================

$target_dir = __DIR__ . '/';

// 1️⃣ الاستقبال: مقارنة الملفات
if (isset($_POST['action']) && $_POST['action'] === 'compare') {
    $files = json_decode($_POST['file_list'], true);
    $missing = [];
    
    foreach ($files as $file) {
        if (substr($file, -1) === '/') continue; // تجاهل المجلدات
        if (!file_exists($target_dir . $file)) {
            $missing[] = $file; // هذا الملف غير موجود بالسيرفر
        }
    }
    echo json_encode(['missing' => $missing]);
    exit;
}

// 2️⃣ الاستقبال: رفع الملفات المفقودة (ملف ملف)
if (isset($_POST['action']) && $_POST['action'] === 'upload') {
    $filePath = $_POST['file_path'];
    $fullPath = $target_dir . $filePath;
    
    // إنشاء المجلد إذا لم يكن موجوداً
    $dir = dirname($fullPath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    // حفظ الملف القادم من هاتف سكرات الموت 
    if (move_uploaded_file($_FILES['file_data']['tmp_name'], $fullPath)) {
        echo json_encode(['status' => 'ok']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرافع سكرات الموت الخارق</title>
    <!-- استدعاء مكتبة JSZip لفك الضغط داخل متصفح الهاتف -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Tahoma, sans-serif; background: #1e272e; padding: 15px; color: #ecf0f1; margin: 0; }
        .container { max-width: 800px; margin: 20px auto; background: #2c3e50; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.8); text-align: center; border-top: 5px solid #e67e22; }
        h2 { color: #e67e22; font-size: 22px; margin-bottom: 5px; }
        .subtitle { color: #bdc3c7; font-size: 13px; margin-bottom: 25px; line-height: 1.5; }
        .upload-area { border: 2px dashed #e67e22; padding: 25px; border-radius: 10px; background: rgba(230, 126, 34, 0.1); margin-bottom: 20px; }
        input[type="file"] { font-size: 14px; margin-bottom: 15px; font-weight: bold; color: #e67e22; width: 100%; }
        button { background: linear-gradient(135deg, #d35400, #e67e22); color: #fff; border: none; padding: 15px; font-size: 16px; border-radius: 10px; cursor: pointer; font-weight: bold; width: 100%; transition: 0.3s; }
        button:disabled { background: #7f8c8d; cursor: not-allowed; }
        .log-box { text-align: left; background: #000; color: #00ff00; padding: 15px; border-radius: 8px; height: 250px; overflow-y: auto; direction: ltr; font-family: monospace; font-size: 12px; margin-top: 15px; border: 1px solid #27ae60; scroll-behavior: smooth; }
        .progress-container { width: 100%; background: #1e272e; border-radius: 8px; overflow: hidden; margin-top: 15px; border: 1px solid #34495e; height: 20px; display: none; }
        .progress-bar { height: 100%; background: linear-gradient(90deg, #f1c40f, #e67e22); width: 0%; transition: width 0.3s; }
        .offline-warning { display: none; background: #c0392b; color: white; padding: 10px; border-radius: 5px; margin-top: 15px; font-weight: bold; animation: blink 1.5s infinite; }
        @keyframes blink { 0% {opacity: 1;} 50% {opacity: 0.7;} 100% {opacity: 1;} }
    </style>
</head>
<body>
<div class="container">
    <h2>🚀 الرافع الخارق (من الهاتف مباشرة)</h2>
    <div class="subtitle">تم تفعيل وضع التيربو (الرفع المتوازي) + نظام مقاومة انقطاع الإنترنت!</div>
    
    <div class="upload-area">
        <input type="file" id="zipFileInput" accept=".zip">
        <button id="startBtn">🔍 1. ابدأ الفحص والمقارنة والرفع</button>
    </div>

    <div id="offlineWarning" class="offline-warning">
        🔴 انقطع الاتصال بالإنترنت! تم الإيقاف المؤقت للرفع.. سيستأنف تلقائياً فور عودة الشبكة.
    </div>

    <div class="progress-container" id="progressContainer">
        <div class="progress-bar" id="progressBar"></div>
    </div>
    <div style="margin-top: 5px; font-size: 14px; font-weight: bold; color: #f1c40f;" id="statusText">بانتظار ملف الـ ZIP...</div>

    <div class="log-box" id="logBox">
        -- شاشة العمليات  --<br>
    </div>
</div>

<script>
    const zipFileInput = document.getElementById('zipFileInput');
    const startBtn = document.getElementById('startBtn');
    const logBox = document.getElementById('logBox');
    const progressBar = document.getElementById('progressBar');
    const progressContainer = document.getElementById('progressContainer');
    const statusText = document.getElementById('statusText');
    const offlineWarning = document.getElementById('offlineWarning');
    
    let zipFileContent = null;
    let missingFilesList = [];
    
    // إعدادات السرعة
    const MAX_CONCURRENT_UPLOADS = 5; // رفع 5 ملفات في نفس اللحظة (سرعة صاروخية)

    function log(msg) {
        let div = document.createElement('div');
        div.innerHTML = msg;
        logBox.appendChild(div);
        logBox.scrollTop = logBox.scrollHeight;
    }

    // مراقبة حالة الإنترنت
    window.addEventListener('offline', () => {
        offlineWarning.style.display = 'block';
        log(`🔴 تنبيه: انقطع الإنترنت! النظام ينتظر العودة...`);
    });

    window.addEventListener('online', () => {
        offlineWarning.style.display = 'none';
        log(`🟢 عاد الإنترنت! جاري استئناف الرفع تلقائياً...`);
    });

    startBtn.addEventListener('click', async () => {
        if (!zipFileInput.files.length) {
            alert('يرجى اختيار ملف ZIP أولاً من جهازك!');
            return;
        }

        startBtn.disabled = true;
        let file = zipFileInput.files[0];
        log(`⏳ جاري قراءة ${file.name} داخل المتصفح...`);
        statusText.innerText = 'جاري تحليل الملفات...';

        try {
            let zip = new JSZip();
            zipFileContent = await zip.loadAsync(file);
            
            let fileList = [];
            zipFileContent.forEach((relativePath, zipEntry) => {
                if (!zipEntry.dir) fileList.push(relativePath);
            });

            log(`✅ تم العثور على ${fileList.length} ملف داخل الـ ZIP.`);
            log(`📡 جاري إرسال القائمة للسيرفر للمقارنة...`);

            let formData = new FormData();
            formData.append('action', 'compare');
            formData.append('file_list', JSON.stringify(fileList));

            let response = await fetch('', { method: 'POST', body: formData });
            let result = await response.json();
            missingFilesList = result.missing;

            if (missingFilesList.length === 0) {
                log(`🎉  لا يوجد أي ملف مفقود.`);
                statusText.innerText = 'النظام مكتمل 100%';
                statusText.style.color = '#2ecc71';
                return;
            }

            log(`⚠️ تم اكتشاف ${missingFilesList.length} ملف مفقود!`);
            log(`🚀 بدء الرفع الصاروخي (التوازي) بنظام مقاومة الانقطاع...`);
            
            progressContainer.style.display = 'block';
            await uploadMissingFiles();

        } catch (error) {
            log(`❌ حدث خطأ: ${error.message}`);
            startBtn.disabled = false;
        }
    });

    // دالة الرفع المقاومة للانقطاع (Retry Mechanism)
    async function uploadWithRetry(formData, filePath) {
        while (true) {
            if (!navigator.onLine) {
                // إذا كان النت مفصول، ننتظر ثانيتين ونجرب تاني بدون ما نفصل السكربت
                await new Promise(resolve => setTimeout(resolve, 2000));
                continue; 
            }
            try {
                let response = await fetch('', { method: 'POST', body: formData });
                let res = await response.json();
                return res.status === 'ok';
            } catch (e) {
                // حدث خطأ في الاتصال أثناء الرفع (فصل النت فجأة)، نعيد المحاولة
                log(`🔄 تعثر رفع [${filePath}] بسبب الشبكة، تتم إعادة المحاولة...`);
                await new Promise(resolve => setTimeout(resolve, 3000));
            }
        }
    }

    async function uploadMissingFiles() {
        let total = missingFilesList.length;
        let successCount = 0;
        let currentIndex = 0;

        // الدالة العاملة (Worker) التي تأخذ ملفاً تلو الآخر
        const worker = async () => {
            while (currentIndex < total) {
                let i = currentIndex++;
                let filePath = missingFilesList[i];
                
                try {
                    let fileBlob = await zipFileContent.file(filePath).async("blob");
                    
                    let formData = new FormData();
                    formData.append('action', 'upload');
                    formData.append('file_path', filePath);
                    formData.append('file_data', fileBlob, filePath.split('/').pop());

                    // الرفع مع نظام الإعادة التلقائي
                    let success = await uploadWithRetry(formData, filePath);
                    
                    if (success) {
                        successCount++;
                        log(`✔️ تم رفع: ${filePath}`);
                    } else {
                        log(`❌ فشل رفع (خطأ سيرفر): ${filePath}`);
                    }
                } catch (e) {
                    log(`❌ خطأ في استخراج الملف الداخلي: ${filePath}`);
                }

                // تحديث الواجهة
                let percent = (successCount / total) * 100;
                progressBar.style.width = percent + '%';
                statusText.innerText = `جاري الرفع... (${successCount}/${total})`;
            }
        };

        // تشغيل مجموعة عمال في نفس الوقت (الرفع المتوازي للسرعة القصوى)
        let workers = [];
        for (let w = 0; w < MAX_CONCURRENT_UPLOADS; w++) {
            workers.push(worker());
        }
        
        // انتظار انتهاء جميع العمال
        await Promise.all(workers);

        log(`🎉 اكتملت المهمة! تم رفع ${successCount} من أصل ${total} بنجاح.`);
        statusText.innerText = 'تم تعويض جميع النواقص بنجاح!';
        statusText.style.color = '#2ecc71';
        startBtn.disabled = false;
    }
</script>
</body>
</html>