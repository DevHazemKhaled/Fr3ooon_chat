<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أداة تقسيم وتصدير PDF - المطور حازم خالد</title>
    <!-- Tailwind CSS للتحكم بالتصميم -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome للأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- PDF.js لعرض وقراءة صفحات PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <!-- PDF-LIB لتجميع وتصدير ملفات PDF الجديدة -->
    <script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
    <!-- JSZip للضغط والتنزيل كملف ZIP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <!-- FileSaver لإنقاذ وتنزل الملفات -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8fafc;
        }
        .page-card {
            transition: all 0.2s ease;
        }
        .page-card.selected {
            border-color: #2563eb;
            background-color: #eff6ff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col text-slate-800">

    <!-- Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 text-white p-2.5 rounded-xl shadow-md">
                    <i class="fa-solid fa-file-pdf text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-900">مقسم ومحول ملفات PDF</h1>
                    <p class="text-xs text-slate-500">تم التطوير بواسطة: <span class="font-semibold text-blue-600">حازم خالد</span></p>
                </div>
            </div>

            <!-- Global Actions -->
            <div id="global-actions" class="hidden flex flex-wrap items-center gap-2">
                <button onclick="selectAll(true)" class="px-3 py-1.5 text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-lg transition">
                    <i class="fa-solid fa-check-double ml-1"></i> تحديد الكل
                </button>
                <button onclick="selectAll(false)" class="px-3 py-1.5 text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-lg transition">
                    <i class="fa-solid fa-xmark ml-1"></i> إلغاء التحديد
                </button>
                <span class="text-slate-300">|</span>
                <span id="selected-count" class="text-xs font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full">المحدد: 0</span>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 md:p-6">
        
        <!-- Upload Section -->
        <div id="upload-section" class="max-w-2xl mx-auto my-12 text-center">
            <div class="border-2 border-dashed border-blue-300 hover:border-blue-500 bg-white rounded-2xl p-8 md:p-12 transition cursor-pointer shadow-sm" onclick="document.getElementById('pdf-input').click()">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-cloud-arrow-up text-3xl"></i>
                </div>
                <h2 class="text-lg font-bold text-slate-800 mb-1">اختر ملف PDF للبدء</h2>
                <p class="text-sm text-slate-500 mb-4">انقر هنا لاختيار الملف من جهازك</p>
                <input type="file" id="pdf-input" accept="application/pdf" class="hidden" onchange="loadPDF(event)">
                <span class="inline-block bg-blue-600 text-white text-sm font-medium px-5 py-2.5 rounded-xl shadow hover:bg-blue-700 transition">تصفح الملفات</span>
            </div>
        </div>

        <!-- Loader -->
        <div id="loader" class="hidden my-20 text-center">
            <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-blue-600 border-t-transparent"></div>
            <p id="loader-text" class="mt-4 text-sm font-semibold text-slate-600">جاري تحميل واستخراج صفحات الملف...</p>
        </div>

        <!-- Main Workspace -->
        <div id="workspace" class="hidden flex flex-col lg:flex-row gap-6">
            
            <!-- Export Options Sidebar -->
            <div class="lg:w-80 flex-shrink-0">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm sticky top-24 space-y-6">
                    <h3 class="font-bold text-slate-800 border-b pb-3 text-base flex items-center gap-2">
                        <i class="fa-solid fa-sliders text-blue-600"></i> خيارات التصدير
                    </h3>

                    <!-- PDF Export -->
                    <div class="space-y-3">
                        <label class="text-xs font-bold text-slate-600 block">تصدير الصفحات المحددة:</label>
                        <button onclick="exportSelectedAsPDF()" class="w-full bg-red-600 text-white hover:bg-red-700 font-semibold py-2.5 px-4 rounded-xl text-sm flex items-center justify-center gap-2 shadow-sm transition">
                            <i class="fa-solid fa-file-pdf"></i> تصدير كـ PDF جديد
                        </button>
                    </div>

                    <hr class="border-slate-100">

                    <!-- Image Export Formats -->
                    <div class="space-y-3">
                        <label class="text-xs font-bold text-slate-600 block">صيغة الصور لتنزيل الكل (ZIP):</label>
                        <select id="image-format" class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl p-2.5 focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="image/png">PNG (جودة عالية)</option>
                            <option value="image/jpeg">JPEG (حجم أصغر)</option>
                            <option value="image/webp">WEBP (صيغة ويب حديثة)</option>
                        </select>

                        <button onclick="exportSelectedAsImagesZip()" class="w-full bg-emerald-600 text-white hover:bg-emerald-700 font-semibold py-2.5 px-4 rounded-xl text-sm flex items-center justify-center gap-2 shadow-sm transition">
                            <i class="fa-solid fa-file-zipper"></i> تصدير المصر كـ ZIP
                        </button>
                    </div>

                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800 space-y-1">
                        <p class="font-bold"><i class="fa-solid fa-circle-info ml-1"></i> ملاحظة:</p>
                        <p>يمكنك أيضاً تنزيل أي صورة مفردة مباشرة بصيغة PNG عبر الزر المخصص لها بالأسفل دون الحاجة لتحديدها.</p>
                    </div>
                </div>
            </div>

            <!-- Grid of PDF Pages -->
            <div class="flex-1">
                <div id="pages-container" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                    <!-- Dynamic Page Cards generated via JS -->
                </div>
            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-auto py-4 text-center text-xs text-slate-500">
        تطوير وتصميم: <span class="font-bold text-slate-700">حازم خالد</span> &copy; <?php echo date('Y'); ?>
    </footer>

    <script>
        // ضبط PDF.js worker
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        let pdfDoc = null;
        let pdfBytesArrayBuffer = null;
        let selectedPages = new Set();
        let pageCanvasData = {}; // تخزين عناصر الكانفاس لاستخراج الصور بسرعة

        // تحميل ملف PDF
        async function loadPDF(event) {
            const file = event.target.files[0];
            if (!file || file.type !== 'application/pdf') {
                alert('رجاء اختار ملف PDF صحيح');
                return;
            }

            // إظهار اللودر
            document.getElementById('upload-section').classList.add('hidden');
            document.getElementById('loader').classList.remove('hidden');

            try {
                pdfBytesArrayBuffer = await file.arrayBuffer();
                pdfDoc = await pdfjsLib.getDocument({ data: pdfBytesArrayBuffer }).promise;
                
                selectedPages.clear();
                pageCanvasData = {};
                
                const container = document.getElementById('pages-container');
                container.innerHTML = '';

                // معالجة ورسم كل صفحة
                for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
                    document.getElementById('loader-text').innerText = `جاري استخراج الصفحة ${pageNum} من ${pdfDoc.numPages}...`;
                    await renderPageCard(pageNum, container);
                }

                document.getElementById('loader').classList.add('hidden');
                document.getElementById('workspace').classList.remove('hidden');
                document.getElementById('global-actions').classList.remove('hidden');
                updateSelectedCount();

            } catch (error) {
                console.error(error);
                alert('حدث خطأ أثناء تحميل ملف PDF');
                document.getElementById('loader').classList.add('hidden');
                document.getElementById('upload-section').classList.remove('hidden');
            }
        }

        // رسم كارت الصفحة
        async function renderPageCard(pageNum, container) {
            const page = await pdfDoc.getPage(pageNum);
            const viewport = page.getViewport({ scale: 0.5 }); // سكيل مناسب للعاينة

            const card = document.createElement('div');
            card.className = 'page-card bg-white border-2 border-slate-200 rounded-2xl p-3 flex flex-col justify-between relative hover:border-slate-300 transition shadow-sm';
            card.id = `page-card-${pageNum}`;

            // الكانفاس لتوليد الصورة
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');
            canvas.height = viewport.height;
            canvas.width = viewport.width;
            canvas.className = 'w-full h-auto rounded-lg border border-slate-100 mb-3';

            await page.render({ canvasContext: context, viewport: viewport }).promise;
            pageCanvasData[pageNum] = canvas;

            // بناء واجهة الكارت
            card.innerHTML = `
                <div class="flex items-center justify-between mb-2">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" onchange="togglePageSelection(${pageNum})" id="chk-${pageNum}" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 cursor-pointer">
                        <span class="text-xs font-bold text-slate-700">صفحة ${pageNum}</span>
                    </label>
                </div>
            `;

            // إضافة الكانفاس
            card.insertBefore(canvas, card.children[1]);

            // زر التنزيل المباشر PNG بدون أسئلة
            const downloadBtn = document.createElement('button');
            downloadBtn.className = 'w-full bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-600 text-xs font-bold py-2 px-3 rounded-xl transition flex items-center justify-center gap-1.5 mt-2';
            downloadBtn.innerHTML = '<i class="fa-solid fa-download"></i> تنزيل PNG فوراً';
            downloadBtn.onclick = (e) => {
                e.stopPropagation();
                downloadSinglePagePNG(pageNum);
            };

            card.appendChild(downloadBtn);
            container.appendChild(card);
        }

        // اختيار / إزالة اختيار صفحة
        function togglePageSelection(pageNum) {
            const chk = document.getElementById(`chk-${pageNum}`);
            const card = document.getElementById(`page-card-${pageNum}`);

            if (chk.checked) {
                selectedPages.add(pageNum);
                card.classList.add('selected');
            } else {
                selectedPages.delete(pageNum);
                card.classList.remove('selected');
            }

            updateSelectedCount();
        }

        // تحديد الكل / إغلاق
        function selectAll(status) {
            for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
                const chk = document.getElementById(`chk-${pageNum}`);
                const card = document.getElementById(`page-card-${pageNum}`);
                if (chk) {
                    chk.checked = status;
                    if (status) {
                        selectedPages.add(pageNum);
                        card.classList.add('selected');
                    } else {
                        selectedPages.delete(pageNum);
                        card.classList.remove('selected');
                    }
                }
            }
            updateSelectedCount();
        }

        function updateSelectedCount() {
            document.getElementById('selected-count').innerText = `المحدد: ${selectedPages.size}`;
        }

        // تنزيل صورة واحدة PNG مباشرة وبدون أسئلة
        function downloadSinglePagePNG(pageNum) {
            const canvas = pageCanvasData[pageNum];
            if (!canvas) return;

            const imageURI = canvas.toDataURL('image/png');
            const link = document.createElement('a');
            link.download = `page_${pageNum}.png`;
            link.href = imageURI;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // تصدير الصفحات المحددة كـ PDF جديد
        async function exportSelectedAsPDF() {
            if (selectedPages.size === 0) {
                alert('برجاء تحديد صفحة واحدة على الأقل للتصدير');
                return;
            }

            try {
                const sortedPages = Array.from(selectedPages).sort((a, b) => a - b);
                const srcDoc = await PDFLib.PDFDocument.load(pdfBytesArrayBuffer);
                const newDoc = await PDFLib.PDFDocument.create();

                // تحويل رقم الصفحة لـ Index (يبدأ من 0)
                const pageIndices = sortedPages.map(p => p - 1);
                const copiedPages = await newDoc.copyPages(srcDoc, pageIndices);

                copiedPages.forEach(page => newDoc.addPage(page));

                const pdfBytes = await newDoc.save();
                const blob = new Blob([pdfBytes], { type: 'application/pdf' });
                saveAs(blob, 'exported_pages.pdf');

            } catch (err) {
                console.error(err);
                alert('حدث خطأ أثناء تصدير ملف PDF');
            }
        }

        // تصدير الصفحات المحددة كـ ZIP صور بالصيغة المحددة
        async function exportSelectedAsImagesZip() {
            if (selectedPages.size === 0) {
                alert('برجاء تحديد صفحة واحدة على الأقل للتصدير');
                return;
            }

            const formatSelect = document.getElementById('image-format');
            const mimeType = formatSelect.value;
            const ext = mimeType.split('/')[1];

            const zip = new JSZip();
            const sortedPages = Array.from(selectedPages).sort((a, b) => a - b);

            sortedPages.forEach(pageNum => {
                const canvas = pageCanvasData[pageNum];
                if (canvas) {
                    const dataUrl = canvas.toDataURL(mimeType, 0.92);
                    const base64Data = dataUrl.replace(/^data:image\/(png|jpeg|webp);base64,/, "");
                    zip.file(`page_${pageNum}.${ext}`, base64Data, { base64: true });
                }
            });

            const content = await zip.generateAsync({ type: "blob" });
            saveAs(content, `selected_pages_images.zip`);
        }
    </script>
</body>
</html>