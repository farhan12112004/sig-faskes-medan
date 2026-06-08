<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <title>MediGIS Faskes Medan Kota</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at 10% 15%, rgba(13, 148, 136, 0.07) 0%, transparent 40%),
                radial-gradient(circle at 90% 85%, rgba(14, 165, 233, 0.05) 0%, transparent 45%),
                #f8fafc;
        }

        .premium-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .hover-lift {
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .hover-lift:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow: 0 30px 60px -15px rgba(15, 23, 42, 0.08);
        }

        .hero-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            opacity: 0.96;
            filter: contrast(1.03) saturate(1.08);
        }

        .hero-soft-overlay {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(
                    to top,
                    rgba(15, 23, 42, 0.10),
                    rgba(255, 255, 255, 0.02),
                    rgba(255, 255, 255, 0.01)
                );
        }

        .map-bg {
            background:
                repeating-linear-gradient(0deg, transparent 0 39px, rgba(148, 163, 184, 0.15) 40px),
                repeating-linear-gradient(90deg, transparent 0 39px, rgba(148, 163, 184, 0.15) 40px),
                rgba(255, 255, 255, 0.20);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .pulse-dot {
            position: relative;
        }

        .pulse-dot::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background: inherit;
            border-radius: inherit;
            animation: pulse-ring 2s cubic-bezier(0.215, 0.610, 0.355, 1) infinite;
        }

        @keyframes pulse-ring {
            0% {
                transform: scale(0.5);
                opacity: 1;
            }

            80%, 100% {
                transform: scale(2.5);
                opacity: 0;
            }
        }

        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .mobile-menu.show {
            max-height: 420px;
            opacity: 1;
        }
    </style>
</head>

<body class="text-slate-800 antialiased min-h-screen flex flex-col justify-between">

<header class="max-w-7xl w-full mx-auto px-4 sm:px-6 py-5">
    <div class="flex items-center justify-between gap-4">
        <a href="/" class="flex items-center gap-3.5 group min-w-0">
            <div class="w-11 h-11 rounded-2xl bg-teal-600 text-white flex items-center justify-center shadow-lg shadow-teal-600/20 group-hover:bg-teal-700 transition-colors duration-300 shrink-0">
                <i class="fa-solid fa-heart-pulse text-lg animate-pulse"></i>
            </div>

            <div class="min-w-0">
                <h1 class="text-lg font-bold text-slate-900 tracking-tight leading-tight truncate">MediGIS</h1>
                <p class="text-xs font-medium text-slate-400 tracking-wide truncate">Faskes Medan Kota</p>
            </div>
        </a>

        <nav class="hidden lg:flex items-center gap-3 bg-white/70 backdrop-blur-md p-1.5 border border-slate-200/60 rounded-2xl shadow-sm">
            <a href="#fitur" class="px-4 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-teal-600 transition-colors">Fitur</a>
            <a href="#alur" class="px-4 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-teal-600 transition-colors">Alur</a>
            <a href="#contact" class="px-4 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-teal-600 transition-colors">Contact Us</a>
            <a href="/peta" class="px-4 py-2 rounded-xl text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200/80 transition-all">Lihat Peta</a>
            <a href="/login" class="px-4 py-2 rounded-xl text-sm font-semibold bg-teal-600 text-white hover:bg-teal-700 shadow-md shadow-teal-600/10 transition-all">Login</a>
        </nav>

        <button
            type="button"
            onclick="toggleMobileMenu()"
            class="lg:hidden w-11 h-11 rounded-2xl bg-white border border-slate-200 text-slate-700 shadow-sm flex items-center justify-center hover:bg-slate-50 transition"
            aria-label="Buka menu"
        >
            <i id="mobileMenuIcon" class="fa-solid fa-bars text-lg"></i>
        </button>
    </div>

    <div id="mobileMenu" class="mobile-menu lg:hidden mt-4">
        <div class="bg-white/90 backdrop-blur-md border border-slate-200 rounded-3xl p-3 shadow-lg space-y-2">
            <a href="#fitur" onclick="closeMobileMenu()" class="block px-4 py-3 rounded-2xl text-sm font-semibold text-slate-600 hover:bg-teal-50 hover:text-teal-700 transition">Fitur</a>
            <a href="#alur" onclick="closeMobileMenu()" class="block px-4 py-3 rounded-2xl text-sm font-semibold text-slate-600 hover:bg-teal-50 hover:text-teal-700 transition">Alur</a>
            <a href="#contact" onclick="closeMobileMenu()" class="block px-4 py-3 rounded-2xl text-sm font-semibold text-slate-600 hover:bg-teal-50 hover:text-teal-700 transition">Contact Us</a>
            <a href="/peta" class="block px-4 py-3 rounded-2xl text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Lihat Peta</a>
            <a href="/login" class="block px-4 py-3 rounded-2xl text-sm font-semibold bg-teal-600 text-white hover:bg-teal-700 transition">Login</a>
        </div>
    </div>
</header>

<main class="max-w-7xl w-full mx-auto px-4 sm:px-6 pb-16 space-y-8">

    <!-- HERO SECTION -->
    <section class="premium-card rounded-[28px] sm:rounded-[38px] shadow-xl shadow-slate-200/40 overflow-hidden border border-slate-200/70">
        <div class="grid lg:grid-cols-[0.95fr_1.05fr] gap-0">

            <div class="p-6 sm:p-10 lg:p-16 flex flex-col justify-center">
                <div class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-full bg-teal-50 border border-teal-100/80 text-teal-700 text-[11px] sm:text-xs font-semibold tracking-wide w-fit mb-6 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-teal-500 animate-ping"></span>
                    Web-Based Healthcare Geographic Information System
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-[42px] leading-[1.15] font-bold text-slate-900 tracking-tight">
                    Pemetaan fasilitas kesehatan berbasis <span class="text-teal-600">WebGIS</span>.
                </h2>

                <p class="text-sm sm:text-base text-slate-500 leading-relaxed mt-6 max-w-xl">
                    Sistem informasi geografis modern untuk visualisasi sebaran fasilitas kesehatan di Kecamatan Medan Kota. Dilengkapi instrumen analisis spasial berupa rute terdekat, batas administrasi wilayah, hingga zona jangkauan buffer.
                </p>

                <div class="flex flex-col sm:flex-row gap-3.5 mt-8">
                    <a href="/peta" class="inline-flex items-center justify-center px-6 py-3.5 bg-teal-600 hover:bg-teal-700 text-white rounded-2xl text-sm font-semibold shadow-lg shadow-teal-600/20 hover:shadow-teal-600/30 transition-all duration-300 transform hover:-translate-y-0.5 w-full sm:w-auto">
                        <i class="fa-solid fa-map-location-dot mr-2.5 text-base"></i>
                        Eksplorasi Peta WebGIS
                    </a>

                    <a href="/login" class="inline-flex items-center justify-center px-6 py-3.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 hover:border-slate-300 rounded-2xl text-sm font-semibold shadow-sm transition-all duration-300 transform hover:-translate-y-0.5 w-full sm:w-auto">
                        <i class="fa-solid fa-user-shield mr-2.5 text-teal-600"></i>
                        Dashboard Admin
                    </a>
                </div>

                <div class="grid grid-cols-1 xs:grid-cols-3 sm:grid-cols-3 gap-4 mt-10 sm:mt-12 pt-8 border-t border-slate-100 max-w-xl">
                    <div class="p-4 sm:p-2 bg-white/50 sm:bg-transparent rounded-2xl sm:rounded-none border sm:border-0 border-slate-100">
                        <p id="statFaskes" class="text-3xl font-bold text-slate-900 tracking-tight">0</p>
                        <p class="text-xs font-medium text-slate-400 mt-1 uppercase tracking-wider">Fasilitas Aktif</p>
                    </div>

                    <div class="p-4 sm:p-2 bg-white/50 sm:bg-transparent rounded-2xl sm:rounded-none border sm:border-0 border-slate-100">
                        <p id="statPolygon" class="text-3xl font-bold text-slate-900 tracking-tight">0</p>
                        <p class="text-xs font-medium text-slate-400 mt-1 uppercase tracking-wider">Batas Wilayah</p>
                    </div>

                    <div class="p-4 sm:p-2 bg-white/50 sm:bg-transparent rounded-2xl sm:rounded-none border sm:border-0 border-slate-100">
                        <p class="text-3xl font-bold text-teal-600 tracking-tight flex items-center gap-1">Spatial</p>
                        <p class="text-xs font-medium text-slate-400 mt-1 uppercase tracking-wider">Engine Basisdata</p>
                    </div>
                </div>
            </div>

            <div class="relative bg-slate-50/30 p-2 sm:p-3 lg:p-4 flex items-stretch justify-center border-t lg:border-t-0 lg:border-l border-slate-200/60">
                <div class="relative w-full h-full min-h-[360px] sm:min-h-[460px] lg:min-h-[520px] rounded-[24px] sm:rounded-[30px] overflow-hidden shadow-xl border border-slate-200/40 bg-slate-200 group">

                    <img
                        src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1800&q=95"
                        alt="Healthcare facility"
                        class="hero-image group-hover:scale-105 transition-transform duration-700 ease-out"
                    >

                    <div class="hero-soft-overlay"></div>

                    <div class="absolute top-4 sm:top-5 left-4 sm:left-5 right-4 sm:right-5 flex items-center justify-between gap-3 z-10">
                        <div class="bg-white/22 backdrop-blur-md border border-white/35 rounded-2xl px-4 sm:px-5 py-3 sm:py-4 shadow-sm">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-teal-500">Live Dashboard</p>
                            <p class="text-sm font-bold text-slate-900 mt-0.5">Kec. Medan Kota</p>
                        </div>

                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-white/22 backdrop-blur-md border border-white/35 flex items-center justify-center text-teal-600 shadow-sm">
                            <i class="fa-solid fa-layer-group text-base"></i>
                        </div>
                    </div>

                    <div class="absolute left-4 sm:left-5 right-4 sm:right-5 bottom-4 sm:bottom-5 grid sm:grid-cols-[1fr_1.2fr] gap-4 items-end z-10">
                        <div class="map-bg relative h-[170px] sm:h-[190px] rounded-[24px] overflow-hidden border border-white/30 shadow-lg hidden sm:block">
                            <div class="absolute w-28 h-28 rounded-full border border-teal-500/40 bg-teal-400/12 left-[20%] top-[15%]"></div>
                            <div class="absolute w-24 h-24 rounded-full border border-amber-500/40 bg-amber-400/12 left-[45%] top-[42%]"></div>

                            <span class="pulse-dot w-3.5 h-3.5 rounded-full bg-teal-600 absolute left-[35%] top-[35%] border-2 border-white shadow shadow-black/20"></span>
                            <span class="pulse-dot w-3.5 h-3.5 rounded-full bg-amber-500 absolute left-[58%] top-[55%] border-2 border-white shadow shadow-black/20"></span>
                            <span class="w-3.5 h-3.5 rounded-full bg-rose-500 absolute left-[25%] top-[72%] border-2 border-white shadow shadow-black/20"></span>

                            <div class="absolute bottom-3 left-3 bg-slate-900/65 backdrop-blur-sm rounded-lg px-2.5 py-1 text-[10px] text-white font-medium tracking-wide">
                                Spatially Indexed
                            </div>
                        </div>

                        <div class="bg-white/25 backdrop-blur-md rounded-[24px] p-5 sm:p-6 border border-white/35 shadow-xl">
                            <div class="flex items-start gap-3.5">
                                <div class="w-11 h-11 rounded-xl bg-white/35 text-teal-700 flex items-center justify-center shrink-0 shadow-sm border border-white/30 backdrop-blur-sm">
                                    <i class="fa-solid fa-route text-sm"></i>
                                </div>

                                <div>
                                    <h4 class="text-sm font-bold text-slate-900">Analisis Proximity & Buffer</h4>
                                    <p class="text-xs text-slate-700 mt-1.5 leading-relaxed font-medium">
                                        Perhitungan jarak terdekat dan zona jangkauan fasilitas kesehatan untuk mendukung aksesibilitas layanan medis.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- FITUR SECTION -->
    <section id="fitur" class="grid md:grid-cols-3 gap-6">
        <div class="premium-card hover-lift p-7 sm:p-8 rounded-[28px] flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 border border-teal-100 flex items-center justify-center mb-6 shadow-sm">
                    <i class="fa-solid fa-hospital text-lg"></i>
                </div>

                <h3 class="text-base font-bold text-slate-900 tracking-tight">Katalog Faskes Terstruktur</h3>

                <p class="text-sm text-slate-500 leading-relaxed mt-2.5">
                    Klasifikasi data faskes mulai dari Rumah Sakit, Puskesmas, Klinik, Apotek, hingga Laboratorium Medis dalam satu sistem terintegrasi.
                </p>
            </div>
        </div>

        <div class="premium-card hover-lift p-7 sm:p-8 rounded-[28px] flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center mb-6 shadow-sm">
                    <i class="fa-solid fa-sliders text-lg"></i>
                </div>

                <h3 class="text-base font-bold text-slate-900 tracking-tight">Filter & Query Interaktif</h3>

                <p class="text-sm text-slate-500 leading-relaxed mt-2.5">
                    Pengguna dapat mencari faskes, memfilter jenis layanan, melihat marker, menentukan lokasi, dan mendapatkan rekomendasi faskes terdekat.
                </p>
            </div>
        </div>

        <div class="premium-card hover-lift p-7 sm:p-8 rounded-[28px] flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center mb-6 shadow-sm">
                    <i class="fa-solid fa-circle-nodes text-lg"></i>
                </div>

                <h3 class="text-base font-bold text-slate-900 tracking-tight">Analisis Buffer Jangkauan</h3>

                <p class="text-sm text-slate-500 leading-relaxed mt-2.5">
                    Menampilkan zona jangkauan fasilitas kesehatan sehingga pengguna dapat mengetahui lokasi berada dalam cakupan layanan faskes tertentu.
                </p>
            </div>
        </div>
    </section>

    <!-- ALUR SECTION -->
    <section id="alur" class="premium-card rounded-[32px] p-6 sm:p-10 lg:p-12 shadow-md">
        <div class="grid lg:grid-cols-[0.85fr_1.15fr] gap-10 items-center">
            <div>
                <p class="text-[10px] uppercase tracking-[0.2em] text-teal-600 font-bold">
                    Workflow Arsitektur
                </p>

                <h3 class="text-2xl font-bold text-slate-900 mt-3 tracking-tight">
                    Alur Manajemen Data Spasial Terintegrasi
                </h3>

                <p class="text-sm text-slate-500 leading-relaxed mt-4">
                    Data fasilitas kesehatan dikelola melalui sistem admin, disimpan ke basis data, lalu divisualisasikan ke dalam peta interaktif untuk mendukung analisis lokasi, rute, dan jangkauan layanan.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div class="bg-white/60 border border-slate-200/60 p-5 rounded-2xl relative group hover:border-teal-500/30 transition-colors">
                    <span class="text-xs font-bold text-slate-300 group-hover:text-teal-500 transition-colors">01</span>
                    <h5 class="text-sm font-bold text-slate-800 mt-4">Input</h5>
                    <p class="text-[11px] text-slate-400 mt-1 leading-normal">Entri data atribut dan koordinat faskes</p>
                </div>

                <div class="bg-white/60 border border-slate-200/60 p-5 rounded-2xl relative group hover:border-teal-500/30 transition-colors">
                    <span class="text-xs font-bold text-slate-300 group-hover:text-teal-500 transition-colors">02</span>
                    <h5 class="text-sm font-bold text-slate-800 mt-4">Validasi</h5>
                    <p class="text-[11px] text-slate-400 mt-1 leading-normal">Pemeriksaan data oleh administrator</p>
                </div>

                <div class="bg-white/60 border border-slate-200/60 p-5 rounded-2xl relative group hover:border-teal-500/30 transition-colors">
                    <span class="text-xs font-bold text-slate-300 group-hover:text-teal-500 transition-colors">03</span>
                    <h5 class="text-sm font-bold text-slate-800 mt-4">Kalkulasi</h5>
                    <p class="text-[11px] text-slate-400 mt-1 leading-normal">Pengolahan buffer dan titik lokasi</p>
                </div>

                <div class="bg-white/60 border border-slate-200/60 p-5 rounded-2xl relative group hover:border-teal-500/30 transition-colors">
                    <span class="text-xs font-bold text-slate-300 group-hover:text-teal-500 transition-colors">04</span>
                    <h5 class="text-sm font-bold text-slate-800 mt-4">Publikasi</h5>
                    <p class="text-[11px] text-slate-400 mt-1 leading-normal">Data ditampilkan pada WebGIS dan mobile</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT US / TEAM SECTION -->
    <section id="contact" class="premium-card rounded-[32px] p-6 sm:p-8 lg:p-12 shadow-md">
        <div class="text-center max-w-3xl mx-auto">
            <p class="text-[10px] uppercase tracking-[0.2em] text-teal-600 font-bold">
                Contact Us
            </p>

            <h3 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-3 tracking-tight">
                Tim Pengembang MediGIS
            </h3>

            <p class="text-sm text-slate-500 leading-relaxed mt-4">
                MediGIS dikembangkan oleh tim yang berfokus pada pengembangan WebGIS, mobile app, UI/UX, pengujian, dan dokumentasi sistem.
            </p>
        </div>

        <!-- GRID TEAM -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">

            <!-- FARHAN -->
            <div class="premium-card hover-lift rounded-[28px] p-6 text-center">
                <div class="relative mx-auto w-32 h-32 sm:w-36 sm:h-36 rounded-full overflow-hidden bg-slate-100 border-4 border-white shadow-xl ring-1 ring-slate-200">
                    <img
                        src="/images/team/farhan.jpg"
                        onerror="this.src='/images/team/default.jpg'"
                        alt="Foto Farhan Sadiq Alfaritzi Munthe"
                        class="w-full h-full object-cover object-center"
                    >
                </div>

                <span class="inline-flex items-center px-3 py-1 rounded-full bg-teal-50 text-teal-700 text-[11px] font-bold uppercase tracking-wide border border-teal-100 mt-5">
                    Project Manager
                </span>

                <h4 class="text-base sm:text-lg font-bold text-slate-900 mt-3 leading-snug">
                    Farhan Sadiq Alfaritzi Munthe
                </h4>

                <p class="text-sm font-semibold text-teal-700 mt-1">
                    Project Manager & Fullstack WebGIS Developer
                </p>

                <p class="text-xs text-slate-500 leading-relaxed mt-3">
                    Mengelola jalannya project serta bertanggung jawab terhadap atas keseluruhan web, backend API, database, tampilan WebGIS, integrai peta, filter, buffer, dan fitur analisis lokasi.
                </p>
            </div>

            <!-- IMANUEL -->
            <div class="premium-card hover-lift rounded-[28px] p-6 text-center">
                <div class="relative mx-auto w-32 h-32 sm:w-36 sm:h-36 rounded-full overflow-hidden bg-slate-100 border-4 border-white shadow-xl ring-1 ring-slate-200">
                    <img
                        src="/images/team/imanuel.jpg"
                        onerror="this.src='/images/team/default.jpg'"
                        alt="Foto Imanuel Reformata Hulu"
                        class="w-full h-full object-cover object-center"
                    >
                </div>

                <span class="inline-flex items-center px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-[11px] font-bold uppercase tracking-wide border border-sky-100 mt-5">
                    Web Design
                </span>

                <h4 class="text-base sm:text-lg font-bold text-slate-900 mt-3 leading-snug">
                    Imanuel Reformata Hulu
                </h4>

                <p class="text-sm font-semibold text-sky-700 mt-1">
                    Web UI/UX Designer
                </p>

                <p class="text-xs text-slate-500 leading-relaxed mt-3">
                    Mendesain tampilan web, landing page, layout dashboard, dan pengalaman pengguna agar lebih nyaman, modern, dan mudah digunakan.
                </p>
            </div>

            <!-- LUKMAN -->
            <div class="premium-card hover-lift rounded-[28px] p-6 text-center">
                <div class="relative mx-auto w-32 h-32 sm:w-36 sm:h-36 rounded-full overflow-hidden bg-slate-100 border-4 border-white shadow-xl ring-1 ring-slate-200">
                    <img
                        src="/images/team/lukman.jpg"
                        onerror="this.src='/images/team/default.jpg'"
                        alt="Foto Lukman Ramadhan"
                        class="w-full h-full object-cover object-center"
                    >
                </div>

                <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold uppercase tracking-wide border border-amber-100 mt-5">
                    Web Testing
                </span>

                <h4 class="text-base sm:text-lg font-bold text-slate-900 mt-3 leading-snug">
                    Lukman Ramadhan
                </h4>

                <p class="text-sm font-semibold text-amber-700 mt-1">
                    Web Tester & Documentation
                </p>

                <p class="text-xs text-slate-500 leading-relaxed mt-3">
                    Melakukan pengujian pada sistem web, mencatat bug, serta menyusun dokumentasi dan panduan penggunaan untuk kebutuhan presentasi maupun laporan.
                </p>
            </div>

            <!-- DIO -->
            <div class="premium-card hover-lift rounded-[28px] p-6 text-center">
                <div class="relative mx-auto w-32 h-32 sm:w-36 sm:h-36 rounded-full overflow-hidden bg-slate-100 border-4 border-white shadow-xl ring-1 ring-slate-200">
                    <img
                        src="/images/team/dio.jpg"
                        onerror="this.src='/images/team/default.jpg'"
                        alt="Foto Dio Meydistra Ginting"
                        class="w-full h-full object-cover object-center"
                    >
                </div>

                <span class="inline-flex items-center px-3 py-1 rounded-full bg-violet-50 text-violet-700 text-[11px] font-bold uppercase tracking-wide border border-violet-100 mt-5">
                    Mobile Dev
                </span>

                <h4 class="text-base sm:text-lg font-bold text-slate-900 mt-3 leading-snug">
                    Dio Meydistra Ginting
                </h4>

                <p class="text-sm font-semibold text-violet-700 mt-1">
                    Mobile App Developer
                </p>

                <p class="text-xs text-slate-500 leading-relaxed mt-3">
                    Mengembangkan aplikasi mobile dan menghubungkan aplikasi dengan API untuk menampilkan data faskes, GPS, detail lokasi, dan rekomendasi terdekat.
                </p>
            </div>

            <!-- GARRY -->
            <div class="premium-card hover-lift rounded-[28px] p-6 text-center">
                <div class="relative mx-auto w-32 h-32 sm:w-36 sm:h-36 rounded-full overflow-hidden bg-slate-100 border-4 border-white shadow-xl ring-1 ring-slate-200">
                    <img
                        src="/images/team/garry.jpg"
                        onerror="this.src='/images/team/default.jpg'"
                        alt="Foto Garry Nicholin Kacaribu"
                        class="w-full h-full object-cover object-center"
                    >
                </div>

                <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-[11px] font-bold uppercase tracking-wide border border-indigo-100 mt-5">
                    Mobile Design
                </span>

                <h4 class="text-base sm:text-lg font-bold text-slate-900 mt-3 leading-snug">
                    Garry Nicholin Kacaribu
                </h4>

                <p class="text-sm font-semibold text-indigo-700 mt-1">
                    Mobile UI/UX Designer
                </p>

                <p class="text-xs text-slate-500 leading-relaxed mt-3">
                    Mendesain tampilan dan alur aplikasi mobile agar lebih intuitif, menarik, dan sesuai dengan kebutuhan pengguna.
                </p>
            </div>

            <!-- REFANDY -->
            <div class="premium-card hover-lift rounded-[28px] p-6 text-center">
                <div class="relative mx-auto w-32 h-32 sm:w-36 sm:h-36 rounded-full overflow-hidden bg-slate-100 border-4 border-white shadow-xl ring-1 ring-slate-200">
                    <img
                        src="/images/team/fandy.jpg"
                        onerror="this.src='/images/team/fandy.jpg'"
                        alt="Foto Refandy Dawson Sinarta Sinaga"
                        class="w-full h-full object-cover object-center"
                    >
                </div>

                <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-50 text-rose-700 text-[11px] font-bold uppercase tracking-wide border border-rose-100 mt-5">
                    Mobile Tester
                </span>

                <h4 class="text-base sm:text-lg font-bold text-slate-900 mt-3 leading-snug">
                    Refandy Dawson Sinarta Sinaga
                </h4>

                <p class="text-sm font-semibold text-rose-700 mt-1">
                    Mobile Tester & Documentation
                </p>

                <p class="text-xs text-slate-500 leading-relaxed mt-3">
                    Bertugas melakukan testing aplikasi mobile, mencatat kendala, dan menyusun dokumentasi pengujian serta hasil implementasi aplikasi.
                </p>
            </div>

        </div>

        <!-- MINI CONTACT BAR -->
        <div class="mt-10 border-t border-slate-200 pt-8">
            <div class="rounded-[28px] bg-slate-50 border border-slate-200 px-5 py-6 sm:px-6 sm:py-7">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                    <div class="max-w-2xl">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-teal-600 font-bold">
                            Hubungi Kami
                        </p>
                        <h4 class="text-lg sm:text-xl font-bold text-slate-900 mt-2">
                            Terhubung langsung dengan tim MediGIS
                        </h4>
                        <p class="text-sm text-slate-500 leading-relaxed mt-2">
                            Untuk pertanyaan, demo project, atau kebutuhan dokumentasi, silakan hubungi kami melalui WhatsApp atau kunjungi Instagram project.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 lg:shrink-0">
                        <a href="https://wa.me/6287777125006?text=Halo%20Farhan%20Sadiq%20Alfaritzi%20Munthe%2C%20saya%20ingin%20bertanya%20tentang%20project%20MediGIS."
                           target="_blank"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-emerald-500 text-white text-sm font-semibold shadow-md hover:bg-emerald-600 transition">
                            <i class="fa-brands fa-whatsapp mr-2 text-base"></i>
                            WhatsApp
                        </a>

                        <a href="https://www.instagram.com/paan_mth/"
                           target="_blank"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white border border-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-100 transition">
                            <i class="fa-brands fa-instagram mr-2 text-base text-pink-500"></i>
                            Instagram
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="premium-card rounded-[32px] p-6 sm:p-10 lg:p-12 bg-gradient-to-br from-slate-900 via-slate-950 to-teal-950 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-6 border-none shadow-xl shadow-teal-950/10">
        <div class="max-w-xl">
            <h3 class="text-xl sm:text-2xl font-bold tracking-tight">
                Siap Melakukan Analisis Distribusi Medis?
            </h3>

            <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                Akses peta interaktif sekarang untuk menganalisis jangkauan, rute, dan ketersediaan sebaran fasilitas kesehatan di Kecamatan Medan Kota.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 shrink-0 w-full md:w-auto">
            <a href="/peta" class="inline-flex items-center justify-center px-6 py-3.5 bg-teal-600 hover:bg-teal-500 text-white font-semibold rounded-xl text-sm shadow-lg shadow-teal-600/10 transition-all duration-300 transform hover:-translate-y-0.5 w-full sm:w-auto">
                <i class="fa-solid fa-map-marked-alt mr-2.5"></i>
                Buka Peta Interaktif
            </a>

            <a href="/login" class="inline-flex items-center justify-center px-6 py-3.5 bg-white/10 hover:bg-white/15 text-white font-semibold border border-white/10 rounded-xl text-sm backdrop-blur transition-all duration-300 transform hover:-translate-y-0.5 w-full sm:w-auto">
                <i class="fa-solid fa-right-to-bracket mr-2.5 text-teal-400"></i>
                Masuk Sistem Admin
            </a>
        </div>
    </section>

</main>

<!-- FLOATING CONTACT BUTTONS -->
<div class="fixed right-4 bottom-4 z-50 flex flex-col gap-3">
    <a
        href="https://wa.me/6287777125006?text=Halo%20Farhan%20Sadiq%20Alfaritzi%20Munthe%2C%20saya%20ingin%20bertanya%20tentang%20project%20MediGIS."
        target="_blank"
        class="w-12 h-12 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-lg hover:bg-emerald-600 transition"
        aria-label="Hubungi WhatsApp"
    >
        <i class="fa-brands fa-whatsapp text-xl"></i>
    </a>

    <a
        href="https://www.instagram.com/paan_mth/"
        target="_blank"
        class="w-12 h-12 rounded-full bg-white border border-slate-200 text-pink-500 flex items-center justify-center shadow-lg hover:bg-slate-50 transition"
        aria-label="Kunjungi Instagram"
    >
        <i class="fa-brands fa-instagram text-xl"></i>
    </a>
</div>

<footer class="max-w-7xl w-full mx-auto px-4 sm:px-6 pb-8">
    <div class="text-center text-xs text-slate-400">
        © 2026 MediGIS Faskes Medan Kota. Sistem Informasi Geografis Fasilitas Kesehatan.
    </div>
</footer>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        const icon = document.getElementById('mobileMenuIcon');

        menu.classList.toggle('show');

        if (menu.classList.contains('show')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-xmark');
        } else {
            icon.classList.remove('fa-xmark');
            icon.classList.add('fa-bars');
        }
    }

    function closeMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        const icon = document.getElementById('mobileMenuIcon');

        menu.classList.remove('show');
        icon.classList.remove('fa-xmark');
        icon.classList.add('fa-bars');
    }

    Promise.all([
        fetch('/api/faskes').then(response => response.json()),
        fetch('/api/wilayah').then(response => response.json())
    ])
    .then(([faskesData, wilayahData]) => {
        document.getElementById('statFaskes').innerText = Array.isArray(faskesData) ? faskesData.length : 0;
        document.getElementById('statPolygon').innerText = wilayahData.features ? wilayahData.features.length : 0;
    })
    .catch(() => {
        document.getElementById('statFaskes').innerText = '-';
        document.getElementById('statPolygon').innerText = '-';
    });
</script>

</body>
</html>