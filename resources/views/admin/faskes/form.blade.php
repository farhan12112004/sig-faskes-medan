@extends('layouts.admin')

@php
    $isEdit = ($mode ?? 'create') === 'edit';

    $jenisValue = old('jenis', $faskes->jenis ?? '');
    $rawatInapValue = old('rawat_inap', $faskes->rawat_inap ?? false);

    $latValue = old('latitude', $faskes->latitude ?? '');
    $lngValue = old('longitude', $faskes->longitude ?? '');
@endphp

@section('title', ($isEdit ? 'Edit Faskes' : 'Tambah Faskes') . ' - MediGIS')

@section('page_title', $isEdit ? 'Edit Data Faskes' : 'Tambah Data Faskes')

@section('page_subtitle', $isEdit
    ? 'Perbarui data fasilitas kesehatan dan titik lokasi pada peta.'
    : 'Isi data fasilitas kesehatan dan pilih titik lokasi pada peta.'
)

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<div class="grid xl:grid-cols-[0.95fr_1.05fr] gap-6">

    <form
        method="POST"
        action="{{ $isEdit ? '/admin/faskes/' . $faskes->id : '/admin/faskes' }}"
        class="panel-card p-6">

        @csrf

        @if($isEdit)
            @method('PUT')
        @endif

        <div class="mb-6">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-50 border border-teal-100 text-teal-700 text-[11px] font-medium mb-3">
                <i class="fa-solid fa-hospital text-xs"></i>
                Data Faskes
            </div>

            <h2 class="text-xl font-semibold text-slate-900">
                {{ $isEdit ? 'Edit Informasi Fasilitas' : 'Informasi Fasilitas' }}
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                {{ $isEdit ? 'Perubahan data akan diperbarui pada marker peta.' : 'Data ini akan tampil sebagai marker pada peta.' }}
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-2xl border border-red-100 bg-red-50 p-4 text-sm text-red-700">
                <div class="font-semibold mb-2">
                    Data belum valid:
                </div>

                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="space-y-5">

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Nama Faskes
                </label>

                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama', $faskes->nama ?? '') }}"
                    placeholder="Contoh: Klinik Medan Sehat"
                    class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-teal-500"
                    required>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Jenis
                </label>

                <select
                    name="jenis"
                    class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-teal-500"
                    required>
                    <option value="">Pilih jenis faskes</option>
                    <option value="Rumah Sakit Umum" @selected($jenisValue == 'Rumah Sakit Umum')>Rumah Sakit Umum</option>
                    <option value="Rumah Sakit" @selected($jenisValue == 'Rumah Sakit')>Rumah Sakit</option>
                    <option value="Puskesmas" @selected($jenisValue == 'Puskesmas')>Puskesmas</option>
                    <option value="Apotek" @selected($jenisValue == 'Apotek')>Apotek</option>
                    <option value="Klinik" @selected($jenisValue == 'Klinik')>Klinik</option>
                    <option value="Praktik Dokter Umum" @selected($jenisValue == 'Praktik Dokter Umum')>Praktik Dokter Umum</option>
                    <option value="Praktik Dokter Gigi" @selected($jenisValue == 'Praktik Dokter Gigi')>Praktik Dokter Gigi</option>
                    <option value="Laboratorium Medis" @selected($jenisValue == 'Laboratorium Medis')>Laboratorium Medis</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Alamat
                </label>

                <textarea
                    name="alamat"
                    rows="3"
                    placeholder="Masukkan alamat lengkap"
                    class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-teal-500"
                    required>{{ old('alamat', $faskes->alamat ?? '') }}</textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Jam Buka
                    </label>

                    <input
                        type="text"
                        name="jam_buka"
                        value="{{ old('jam_buka', $faskes->jam_buka ?? '') }}"
                        placeholder="08.00"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Jam Tutup
                    </label>

                    <input
                        type="text"
                        name="jam_tutup"
                        value="{{ old('jam_tutup', $faskes->jam_tutup ?? '') }}"
                        placeholder="20.00"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Latitude
                    </label>

                    <input
                        type="text"
                        id="latitude"
                        name="latitude"
                        value="{{ $latValue }}"
                        placeholder="3.590000"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-teal-500"
                        required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Longitude
                    </label>

                    <input
                        type="text"
                        id="longitude"
                        name="longitude"
                        value="{{ $lngValue }}"
                        placeholder="98.690000"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-teal-500"
                        required>
                </div>
            </div>

            <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 cursor-pointer">
                <input
                    type="checkbox"
                    name="rawat_inap"
                    value="1"
                    class="rounded border-slate-300 text-teal-700 focus:ring-teal-500"
                    @checked($rawatInapValue)>

                <span class="text-sm text-slate-700">
                    Memiliki fasilitas rawat inap
                </span>
            </label>

            <div class="flex flex-col md:flex-row gap-3 pt-2">
                <button
                    type="submit"
                    class="px-5 py-3 rounded-2xl bg-teal-700 text-white text-sm font-medium hover:bg-teal-800 shadow-sm transition">

                    <i class="fa-solid fa-floppy-disk mr-2"></i>
                    {{ $isEdit ? 'Update Data' : 'Simpan Data' }}
                </button>

                <a
                    href="/admin/faskes"
                    class="px-5 py-3 rounded-2xl bg-white border border-slate-200 text-slate-700 text-sm font-medium hover:bg-slate-50 transition text-center">
                    Batal
                </a>
            </div>

        </div>
    </form>

    <div class="panel-card p-6">
        <div class="mb-5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-50 border border-cyan-100 text-cyan-700 text-[11px] font-medium mb-3">
                <i class="fa-solid fa-location-dot text-xs"></i>
                Titik Lokasi
            </div>

            <h2 class="text-xl font-semibold text-slate-900">
                Pilih Titik pada Peta
            </h2>

            <p class="text-sm text-slate-500 mt-1 leading-6">
                Klik peta atau geser marker untuk mengisi koordinat secara otomatis.
            </p>
        </div>

        <div id="pickMap" class="h-[430px] rounded-[22px] overflow-hidden border border-slate-200"></div>

        <div class="mt-4 rounded-2xl bg-slate-50 border border-slate-200 p-4">
            <p class="text-sm text-slate-600 leading-6">
                <i class="fa-solid fa-circle-info text-teal-700 mr-2"></i>
                Pastikan titik berada di lokasi fasilitas kesehatan yang benar agar marker dan buffer akurat.
            </p>
        </div>
    </div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    const defaultLat = 3.590000;
    const defaultLng = 98.690000;

    const inputLat = document.getElementById('latitude');
    const inputLng = document.getElementById('longitude');

    const oldLat = parseFloat(inputLat.value);
    const oldLng = parseFloat(inputLng.value);

    const initialLat = Number.isFinite(oldLat) ? oldLat : defaultLat;
    const initialLng = Number.isFinite(oldLng) ? oldLng : defaultLng;

    const map = L.map('pickMap').setView([initialLat, initialLng], 15);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap &copy; CARTO',
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);

    const marker = L.marker([initialLat, initialLng], {
        draggable: true
    }).addTo(map);

    function setCoordinate(lat, lng) {
        inputLat.value = lat.toFixed(6);
        inputLng.value = lng.toFixed(6);
        marker.setLatLng([lat, lng]);
    }

    map.on('click', function(e) {
        setCoordinate(e.latlng.lat, e.latlng.lng);
    });

    marker.on('dragend', function(e) {
        const pos = e.target.getLatLng();
        setCoordinate(pos.lat, pos.lng);
    });

    setCoordinate(initialLat, initialLng);
</script>

@endsection