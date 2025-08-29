<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PDF Viewer - {{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        #viewer {
            width: 100%;
            height: calc(100vh - 200px);
            min-height: 600px;
        }

        .upload-area {
            border: 2px dashed #e5e7eb;
            transition: all 0.3s ease;
        }

        .upload-area:hover,
        .upload-area.dragover {
            border-color: #3b82f6;
            background-color: #f8fafc;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white dark:bg-gray-800 shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                        PDF Viewer
                    </h1>
                    <div class="flex space-x-4">
                        <input type="file" id="pdf-upload" accept="application/pdf" class="hidden">
                        <button id="upload-btn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Upload PDF
                        </button>
                        <button id="sample-pdf-btn" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Load Sample PDF
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Upload Area -->
            <div id="upload-section" class="upload-area rounded-lg p-8 text-center mb-8">
                <div class="max-w-md mx-auto">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">Upload a PDF file</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        Drag and drop your PDF here, or click to select
                    </p>
                    <button class="mt-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="document.getElementById('pdf-upload').click()">
                        Choose File
                    </button>
                </div>
            </div>

            <!-- PDF Viewer Container -->
            <div id="viewer-container" class="hidden">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                    <div id="viewer"></div>
                </div>
            </div>

            <!-- Loading indicator -->
            <div id="loading" class="hidden text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Loading PDF...</p>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script type="module">
        import WebViewer from '@pdftron/webviewer';

        let webViewerInstance = null;

        // Initialize WebViewer
        async function initWebViewer() {
            if (webViewerInstance) return webViewerInstance;

            webViewerInstance = await WebViewer({
                path: '/build/webviewer/lib',
                initialDoc: '',
                licenseKey: 'your-license-key-here', // Replace with your actual license key
            }, document.getElementById('viewer'));

            const { documentViewer, annotationManager, Annotations } = webViewerInstance.Core;

            // WebViewer is ready
            documentViewer.addEventListener('documentLoaded', () => {
                console.log('Document loaded');
                hideLoading();
            });

            return webViewerInstance;
        }

        // File upload handling
        document.getElementById('upload-btn').addEventListener('click', () => {
            document.getElementById('pdf-upload').click();
        });

        document.getElementById('pdf-upload').addEventListener('change', handleFileUpload);

        // Drag and drop
        const uploadArea = document.getElementById('upload-section');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            uploadArea.classList.add('dragover');
        }

        function unhighlight(e) {
            uploadArea.classList.remove('dragover');
        }

        uploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;

            if (files.length > 0) {
                handleFileUpload({ target: { files: files } });
            }
        }

        async function handleFileUpload(event) {
            const file = event.target.files[0];
            if (!file || file.type !== 'application/pdf') {
                alert('Please select a valid PDF file.');
                return;
            }

            showLoading();

            try {
                const formData = new FormData();
                formData.append('pdf', file);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                const response = await fetch('{{ route("pdf.upload") }}', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    await loadPDF(result.url);
                } else {
                    throw new Error('Upload failed');
                }
            } catch (error) {
                console.error('Error uploading file:', error);
                alert('Error uploading file. Please try again.');
                hideLoading();
            }
        }

        async function loadPDF(url) {
            try {
                await initWebViewer();
                const { documentViewer } = webViewerInstance.Core;

                await documentViewer.loadDocument(url);

                document.getElementById('upload-section').classList.add('hidden');
                document.getElementById('viewer-container').classList.remove('hidden');
            } catch (error) {
                console.error('Error loading PDF:', error);
                alert('Error loading PDF. Please try again.');
                hideLoading();
            }
        }

        // Sample PDF button
        document.getElementById('sample-pdf-btn').addEventListener('click', async () => {
            showLoading();
            try {
                // You can replace this with a URL to a sample PDF
                const sampleUrl = 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf';
                await loadPDF(sampleUrl);
            } catch (error) {
                console.error('Error loading sample PDF:', error);
                alert('Error loading sample PDF. Please try again.');
                hideLoading();
            }
        });

        function showLoading() {
            document.getElementById('loading').classList.remove('hidden');
        }

        function hideLoading() {
            document.getElementById('loading').classList.add('hidden');
        }
    </script>
</body>
</html>
