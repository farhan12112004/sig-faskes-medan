@extends('layouts.admin')

@section('title', 'Kelola Faskes - MediGIS')
@section('page_title', 'Kelola Data Faskes')
@section('page_subtitle', 'Tambah, edit, dan hapus data fasilitas kesehatan resmi.')

@section('content')

@if (session('success'))
    <div class="mb-5 rounded-2xl bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
        <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
    </div>
@endif

<div class="panel-card overflow-hidden">

    <div class="px-6 py-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-50 border border-teal-100 text-teal-700 text-[11px] font-medium mb-3">
                <i class="fa-solid fa-hospital text-xs"></i>
                Healthcare Data
            </div>

            <h2 class="text-xl font-semibold text-slate-900">
                Daftar Fasilitas Kesehatan
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Total data: {{ $faskes->count() }} faskes
            </p>
        </div>

        <a href="/admin/faskes/create"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-teal-700 hover:bg-teal-800 text-white rounded-2xl text-sm font-medium shadow-sm transition">
            <i class="fa-solid fa-plus mr-2"></i>
            Tambah Faskes
        </a>
    </div>

    <div class="overflow-x-auto bg-white">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500">
                    <th class="px-5 py-4 text-left font-medium">ID</th>
                    <th class="px-5 py-4 text-left font-medium">Faskes</th>
                    <th class="px-5 py-4 text-left font-medium">Jenis</th>
                    <th class="px-5 py-4 text-left font-medium">Alamat</th>
                    <th class="px-5 py-4 text-left font-medium">Jam</th>
                    <th class="px-5 py-4 text-left font-medium">Rawat Inap</th>
                    <th class="px-5 py-4 text-left font-medium">Koordinat</th>
                    <th class="px-5 py-4 text-left font-medium">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($faskes as $item)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-4 text-slate-600 align-top">
                            #{{ $item->id }}
                        </td>

                        <td class="px-5 py-4 min-w-[240px] align-top">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-house-medical text-sm"></i>
                                </div>

                                <div>
                                    <p class="font-medium text-slate-900 leading-6">
                                        {{ $item->nama }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-0.5">
                                        Facility point
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td class="px-5 py-4 align-top min-w-[170px]">
                            <span class="inline-flex px-3 py-1.5 rounded-full bg-teal-50 text-teal-700 text-xs font-medium">
                                {{ $item->jenis }}
                            </span>
                        </td>

                        <td class="px-5 py-4 text-slate-500 leading-6 min-w-[280px] align-top">
                            {{ $item->alamat }}
                        </td>

                        <td class="px-5 py-4 text-slate-600 leading-6 min-w-[105px] align-top">
                            {{ $item->jam_buka ?? '-' }}
                            <br>
                            <span class="text-slate-400">s/d</span>
                            <br>
                            {{ $item->jam_tutup ?? '-' }}
                        </td>

                        <td class="px-5 py-4 align-top">
                            @if ($item->rawat_inap)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 text-xs font-medium">
                                    <i class="fa-solid fa-bed-pulse mr-1.5"></i>
                                    Ya
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-slate-100 text-slate-500 text-xs font-medium">
                                    Tidak
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-4 text-slate-500 leading-6 min-w-[155px] align-top">
                            <span class="text-xs text-slate-400">Lat</span>
                            {{ $item->latitude }}
                            <br>
                            <span class="text-xs text-slate-400">Lng</span>
                            {{ $item->longitude }}
                        </td>

                        <td class="px-5 py-4 min-w-[135px] align-top">
                            <div class="flex items-center gap-2">
                                <a href="/admin/faskes/{{ $item->id }}/edit"
                                   class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 hover:bg-amber-100 flex items-center justify-center transition"
                                   title="Edit">
                                    <i class="fa-solid fa-pen text-sm"></i>
                                </a>

                                <form method="POST" action="/admin/faskes/{{ $item->id }}">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Yakin hapus data ini? Buffer faskes juga akan dihapus.')"
                                        class="w-9 h-9 rounded-xl bg-red-50 text-red-700 hover:bg-red-100 flex items-center justify-center transition"
                                        title="Hapus">
                                        <i class="fa-solid fa-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center">
                            <div class="mx-auto w-14 h-14 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 mb-4">
                                <i class="fa-solid fa-hospital"></i>
                            </div>

                            <p class="text-sm text-slate-500">
                                Belum ada data faskes.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection