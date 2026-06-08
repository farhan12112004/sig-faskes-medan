<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - MediGIS Faskes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">

    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(20,184,166,.08), transparent 30%),
                radial-gradient(circle at bottom right, rgba(14,165,233,.06), transparent 25%),
                #f7fafb;
        }

        .wrapper-card {
            background: rgba(255,255,255,.92);
            border: 1px solid #e2e8f0;
            border-radius: 28px;
            box-shadow: 0 20px 55px rgba(15, 23, 42, .08);
            overflow: hidden;
        }

        .hero-side {
            background: linear-gradient(180deg, #0f766e, #115e59);
        }

        .mini-badge {
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.12);
        }
    </style>
</head>

<body class="flex items-center justify-center px-6 py-10 text-slate-800">

    <div class="wrapper-card w-full max-w-5xl grid lg:grid-cols-[0.95fr_1fr]">

        <section class="hero-side hidden lg:flex flex-col justify-between p-10 text-white relative">
            <div>
                <div class="w-14 h-14 rounded-[18px] bg-white/15 flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-heart-pulse text-2xl"></i>
                </div>

                <p class="text-[11px] uppercase tracking-[0.18em] text-teal-100 mt-8">
                    Healthcare Geographic System
                </p>

                <h1 class="text-[28px] font-semibold mt-3 leading-tight">
                    MediGIS Faskes
                    <br>
                    Medan Kota
                </h1>

                <p class="text-sm text-teal-50 mt-4 leading-7 max-w-md">
                    Sistem pemetaan fasilitas kesehatan berbasis Laravel, Supabase, dan PostGIS untuk menampilkan titik faskes, rute, serta buffer jangkauan.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="mini-badge rounded-2xl p-4">
                    <i class="fa-solid fa-hospital text-lg mb-3"></i>
                    <p class="text-sm font-medium">Point</p>
                    <p class="text-xs text-teal-100 mt-1">Faskes</p>
                </div>

                <div class="mini-badge rounded-2xl p-4">
                    <i class="fa-solid fa-route text-lg mb-3"></i>
                    <p class="text-sm font-medium">Route</p>
                    <p class="text-xs text-teal-100 mt-1">Jalur</p>
                </div>

                <div class="mini-badge rounded-2xl p-4">
                    <i class="fa-solid fa-draw-polygon text-lg mb-3"></i>
                    <p class="text-sm font-medium">Buffer</p>
                    <p class="text-xs text-teal-100 mt-1">Jangkauan</p>
                </div>
            </div>
        </section>

        <section class="p-8 md:p-10 lg:p-12 bg-white">
            <div class="mb-8">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-teal-50 border border-teal-100 text-teal-700 text-[11px] font-medium mb-4">
                    <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                    Admin Secure Access
                </div>

                <div class="w-12 h-12 rounded-2xl bg-teal-700 text-white flex lg:hidden items-center justify-center shadow-md mb-5">
                    <i class="fa-solid fa-heart-pulse text-lg"></i>
                </div>

                <h2 class="text-[28px] font-semibold text-slate-900">
                    Login Admin
                </h2>

                <p class="text-sm text-slate-500 mt-2 leading-7">
                    Masuk untuk mengelola data faskes dan memvalidasi pengajuan dari aplikasi mobile.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/login" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Email Admin
                    </label>
                    <div class="relative">
                        <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="admin@gmail.com"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 pl-11 pr-4 py-3.5 text-sm outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                            required
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Password
                    </label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 pl-11 pr-4 py-3.5 text-sm outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                            required
                        >
                    </div>
                </div>

                <button class="w-full rounded-2xl bg-teal-700 hover:bg-teal-800 text-white py-3.5 text-sm font-medium shadow-md transition">
                    <i class="fa-solid fa-right-to-bracket mr-2"></i>
                    Masuk Dashboard
                </button>
            </form>

            <div class="grid grid-cols-3 gap-3 mt-7">
                <div class="rounded-2xl bg-teal-50 border border-teal-100 p-3 text-center">
                    <i class="fa-solid fa-database text-teal-700 mb-2 text-sm"></i>
                    <p class="text-xs text-slate-700">Supabase</p>
                </div>

                <div class="rounded-2xl bg-cyan-50 border border-cyan-100 p-3 text-center">
                    <i class="fa-solid fa-map text-cyan-700 mb-2 text-sm"></i>
                    <p class="text-xs text-slate-700">PostGIS</p>
                </div>

                <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-3 text-center">
                    <i class="fa-solid fa-server text-emerald-700 mb-2 text-sm"></i>
                    <p class="text-xs text-slate-700">Laravel</p>
                </div>
            </div>

            <a href="/peta" class="block text-center text-sm text-teal-700 font-medium mt-6">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                Kembali ke Peta Publik
            </a>
        </section>

    </div>

</body>
</html>