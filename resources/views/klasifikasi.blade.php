<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klasifikasi Daun Selada - Swiss Design</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Load TensorFlow.js -->
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
</head>
<body class="bg-swiss-bg text-swiss-fg font-sans antialiased overflow-x-hidden selection:bg-swiss-accent selection:text-swiss-bg">
    <!-- Noise Texture Overlay -->
    <div class="swiss-noise"></div>

    <!-- Navigation -->
    <nav class="border-b-4 border-black flex flex-col md:flex-row items-stretch sticky top-0 bg-swiss-bg z-50">
        <div class="p-4 md:p-6 md:w-1/4 border-b-4 md:border-b-0 md:border-r-4 border-black flex items-center">
            <a href="/" class="font-black uppercase tracking-tighter text-2xl flex items-center gap-2">
                <span class="w-4 h-4 bg-swiss-accent block"></span>
                SELADA.AI
            </a>
        </div>
        <div class="flex-1 flex flex-col md:flex-row justify-end">
            <a href="/" class="p-4 md:p-6 border-l-4 border-black font-bold uppercase tracking-widest text-sm hover:bg-swiss-accent hover:text-swiss-bg transition-colors duration-200">
                KEMBALI KE BERANDA
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-[90vh] flex flex-col md:flex-row relative z-10">
        <!-- Sidebar / Controls -->
        <div class="md:w-1/3 p-8 md:p-12 border-b-4 md:border-b-0 md:border-r-4 border-black bg-swiss-muted flex flex-col gap-8 swiss-diagonal">
            <div class="relative z-10 bg-swiss-muted/80 backdrop-blur-sm p-4 -m-4">
                <h1 class="font-black uppercase tracking-tighter text-5xl mb-4 leading-none">KLASIFIKASI<br>GAMBAR</h1>
                <p class="font-medium text-sm">Pilih metode unggah gambar daun selada untuk mendeteksi penyakit secara real-time.</p>
            </div>

            <!-- Tab Buttons -->
            <div class="flex flex-col gap-4 relative z-10">
                <button id="btn-upload" class="border-4 border-black bg-black text-white px-6 py-4 font-bold uppercase tracking-widest text-sm hover:bg-swiss-accent hover:border-swiss-accent transition-colors duration-200 text-left flex justify-between items-center group">
                    <span>01. UPLOAD FILE</span>
                    <span class="group-hover:translate-x-1 transition-transform">→</span>
                </button>
                <button id="btn-camera" class="border-4 border-black bg-transparent text-black px-6 py-4 font-bold uppercase tracking-widest text-sm hover:bg-swiss-accent hover:border-swiss-accent hover:text-white transition-colors duration-200 text-left flex justify-between items-center group">
                    <span>02. KAMERA</span>
                    <span class="group-hover:translate-x-1 transition-transform">→</span>
                </button>
            </div>

            <!-- Upload Section -->
            <div id="section-upload" class="flex flex-col gap-4 border-t-4 border-black pt-8 relative z-10">
                <h2 class="font-bold uppercase tracking-widest text-xs">UNGGAH GAMBAR LOKAL</h2>
                <input type="file" id="image-upload" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-4 file:border-4 file:border-black file:text-xs file:font-bold file:uppercase file:tracking-widest file:bg-swiss-bg file:text-black hover:file:bg-swiss-accent hover:file:text-white transition-colors cursor-pointer bg-white border-4 border-black p-2">
            </div>

            <!-- Camera Section -->
            <div id="section-camera" class="flex flex-col gap-4 border-t-4 border-black pt-8 hidden relative z-10">
                <h2 class="font-bold uppercase tracking-widest text-xs">KAMERA PERANGKAT</h2>
                <div class="relative w-full aspect-square border-4 border-black bg-black overflow-hidden flex items-center justify-center">
                    <video id="camera-feed" autoplay playsinline class="w-full h-full object-cover hidden"></video>
                    <span id="camera-placeholder" class="text-white font-bold text-xs uppercase tracking-widest text-center px-4">Kamera Nonaktif<br><span class="text-[10px] font-normal text-gray-400 mt-2 block">Klik tombol di bawah untuk mengaktifkan</span></span>
                </div>
                <div class="flex gap-2">
                    <button id="btn-start-camera" class="flex-1 border-4 border-black bg-white px-4 py-3 font-bold uppercase text-xs tracking-widest hover:bg-black hover:text-white transition-colors">MULAI KAMERA</button>
                    <button id="btn-capture" class="flex-1 bg-swiss-accent border-4 border-black text-black px-4 py-3 font-bold uppercase text-xs tracking-widest hover:bg-black hover:text-white transition-colors hidden">AMBIL FOTO</button>
                </div>
            </div>
            
            <button id="btn-classify" class="mt-auto bg-black border-4 border-black text-white px-8 py-5 font-black uppercase tracking-widest text-sm hover:bg-swiss-accent hover:text-black transition-colors duration-200 w-full disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-black disabled:hover:text-white relative z-10 focus-visible:outline-2 focus-visible:outline-swiss-accent focus-visible:outline-offset-4">
                PROSES KLASIFIKASI
            </button>
        </div>

        <!-- Result / Preview View -->
        <div class="md:w-2/3 p-8 md:p-16 flex flex-col items-center justify-center relative bg-swiss-bg swiss-grid-pattern">
            <div class="w-full max-w-lg aspect-square border-4 border-black relative bg-white flex items-center justify-center shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] mb-12">
                <img id="image-preview" class="w-full h-full object-cover hidden" alt="Preview">
                
                <div id="preview-placeholder" class="text-center">
                    <div class="w-16 h-16 border-4 border-black rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="3" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"></path></svg>
                    </div>
                    <span class="font-bold uppercase tracking-widest text-sm text-gray-500">BELUM ADA GAMBAR</span>
                </div>
                
                <!-- Loading Overlay -->
                <div id="loading-overlay" class="absolute inset-0 bg-black/90 flex flex-col items-center justify-center text-white hidden z-20">
                    <div class="w-16 h-16 border-4 border-white border-t-swiss-accent rounded-none animate-spin mb-6"></div>
                    <span class="font-bold uppercase tracking-widest text-xs animate-pulse">MENJALANKAN MODEL TENSORFLOW.JS...</span>
                </div>
                
                <!-- Scanner Line Animation -->
                <div id="scanner-line" class="absolute top-0 left-0 w-full h-1 bg-swiss-accent hidden z-10" style="box-shadow: 0 0 10px 2px #dcf259"></div>
            </div>

            <!-- Result Box -->
            <div id="result-box" class="w-full max-w-lg border-4 border-black p-6 bg-white shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hidden transition-all duration-300 transform translate-y-0 opacity-100">
                <div class="flex justify-between items-center mb-6 border-b-4 border-black pb-4">
                    <div class="font-bold uppercase tracking-widest text-xs text-gray-500">HASIL ANALISIS</div>
                    <div class="font-bold uppercase tracking-widest text-[10px] bg-black text-white px-2 py-1">CNN MODEL v2</div>
                </div>
                
                <div class="flex justify-between items-end mb-4">
                    <div>
                        <div class="font-bold text-xs uppercase tracking-widest mb-1">PREDIKSI KELAS</div>
                        <h2 id="result-class" class="font-black uppercase tracking-tighter text-4xl sm:text-5xl leading-none break-words">SEHAT</h2>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-xs uppercase tracking-widest mb-1">AKURASI</div>
                        <span id="result-confidence" class="font-black text-3xl sm:text-4xl">98%</span>
                    </div>
                </div>
                <div class="w-full bg-gray-200 h-6 border-4 border-black relative">
                    <div id="confidence-bar" class="bg-swiss-accent h-full transition-all duration-1000 ease-out" style="width: 0%"></div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Konfigurasi Label - Sesuaikan dengan urutan model.h5 saat di-train
        const LABELS = ['Bercak Daun', 'Busuk Bakteri', 'Sehat']; 
        
        let model = null;
        let isModelLoading = true;
        
        // DOM Elements
        const btnUpload = document.getElementById('btn-upload');
        const btnCamera = document.getElementById('btn-camera');
        const sectionUpload = document.getElementById('section-upload');
        const sectionCamera = document.getElementById('section-camera');
        const imageUpload = document.getElementById('image-upload');
        const imagePreview = document.getElementById('image-preview');
        const previewPlaceholder = document.getElementById('preview-placeholder');
        const btnClassify = document.getElementById('btn-classify');
        const loadingOverlay = document.getElementById('loading-overlay');
        const scannerLine = document.getElementById('scanner-line');
        const resultBox = document.getElementById('result-box');
        const resultClass = document.getElementById('result-class');
        const resultConfidence = document.getElementById('result-confidence');
        const confidenceBar = document.getElementById('confidence-bar');
        
        // Camera Elements
        const cameraFeed = document.getElementById('camera-feed');
        const cameraPlaceholder = document.getElementById('camera-placeholder');
        const btnStartCamera = document.getElementById('btn-start-camera');
        const btnCapture = document.getElementById('btn-capture');
        let stream = null;

        // Load TensorFlow.js Model
        async function loadModel() {
            try {
                btnClassify.innerText = "MEMUAT MODEL...";
                btnClassify.disabled = true;
                
                // Pastikan path ke model.json benar
                model = await tf.loadGraphModel('/tfjs_model/model.json');
                console.log("Model loaded successfully");
                
                isModelLoading = false;
                btnClassify.innerText = "PROSES KLASIFIKASI";
                btnClassify.disabled = false;
            } catch (error) {
                console.error("Error loading model:", error);
                btnClassify.innerText = "GAGAL MEMUAT MODEL";
                alert("Gagal memuat model. Pastikan folder tfjs_model ada di dalam folder public.");
            }
        }
        
        // Initialize Model
        loadModel();

        // UI Tabs Switching
        btnUpload.addEventListener('click', () => {
            btnUpload.classList.add('bg-black', 'text-white');
            btnUpload.classList.remove('bg-transparent', 'text-black');
            btnCamera.classList.remove('bg-black', 'text-white');
            btnCamera.classList.add('bg-transparent', 'text-black');
            
            sectionUpload.classList.remove('hidden');
            sectionCamera.classList.add('hidden');
            stopCamera();
        });

        btnCamera.addEventListener('click', () => {
            btnCamera.classList.add('bg-black', 'text-white');
            btnCamera.classList.remove('bg-transparent', 'text-black');
            btnUpload.classList.remove('bg-black', 'text-white');
            btnUpload.classList.add('bg-transparent', 'text-black');
            
            sectionCamera.classList.remove('hidden');
            sectionUpload.classList.add('hidden');
        });

        // Handle Image Upload
        imageUpload.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                    previewPlaceholder.classList.add('hidden');
                    hideResult();
                }
                reader.readAsDataURL(file);
            }
        });

        // Camera Logic
        async function startCamera() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { facingMode: 'environment' } 
                });
                cameraFeed.srcObject = stream;
                cameraFeed.classList.remove('hidden');
                cameraPlaceholder.classList.add('hidden');
                btnStartCamera.classList.add('hidden');
                btnCapture.classList.remove('hidden');
            } catch (err) {
                console.error("Error accessing camera:", err);
                alert("Tidak dapat mengakses kamera. Pastikan izin kamera telah diberikan di browser.");
            }
        }

        function stopCamera() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
            cameraFeed.classList.add('hidden');
            cameraPlaceholder.classList.remove('hidden');
            btnStartCamera.classList.remove('hidden');
            btnCapture.classList.add('hidden');
        }

        btnStartCamera.addEventListener('click', startCamera);

        btnCapture.addEventListener('click', () => {
            if (!stream) return;
            
            // Buat canvas untuk mengambil frame dari video
            const canvas = document.createElement('canvas');
            canvas.width = cameraFeed.videoWidth;
            canvas.height = cameraFeed.videoHeight;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(cameraFeed, 0, 0, canvas.width, canvas.height);
            
            // Set frame sebagai preview
            imagePreview.src = canvas.toDataURL('image/jpeg');
            imagePreview.classList.remove('hidden');
            previewPlaceholder.classList.add('hidden');
            hideResult();
        });

        function hideResult() {
            resultBox.classList.add('hidden');
            resultBox.classList.remove('opacity-100', 'translate-y-0');
            resultBox.classList.add('opacity-0', 'translate-y-4');
        }

        // Classification Process
        btnClassify.addEventListener('click', async () => {
            if (isModelLoading || !model) {
                alert("Model masih dalam proses dimuat. Silakan tunggu sebentar.");
                return;
            }
            if (imagePreview.classList.contains('hidden') || !imagePreview.src) {
                alert("Silakan unggah gambar atau ambil foto terlebih dahulu.");
                return;
            }

            // Tampilkan state loading
            loadingOverlay.classList.remove('hidden');
            hideResult();
            
            // Efek scanner
            scannerLine.classList.remove('hidden');
            scannerLine.style.animation = "scan 2s linear infinite";

            try {
                // Beri waktu UI untuk update sebelum memblokir thread dengan proses prediksi
                await new Promise(resolve => setTimeout(resolve, 100));

                // 1. Ubah gambar ke bentuk tensor
                let tensor = tf.browser.fromPixels(imagePreview);
                
                // 2. Resize ke ukuran input model (224x224 biasanya untuk ResNet/MobileNet/Custom CNN)
                let resized = tf.image.resizeBilinear(tensor, [224, 224]);
                
                // 3. Normalisasi piksel (bergantung pada saat training: biasanya /255.0)
                let normalized = resized.div(255.0);
                
                // 4. Expand dimensi menjadi batch (e.g., [1, 224, 224, 3])
                let batched = normalized.expandDims(0);

                // Jalankan prediksi
                const predictions = await model.predict(batched).data();
                
                // Cari index dengan probabilitas tertinggi
                const maxIndex = predictions.indexOf(Math.max(...predictions));
                const confidence = (predictions[maxIndex] * 100).toFixed(2);
                let predictedClass = LABELS[maxIndex] || `Class ${maxIndex}`;

                // Tampilkan hasil
                resultClass.innerText = predictedClass;
                
                // Ubah warna text sesuai label (Swiss style)
                if (predictedClass.toLowerCase().includes('sehat')) {
                    resultClass.className = "font-black uppercase tracking-tighter text-4xl sm:text-5xl text-green-500 leading-none break-words";
                    confidenceBar.className = "bg-green-500 h-full transition-all duration-1000 ease-out";
                } else if (predictedClass.toLowerCase().includes('bercak')) {
                    resultClass.className = "font-black uppercase tracking-tighter text-4xl sm:text-5xl text-orange-500 leading-none break-words";
                    confidenceBar.className = "bg-orange-500 h-full transition-all duration-1000 ease-out";
                } else {
                    resultClass.className = "font-black uppercase tracking-tighter text-4xl sm:text-5xl text-red-600 leading-none break-words";
                    confidenceBar.className = "bg-red-600 h-full transition-all duration-1000 ease-out";
                }

                resultConfidence.innerText = `${confidence}%`;
                
                // Reset bar width for animation
                confidenceBar.style.width = `0%`;
                
                // Hapus loading overlay
                loadingOverlay.classList.add('hidden');
                scannerLine.classList.add('hidden');
                
                // Tampilkan kotak hasil dengan animasi
                resultBox.classList.remove('hidden');
                
                // Trigger reflow & animate in
                void resultBox.offsetWidth;
                resultBox.classList.remove('opacity-0', 'translate-y-4');
                resultBox.classList.add('opacity-100', 'translate-y-0');
                
                // Animate bar
                setTimeout(() => {
                    confidenceBar.style.width = `${confidence}%`;
                }, 300);

                // Bersihkan tensor untuk mencegah memory leak
                tf.dispose([tensor, resized, normalized, batched]);

            } catch (error) {
                console.error("Kesalahan saat klasifikasi:", error);
                loadingOverlay.classList.add('hidden');
                scannerLine.classList.add('hidden');
                alert("Terjadi kesalahan saat memproses gambar dengan model.");
            }
        });
    </script>

    <style>
        @keyframes scan {
            0% { top: 0%; }
            50% { top: 100%; }
            100% { top: 0%; }
        }
    </style>
</body>
</html>
