@extends('layouts.admin')

@section('title', 'Dashboard Admin - MediGIS Faskes')
@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Ringkasan data fasilitas kesehatan, polygon, buffer, dan validasi pengajuan mobile.')

@section('content')

<div class="grid xl:grid-cols-4 md:grid-cols-2 gap-5 mb-6">

    <div class="panel-card p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[11px] uppercase tracking-[0.14em] text-slate-500 font-medium">Total Faskes</p>
                <h3 class="text-[28px] font-semibold text-slate-900 mt-2">{{ $totalFaskes }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center">
                <i class="fa-solid fa-hospital text-base"></i>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-3">Jumlah titik fasilitas kesehatan resmi.</p>
    </div>

    <div class="panel-card p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[11px] uppercase tracking-[0.14em] text-slate-500 font-medium">Total Polygon</p>
                <h3 class="text-[28px] font-semibold text-slate-900 mt-2">{{ $totalWilayah }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center">
                <i class="fa-solid fa-draw-polygon text-base"></i>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-3">Gabungan batas wilayah dan buffer.</p>
    </div>

    <div class="panel-card p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[11px] uppercase tracking-[0.14em] text-slate-500 font-medium">Buffer</p>
                <h3 class="text-[28px] font-semibold text-slate-900 mt-2">{{ $totalBuffer }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                <i class="fa-solid fa-circle-nodes text-base"></i>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-3">Area jangkauan otomatis faskes.</p>
    </div>

    <div class="panel-card p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[11px] uppercase tracking-[0.14em] text-slate-500 font-medium">Pending</p>
                <h3 class="text-[28px] font-semibold text-slate-900 mt-2">{{ $pendingRequests }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center">
                <i class="fa-solid fa-clock text-base"></i>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-3">Pengajuan mobile menunggu validasi.</p>
    </div>

</div>

<div class="grid xl:grid-cols-[1.1fr_0.9fr] gap-6 mb-6">

    <div class="panel-card p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <p class="text-[11px] uppercase tracking-[0.14em] text-teal-700 font-medium">
                    Statistik Kategori
                </p>
                <h3 class="text-lg font-semibold text-slate-900 mt-1">
                    Distribusi Jenis Faskes
                </h3>
            </div>

            <div class="w-11 h-11 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center">
                <i class="fa-solid fa-chart-pie text-base"></i>
            </div>
        </div>

        <div class="space-y-4">
            @forelse ($jenisCounts as $jenis)
                @php
                    $percent = $totalFaskes > 0 ? round(($jenis->total / $totalFaskes) * 100) : 0;
                @endphp

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-medium text-slate-700">{{ $jenis->jenis }}</p>
                        <p class="text-sm text-slate-500">{{ $jenis->total }} data</p>
                    </div>

                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-teal-600" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-5 text-sm text-slate-500">
                    Belum ada data jenis faskes.
                </div>
            @endforelse
        </div>
    </div>

    <div class="panel-card p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <p class="text-[11px] uppercase tracking-[0.14em] text-amber-700 font-medium">
                    Validasi Mobile
                </p>
                <h3 class="text-lg font-semibold text-slate-900 mt-1">
                    Status Pengajuan
                </h3>
            </div>

            <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                <i class="fa-solid fa-clipboard-check text-base"></i>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3">
            <div class="rounded-2xl bg-yellow-50 border border-yellow-100 p-4 text-center">
                <p class="text-xl font-semibold text-yellow-700">{{ $pendingRequests }}</p>
                <p class="text-xs text-yellow-700 mt-1">Pending</p>
            </div>

            <div class="rounded-2xl bg-green-50 border border-green-100 p-4 text-center">
                <p class="text-xl font-semibold text-green-700">{{ $approvedRequests }}</p>
                <p class="text-xs text-green-700 mt-1">Approved</p>
            </div>

            <div class="rounded-2xl bg-red-50 border border-red-100 p-4 text-center">
                <p class="text-xl font-semibold text-red-700">{{ $rejectedRequests }}</p>
                <p class="text-xs text-red-700 mt-1">Rejected</p>
            </div>
        </div>

        <a href="/admin/requests" class="mt-5 flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition">
            <i class="fa-solid fa-list-check mr-2"></i>
            Buka Validasi
        </a>
    </div>

</div>

<div class="grid xl:grid-cols-[0.95fr_1.05fr] gap-6">

    <div class="panel-card p-6">
        <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center">
                <i class="fa-solid fa-heart-pulse text-base"></i>
            </div>

            <div>
                <p class="text-[11px] uppercase tracking-[0.14em] text-teal-700 font-medium">
                    System Health
                </p>

                <h3 class="text-lg font-semibold text-slate-900 mt-1">
                    Sistem Aktif
                </h3>

                <p class="text-sm text-slate-500 mt-3 leading-7">
                    Database Supabase terhubung, API Laravel berjalan, dan data spasial menggunakan PostGIS.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3 mt-6">
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 text-center">
                <i class="fa-solid fa-server text-slate-700"></i>
                <p class="text-xs mt-2 text-slate-500">Laravel</p>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 text-center">
                <i class="fa-solid fa-database text-slate-700"></i>
                <p class="text-xs mt-2 text-slate-500">Supabase</p>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 text-center">
                <i class="fa-solid fa-map text-slate-700"></i>
                <p class="text-xs mt-2 text-slate-500">PostGIS</p>
            </div>
        </div>
    </div>

    <div class="panel-card p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <p class="text-[11px] uppercase tracking-[0.14em] text-slate-500 font-medium">
                    Aktivitas Terbaru
                </p>
                <h3 class="text-lg font-semibold text-slate-900 mt-1">
                    Pengajuan Mobile Terakhir
                </h3>
            </div>

            <a href="/admin/requests" class="text-sm text-teal-700 font-medium">
                Lihat semua
            </a>
        </div>

        <div class="space-y-3">
            @forelse ($latestRequests as $item)
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center">
                            <i class="fa-solid fa-house-medical text-sm"></i>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-slate-800">{{ $item->nama ?? 'Request Hapus Data' }}</p>
                            <p class="text-xs text-slate-500 mt-1">
                                {{ strtoupper($item->request_type) }} • {{ $item->jenis ?? '-' }}
                            </p>
                        </div>
                    </div>

                    @if ($item->status === 'pending')
                        <span class="px-3 py-1 rounded-full bg-yellow-50 text-yellow-700 text-xs font-medium">Pending</span>
                    @elseif ($item->status === 'approved')
                        <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-medium">Approved</span>
                    @else
                        <span class="px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-medium">Rejected</span>
                    @endif
                </div>
            @empty
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-6 text-center text-sm text-slate-500">
                    Belum ada pengajuan mobile.
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection