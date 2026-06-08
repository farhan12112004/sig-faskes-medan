@extends('layouts.admin')

@section('title', 'Validasi Request - MediGIS')
@section('page_title', 'Validasi Pengajuan Mobile')
@section('page_subtitle', 'Kelola pengajuan tambah, edit, dan hapus dari aplikasi mobile.')

@section('content')

@if (session('success'))
    <div class="mb-5 rounded-2xl bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
        <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
        <i class="fa-solid fa-circle-exclamation mr-2"></i>{{ session('error') }}
    </div>
@endif

<div class="panel-card overflow-hidden">

    <div class="px-6 py-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 border border-amber-100 text-amber-700 text-[11px] font-medium mb-3">
                <i class="fa-solid fa-clipboard-check text-xs"></i>
                Mobile Validation
            </div>

            <h2 class="text-xl font-semibold text-slate-900">
                Daftar Pengajuan Mobile
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Data yang disetujui akan masuk ke tabel faskes dan buffer dibuat otomatis.
            </p>
        </div>

        <a href="/peta" class="inline-flex items-center justify-center px-4 py-2.5 bg-teal-700 hover:bg-teal-800 text-white rounded-2xl text-sm font-medium shadow-sm transition">
            <i class="fa-solid fa-map-location-dot mr-2"></i>
            Lihat Peta
        </a>
    </div>

    <div class="divide-y divide-slate-100 bg-white">
        @forelse ($requests as $item)
            <div class="p-5 hover:bg-slate-50 transition">
                <div class="grid xl:grid-cols-[90px_130px_1fr_150px_145px_170px] gap-5 items-start">

                    <div>
                        <p class="text-xs text-slate-400 mb-1">ID</p>
                        <p class="text-sm text-slate-700">#{{ $item->id }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">Tipe</p>

                        @if ($item->request_type === 'tambah')
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 text-xs font-medium">
                                <i class="fa-solid fa-plus mr-1.5"></i>
                                Tambah
                            </span>
                        @elseif ($item->request_type === 'edit')
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 text-xs font-medium">
                                <i class="fa-solid fa-pen mr-1.5"></i>
                                Edit
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-red-50 text-red-700 text-xs font-medium">
                                <i class="fa-solid fa-trash mr-1.5"></i>
                                Hapus
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">Data Faskes</p>

                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-house-medical text-sm"></i>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-slate-900">
                                    {{ $item->nama ?? 'Request Hapus Data' }}
                                </p>

                                <p class="text-sm text-slate-500 mt-1">
                                    {{ $item->jenis ?? '-' }}
                                </p>

                                <p class="text-xs text-slate-400 mt-1 leading-5">
                                    {{ $item->alamat ?? '-' }}
                                </p>

                                @if ($item->faskes_id)
                                    <p class="text-xs text-slate-400 mt-1">
                                        Target faskes ID: {{ $item->faskes_id }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">Koordinat</p>
                        <p class="text-sm text-slate-500 leading-6">
                            <span class="text-xs text-slate-400">Lat</span> {{ $item->latitude ?? '-' }}
                            <br>
                            <span class="text-xs text-slate-400">Lng</span> {{ $item->longitude ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">Status</p>

                        @if ($item->status === 'pending')
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-yellow-50 text-yellow-700 text-xs font-medium">
                                <i class="fa-solid fa-clock mr-1.5"></i>
                                Pending
                            </span>
                        @elseif ($item->status === 'approved')
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-medium">
                                <i class="fa-solid fa-check mr-1.5"></i>
                                Approved
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-red-50 text-red-700 text-xs font-medium">
                                <i class="fa-solid fa-xmark mr-1.5"></i>
                                Rejected
                            </span>
                        @endif

                        @if ($item->catatan_admin)
                            <p class="text-xs text-slate-400 mt-2 leading-5">
                                {{ $item->catatan_admin }}
                            </p>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">Aksi</p>

                        @if ($item->status === 'pending')
                            <div class="flex flex-wrap gap-2">
                                <form method="POST" action="/admin/requests/{{ $item->id }}/approve">
                                    @csrf
                                    <button
                                        onclick="return confirm('Setujui pengajuan ini?')"
                                        class="px-3 py-2 rounded-xl bg-green-50 text-green-700 hover:bg-green-100 text-xs font-medium transition">
                                        Approve
                                    </button>
                                </form>

                                <form method="POST" action="/admin/requests/{{ $item->id }}/reject">
                                    @csrf
                                    <button
                                        onclick="return confirm('Tolak pengajuan ini?')"
                                        class="px-3 py-2 rounded-xl bg-red-50 text-red-700 hover:bg-red-100 text-xs font-medium transition">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-sm text-slate-400">
                                Sudah divalidasi
                            </span>
                        @endif
                    </div>

                </div>
            </div>
        @empty
            <div class="px-5 py-12 text-center">
                <div class="mx-auto w-14 h-14 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 mb-4">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>

                <p class="text-sm text-slate-500">
                    Belum ada pengajuan dari mobile.
                </p>
            </div>
        @endforelse
    </div>

</div>

@endsection