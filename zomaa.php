<?php
// إخفاء الأخطاء لضمان عمل الصفحة بسلاسة
error_reporting(0);
ini_set('display_errors', 0);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>أداة التقاط شاشة الكمبيوتر للموقع</title>
    <!-- استدعاء مكتبة التقاط الشاشة -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #111;
        }
        /* إطار يفتح الموقع مباشرة من المصدر الحقيقي بدون مشاكل 404 */
        #target-frame {
            width: 100%;
            height: 100vh;
            border: none;
            background: #fff;
        }
        /* زر عائم أنيق لالتقاط الشاشة */
        #shot-floating-btn {
            position: fixed;
            bottom: 25px;
            left: 25px;
            z-index: 999999;
            background: #000;
            color: #ffd700;
            border: 2px solid #ffd700;
            padding: 14px 26px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(0,0,0,0.6);
            font-family: Tahoma, sans-serif;
            transition: 0.3s;
        }
        #shot-floating-btn:hover {
            background: #ffd700;
            color: #000;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <!-- فتح الرابط مباشرة داخل إطار آمن -->
    <iframe id="target-frame" src="https://www.sooug.com/elbashmobarmg/index.html"></iframe>

    <!-- زر التقاط الشاشة -->
    <button id="shot-floating-btn" onclick="takeScreenshot()">📷 التقاط سكرين كمبيوتر</button>

    <script>
        function takeScreenshot() {
            const btn = document.getElementById("shot-floating-btn");
            btn.innerText = "⏳ جاري التقاط الصورة...";
            btn.style.display = "none";

            // محاولة التقاط محتوى الصفحة بأبعاد الكمبيوتر (1920x1080)
            const iframe = document.getElementById('target-frame');
            
            // استخدام html2canvas لالتقاط الشاشة العادية أو الصفحة الحالية
            html2canvas(document.body, {
                useCORS: true,
                allowTaint: true,
                windowWidth: 1920,
                windowHeight: 1080
            }).then(canvas => {
                const link = document.createElement("a");
                link.download = "desktop-screenshot.png";
                link.href = canvas.toDataURL("image/png");
                link.click();

                btn.style.display = "block";
                btn.innerText = "📷 التقاط سكرين كمبيوتر";
            }).catch(err => {
                alert("تعذر التقاط الصورة مباشرة بسبب قيود أمان المتصفح (CORS).");
                btn.style.display = "block";
                btn.innerText = "📷 التقاط سكرين كمبيوتر";
            });
        }
    </script>
</body>
</html>