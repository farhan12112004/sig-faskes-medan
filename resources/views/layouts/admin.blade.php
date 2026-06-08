<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'MediGIS Admin')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">

    <style>
        body {
            min-height: 100vh;
            background: #f7fafb;
            color: #1e293b;
        }

        .page-shell {
            background:
                radial-gradient(circle at top right, rgba(20, 184, 166, 0.06), transparent 28%),
                #f7fafb;
        }

        .side-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        }

        .panel-card,
        .premium-card,
        .medical-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .panel-card:hover,
        .premium-card:hover,
        .medical-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08);
        }

        .nav-section-title {
            font-size: 11px;
            color: #94a3b8;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin: 18px 14px 8px;
        }

        .nav-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 16px;
            color: #475569;
            font-size: 14px;
            font-weight: 500;
            transition: .2s ease;
        }

        .nav-link:hover {
            background: #f8fafc;
            color: #0f766e;
        }

        .nav-link.active {
            background: #f0fdfa;
            color: #0f766e;
        }

        .nav-link.active::before {
            content: "";
            position: absolute;
            left: -4px;
            width: 4px;
            height: 24px;
            border-radius: 999px;
            background: #0f766e;
        }

        .nav-icon {
            width: 36px;
            height: 36px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0fdfa;
            color: #0f766e;
            font-size: 14px;
            flex-shrink: 0;
        }

        .btn-primary {
            background: #0f766e;
            color: #fff;
            border-radius: 14px;
            font-weight: 600;
            font-size: 14px;
            transition: .2s ease;
            box-shadow: 0 10px 20px rgba(15, 118, 110, 0.16);
        }

        .btn-primary:hover {
            background: #115e59;
        }

        .btn-soft {
            background: #fff;
            border: 1px solid #e2e8f0;
            color: #334155;
            border-radius: 14px;
            font-weight: 500;
            font-size: 14px;
            transition: .2s ease;
        }

        .btn-soft:hover {
            background: #f8fafc;
        }
    </style>
</head>

<body>

<div class="min-h-screen flex page-shell">

    <aside class="w-[285px] hidden lg:flex flex-col p-5">
        <div class="h-full side-card overflow-hidden flex flex-col">

            <div class="p-6 border-b border-slate-100">
                <a href="/admin" class="flex items-center gap-4">
                    <div class="w-[50px] h-[50px] rounded-[18px] bg-teal-700 text-white flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-heart-pulse text-lg"></i>
                    </div>

                    <div>
                        <h1 class="text-lg font-semibold text-slate-900 leading-tight">MediGIS</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Faskes Medan Kota</p>
                    </div>
                </a>

                <div class="mt-5 rounded-[18px] bg-teal-50 border border-teal-100 p-4">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-teal-700 text-white flex items-center justify-center">
                            <i class="fa-solid fa-staff-snake text-sm"></i>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-slate-900">Health Spatial System</p>
                            <p class="text-xs text-slate-500 mt-1 leading-5">
                                Laravel, Supabase, PostGIS, dan QGIS.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <nav class="p-4 flex-1">
                <p class="nav-section-title">Menu Utama</p>

                <div class="space-y-2">
                    <a href="/admin" class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fa-solid fa-chart-line"></i></span>
                        <span>Dashboard</span>
                    </a>

                    <a href="/admin/faskes" class="nav-link {{ request()->is('admin/faskes*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fa-solid fa-hospital"></i></span>
                        <span>Kelola Faskes</span>
                    </a>

                    <a href="/admin/requests" class="nav-link {{ request()->is('admin/requests*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fa-solid fa-clipboard-check"></i></span>
                        <span>Validasi Mobile</span>
                    </a>
                </div>

                <p class="nav-section-title">Publik</p>

                <div class="space-y-2">
                    <a href="/peta" class="nav-link">
                        <span class="nav-icon"><i class="fa-solid fa-map-location-dot"></i></span>
                        <span>Lihat Peta</span>
                    </a>

                    <a href="/" class="nav-link">
                        <span class="nav-icon"><i class="fa-solid fa-house"></i></span>
                        <span>Landing Page</span>
                    </a>
                </div>
            </nav>

            <div class="p-5 border-t border-slate-100">
                <div class="rounded-[16px] bg-slate-50 border border-slate-200 p-4 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <i class="fa-solid fa-database text-sm"></i>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-slate-900">Supabase PostGIS</p>
                            <p class="text-xs text-slate-500">Online spatial database</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="/logout">
                    @csrf
                    <button class="w-full px-4 py-3 rounded-xl bg-red-50 text-red-700 text-sm font-medium hover:bg-red-100 transition">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i>
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </aside>

    <div class="flex-1 min-w-0">

        <header class="px-6 lg:px-8 pt-7 pb-5 flex items-center justify-between">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-teal-100 text-teal-700 text-[11px] font-medium mb-3 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                    Admin Healthcare Panel
                </div>

                <h2 class="text-[24px] lg:text-[28px] font-semibold text-slate-900 tracking-tight">
                    @yield('page_title', 'Dashboard')
                </h2>

                <p class="text-sm text-slate-500 mt-1 max-w-2xl">
                    @yield('page_subtitle', 'Sistem Informasi Geografis Fasilitas Kesehatan')
                </p>
            </div>

            <div class="hidden md:flex items-center gap-3">
                <a href="/peta" class="px-4 py-2.5 btn-soft">
                    <i class="fa-solid fa-map-location-dot mr-2 text-teal-700"></i>
                    Buka Peta
                </a>

                <a href="/admin/faskes/create" class="px-4 py-2.5 btn-primary">
                    <i class="fa-solid fa-plus mr-2"></i>
                    Tambah Faskes
                </a>
            </div>
        </header>

        <main class="px-6 lg:px-8 pb-8">
            @yield('content')
        </main>

    </div>
</div>

</body>
</html>