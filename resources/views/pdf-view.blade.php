<!DOCTYPE html>
<html>
<head>
    <title>Preview: {{ $title }}</title>
    <script src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
    <style>
        body { margin: 0; padding: 20px; background: #f5f5f5; }
        #pdf-container { max-width: 1000px; margin: 0 auto; }
        .pdf-controls { 
            background: white; 
            padding: 10px 15px; 
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
        }
        .pdf-viewer { 
            background: white; 
            border-radius: 0 0 8px 8px;
            overflow: auto;
            min-height: 500px;
        }
        #pdf-canvas { margin: 0 auto; display: block; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .page-info { color: #666; font-size: 14px; }
        .controls button {
            padding: 6px 12px;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 0 2px;
        }
        .controls button:hover { background: #2563eb; }
        .controls button:disabled { background: #94a3b8; cursor: not-allowed; }
    </style>
</head>
<body>
    <div id="pdf-container">
        <div class="pdf-controls">
            <div class="page-info">
                Halaman: <span id="page-num"></span> / <span id="page-count"></span>
            </div>
            <div class="controls">
                <button id="prev">Sebelumnya</button>
                <button id="next">Selanjutnya</button>
                <button id="zoom-in">Zoom In</button>
                <button id="zoom-out">Zoom Out</button>
                <button onclick="window.print()">Cetak</button>
                <a href="{{ $fileUrl }}" download style="margin-left: 10px; color: #3b82f6; text-decoration: none;">
                    ⬇ Download
                </a>
            </div>
        </div>
        <div class="pdf-viewer">
            <canvas id="pdf-canvas"></canvas>
        </div>
    </div>

    <script>
        let pdfDoc = null;
        let pageNum = 1;
        let pageRendering = false;
        let pageNumPending = null;
        let scale = 1.5;
        const canvas = document.getElementById('pdf-canvas');
        const ctx = canvas.getContext('2d');

        // Load PDF
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js';
        
        const loadingTask = pdfjsLib.getDocument("{{ $fileUrl }}");
        loadingTask.promise.then(function(pdf) {
            pdfDoc = pdf;
            document.getElementById('page-count').textContent = pdf.numPages;
            renderPage(pageNum);
        });

        function renderPage(num) {
            pageRendering = true;
            pdfDoc.getPage(num).then(function(page) {
                const viewport = page.getViewport({ scale: scale });
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                const renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
                
                const renderTask = page.render(renderContext);
                renderTask.promise.then(function() {
                    pageRendering = false;
                    if (pageNumPending !== null) {
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                });
                
                document.getElementById('page-num').textContent = num;
            });
        }

        function queueRenderPage(num) {
            if (pageRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        }

        function onPrevPage() {
            if (pageNum <= 1) return;
            pageNum--;
            queueRenderPage(pageNum);
        }

        function onNextPage() {
            if (pageNum >= pdfDoc.numPages) return;
            pageNum++;
            queueRenderPage(pageNum);
        }

        function zoomIn() {
            if (scale >= 3) return;
            scale += 0.25;
            renderPage(pageNum);
        }

        function zoomOut() {
            if (scale <= 0.5) return;
            scale -= 0.25;
            renderPage(pageNum);
        }

        document.getElementById('prev').addEventListener('click', onPrevPage);
        document.getElementById('next').addEventListener('click', onNextPage);
        document.getElementById('zoom-in').addEventListener('click', zoomIn);
        document.getElementById('zoom-out').addEventListener('click', zoomOut);
    </script>
</body>
</html>