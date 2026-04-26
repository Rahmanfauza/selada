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
</head>
<body class="bg-swiss-bg text-swiss-fg font-sans antialiased overflow-x-hidden selection:bg-swiss-accent selection:text-swiss-bg">
    <!-- Noise Texture Overlay -->
    <div class="swiss-noise"></div>

    <!-- Navigation -->
    <nav class="border-b-4 border-black flex flex-col md:flex-row items-stretch sticky top-0 bg-swiss-bg z-50">
        <div class="p-4 md:p-6 md:w-1/4 border-b-4 md:border-b-0 md:border-r-4 border-black flex items-center">
            <span class="font-black uppercase tracking-tighter text-2xl flex items-center gap-2">
                <span class="w-4 h-4 bg-swiss-accent block"></span>
                SELADA.AI
            </span>
        </div>
        <div class="flex-1 flex flex-col md:flex-row">
            <a href="#about" class="p-4 md:p-6 flex-1 border-b-4 md:border-b-0 md:border-r-4 border-black font-bold uppercase tracking-widest text-sm hover:bg-swiss-accent hover:text-swiss-bg transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-swiss-accent focus-visible:outline-offset-[-4px]">
                01. Tentang
            </a>
            <a href="#features" class="p-4 md:p-6 flex-1 border-b-4 md:border-b-0 md:border-r-4 border-black font-bold uppercase tracking-widest text-sm hover:bg-swiss-accent hover:text-swiss-bg transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-swiss-accent focus-visible:outline-offset-[-4px]">
                02. Sistem
            </a>
            <a href="#faq" class="p-4 md:p-6 flex-1 border-b-4 md:border-b-0 md:border-r-4 border-black font-bold uppercase tracking-widest text-sm hover:bg-swiss-accent hover:text-swiss-bg transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-swiss-accent focus-visible:outline-offset-[-4px]">
                03. Data
            </a>
            <div class="flex flex-col md:flex-row md:w-auto w-full">
                @auth
                    <a href="{{ url('/dashboard') }}" class="p-4 md:p-6 bg-black text-white font-bold uppercase tracking-widest text-sm hover:bg-swiss-accent transition-colors duration-200 flex-1 text-center md:text-left focus-visible:outline-2 focus-visible:outline-swiss-accent focus-visible:outline-offset-[-4px]">Dashboard</a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="p-4 md:p-6 bg-swiss-bg text-black font-bold uppercase tracking-widest text-sm hover:bg-swiss-accent hover:text-white transition-colors duration-200 flex-1 border-b-4 md:border-b-0 md:border-r-4 border-black text-center md:text-left focus-visible:outline-2 focus-visible:outline-swiss-accent focus-visible:outline-offset-[-4px]">Log in</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="p-4 md:p-6 bg-black text-white font-bold uppercase tracking-widest text-sm hover:bg-swiss-accent transition-colors duration-200 flex-1 text-center md:text-left focus-visible:outline-2 focus-visible:outline-swiss-accent focus-visible:outline-offset-[-4px]">Register</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="border-b-4 border-black flex flex-col lg:flex-row min-h-[80vh]">
        <div class="lg:w-7/12 p-8 md:p-16 lg:border-r-4 border-black flex flex-col justify-center relative overflow-hidden swiss-grid-pattern">
            <div class="relative z-10">
                <span class="inline-block bg-swiss-accent text-swiss-bg font-black uppercase tracking-widest text-xs px-3 py-1 mb-8">V2.0 SYSTEM</span>
                <h1 class="font-black uppercase tracking-tighter text-6xl md:text-8xl lg:text-[9rem] leading-[0.85] mb-8">
                    DETEKSI<br>
                    DAUN<br>
                    <span class="text-swiss-accent">SELADA.</span>
                </h1>
                <p class="font-medium text-lg md:text-2xl max-w-xl leading-snug">
                    PLATFORM CERDAS BERBASIS DEEP LEARNING UNTUK MENGIDENTIFIKASI KESEHATAN DAN PENYAKIT PADA TANAMAN SECARA OBJEKTIF DAN PRESISI.
                </p>
                
                <div class="mt-12 flex flex-wrap gap-4">
                    <a href="/klasifikasi" class="bg-black text-white px-8 py-4 font-bold uppercase tracking-widest text-sm hover:bg-swiss-accent hover:text-black hover:-translate-y-1 transition-all duration-200 inline-flex items-center gap-2 focus-visible:outline-2 focus-visible:outline-swiss-accent focus-visible:outline-offset-4">
                        MULAI ANALISIS
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="3" d="M5 12h14M12 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="lg:w-5/12 bg-swiss-muted p-8 md:p-16 flex flex-col relative swiss-diagonal">
            <div class="flex-1 flex items-center justify-center">
                <!-- Abstract Geometric representation of analysis -->
                <div class="relative w-full aspect-square max-w-md">
                    <div class="absolute inset-0 border-4 border-black bg-swiss-bg transform -translate-x-4 translate-y-4"></div>
                    <div class="absolute inset-0 border-4 border-black bg-swiss-accent transform translate-x-4 -translate-y-4 flex items-center justify-center p-4 sm:p-8">
                        <img src="https://images.unsplash.com/photo-1622316492376-78cb580bd7f5?q=80&w=600&auto=format&fit=crop" alt="Selada" class="w-full h-full object-cover grayscale contrast-125 mix-blend-multiply">
                        <div class="absolute inset-0 border-4 border-black m-4"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-full border-4 border-black flex items-center justify-center bg-swiss-bg">
                                <span class="font-black text-3xl sm:text-4xl">98%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-12 border-t-4 border-black pt-4 flex justify-between items-end relative z-10 bg-swiss-muted/80 backdrop-blur-sm p-4">
                <div>
                    <div class="font-bold uppercase tracking-widest text-xs mb-1">METODE</div>
                    <div class="font-black text-lg sm:text-xl uppercase">CONVOLUTIONAL NEURAL NETWORK</div>
                </div>
            </div>
        </div>
    </main>

    <!-- Features / System -->
    <section id="features" class="border-b-4 border-black flex flex-col md:flex-row">
        <div class="md:w-1/4 p-8 md:p-12 border-b-4 md:border-b-0 md:border-r-4 border-black bg-swiss-accent text-swiss-bg">
            <h2 class="font-black uppercase tracking-tighter text-5xl md:text-6xl break-words leading-[0.9]">
                02.<br>
                SISTEM<br>
                KAPABILITAS
            </h2>
        </div>
        
        <div class="md:w-3/4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
            <!-- Feature 1 -->
            <div class="p-8 border-b-4 md:border-b-0 md:border-r-4 lg:border-b-0 border-black group hover:bg-black hover:text-white transition-colors duration-200">
                <div class="w-12 h-12 border-4 border-black rounded-full flex items-center justify-center mb-8 group-hover:border-swiss-accent group-hover:bg-swiss-accent transition-colors duration-200">
                    <svg class="w-5 h-5 group-hover:text-black transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="3"/><line x1="12" y1="16" x2="12" y2="12" stroke-width="3"/><line x1="12" y1="8" x2="12.01" y2="8" stroke-width="3"/></svg>
                </div>
                <h3 class="font-black uppercase tracking-tight text-2xl mb-4 group-hover:text-swiss-accent transition-colors">ANALISIS REAL-TIME</h3>
                <p class="font-medium text-sm leading-relaxed">
                    Unggah gambar daun selada dan dapatkan hasil klasifikasi penyakit dalam hitungan detik tanpa waktu tunggu.
                </p>
            </div>
            
            <!-- Feature 2 -->
            <div class="p-8 border-b-4 md:border-b-0 lg:border-r-4 border-black group hover:bg-black hover:text-white transition-colors duration-200">
                <div class="w-12 h-12 border-4 border-black flex items-center justify-center mb-8 group-hover:border-swiss-accent group-hover:bg-swiss-accent transition-colors duration-200 transform group-hover:rotate-45">
                    <svg class="w-5 h-5 group-hover:text-black transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12" stroke-width="3"/></svg>
                </div>
                <h3 class="font-black uppercase tracking-tight text-2xl mb-4 group-hover:text-swiss-accent transition-colors">DEEP LEARNING</h3>
                <p class="font-medium text-sm leading-relaxed">
                    Menggunakan model arsitektur CNN yang dilatih dengan ribuan dataset daun selada untuk mendeteksi pola penyakit mikro.
                </p>
            </div>
            
            <!-- Feature 3 -->
            <div class="p-8 group hover:bg-black hover:text-white transition-colors duration-200">
                <div class="w-12 h-12 border-4 border-black flex items-center justify-center mb-8 group-hover:border-swiss-accent group-hover:bg-swiss-accent transition-colors duration-200">
                    <svg class="w-5 h-5 group-hover:text-black transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" stroke-width="3"/><polyline points="14 2 14 8 20 8" stroke-width="3"/><line x1="16" y1="13" x2="8" y2="13" stroke-width="3"/><line x1="16" y1="17" x2="8" y2="17" stroke-width="3"/><polyline points="10 9 9 9 8 9" stroke-width="3"/></svg>
                </div>
                <h3 class="font-black uppercase tracking-tight text-2xl mb-4 group-hover:text-swiss-accent transition-colors">LAPORAN DETAIL</h3>
                <p class="font-medium text-sm leading-relaxed">
                    Setiap hasil analisis dilengkapi dengan tingkat akurasi dan rekomendasi penanganan agrikultur yang terukur.
                </p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="border-b-4 border-black flex flex-col lg:flex-row bg-swiss-muted swiss-dots">
        <div class="lg:w-1/2 p-8 md:p-16 lg:border-r-4 border-black bg-swiss-bg">
            <div class="font-bold uppercase tracking-widest text-swiss-accent text-sm mb-4">01. TENTANG PROYEK</div>
            <h2 class="font-black uppercase tracking-tighter text-5xl md:text-6xl mb-8 leading-[0.9]">
                IDENTIFIKASI<br>
                KESEHATAN<br>
                TANAMAN
            </h2>
            <div class="space-y-6 font-medium text-lg max-w-xl">
                <p>Website ini didedikasikan untuk membantu petani modern dan peneliti agrikultur dalam mengidentifikasi masalah kesehatan pada tanaman selada (Lactuca sativa).</p>
                <p>Dengan memanfaatkan teknologi kecerdasan buatan, kami mengkategorikan kondisi daun menjadi berbagai kelas seperti Sehat, Bercak Daun, Busuk Bakteri, secara objektif dan sistematis.</p>
            </div>
            <a href="#dokumentasi" class="mt-8 inline-block border-4 border-black px-8 py-4 font-bold uppercase tracking-widest text-sm hover:bg-swiss-accent hover:border-swiss-accent hover:text-white transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-swiss-accent focus-visible:outline-offset-4">
                BACA DOKUMENTASI
            </a>
        </div>
        <div class="lg:w-1/2 p-8 md:p-16 flex items-center justify-center">
            <div class="w-full max-w-lg aspect-video border-4 border-black bg-black text-white p-8 flex flex-col justify-between hover:bg-swiss-accent transition-colors duration-300 group">
                <div class="flex justify-between items-start">
                    <span class="font-black text-4xl group-hover:rotate-90 transition-transform duration-300 origin-center inline-block">+</span>
                    <span class="font-bold uppercase tracking-widest text-xs border border-white px-2 py-1">LACTUCA SATIVA</span>
                </div>
                <h3 class="font-black uppercase tracking-tighter text-5xl md:text-6xl text-right leading-[0.85]">
                    OBJECTIVE<br>ANALYSIS
                </h3>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black text-white flex flex-col md:flex-row">
        <div class="md:w-1/2 p-8 md:p-16 border-b-4 md:border-b-0 md:border-r-4 border-white/20">
            <h2 class="font-black uppercase tracking-tighter text-4xl md:text-6xl mb-4 text-swiss-accent">SELADA.AI</h2>
            <p class="font-medium text-sm max-w-sm text-gray-400">
                PLATFORM ANALISIS VISUAL UNTUK AGRIKULTUR CERDAS DAN KLASIFIKASI DAUN SELADA PRESISI TINGGI.
            </p>
        </div>
        <div class="md:w-1/2 flex flex-col sm:flex-row">
            <div class="sm:w-1/2 p-8 md:p-16 sm:border-r-4 border-b-4 sm:border-b-0 border-white/20">
                <h4 class="font-bold uppercase tracking-widest text-xs mb-6 text-gray-500">NAVIGASI</h4>
                <ul class="space-y-4">
                    <li><a href="#" class="font-bold uppercase text-sm hover:text-swiss-accent transition-colors flex items-center justify-between group focus-visible:outline-2 focus-visible:outline-swiss-accent">BERANDA <span class="opacity-0 group-hover:opacity-100 transition-opacity">→</span></a></li>
                    <li><a href="#about" class="font-bold uppercase text-sm hover:text-swiss-accent transition-colors flex items-center justify-between group focus-visible:outline-2 focus-visible:outline-swiss-accent">TENTANG SISTEM <span class="opacity-0 group-hover:opacity-100 transition-opacity">→</span></a></li>
                    <li><a href="#features" class="font-bold uppercase text-sm hover:text-swiss-accent transition-colors flex items-center justify-between group focus-visible:outline-2 focus-visible:outline-swiss-accent">FITUR ANALISIS <span class="opacity-0 group-hover:opacity-100 transition-opacity">→</span></a></li>
                </ul>
            </div>
            <div class="sm:w-1/2 p-8 md:p-16 flex flex-col justify-between">
                <div>
                    <h4 class="font-bold uppercase tracking-widest text-xs mb-6 text-gray-500">LEGAL</h4>
                    <ul class="space-y-4">
                        <li><a href="#" class="font-bold uppercase text-sm hover:text-swiss-accent transition-colors focus-visible:outline-2 focus-visible:outline-swiss-accent">PRIVASI</a></li>
                        <li><a href="#" class="font-bold uppercase text-sm hover:text-swiss-accent transition-colors focus-visible:outline-2 focus-visible:outline-swiss-accent">KETENTUAN</a></li>
                    </ul>
                </div>
                <div class="mt-12 font-medium text-xs text-gray-500">
                    &copy; {{ date('Y') }} SELADA.AI.<br>SWISS INTERNATIONAL DESIGN.
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
