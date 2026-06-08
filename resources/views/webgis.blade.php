<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIG Faskes Medan Kota</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">

    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            background: #f8fafc;
            color: #0f172a;
        }

        #map {
            height: calc(100vh - 82px);
            width: 100%;
            z-index: 1;
        }

        .leaflet-routing-container {
            display: none !important;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 18px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.18);
        }

        .leaflet-popup-content {
            margin: 14px 16px;
            font-family: Arial, sans-serif;
        }

        .map-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 18px 48px rgba(15, 23, 42, 0.13);
        }

        .stat-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            min-width: 92px;
        }

        .custom-scroll::-webkit-scrollbar {
            width: 7px;
        }

        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.55);
            border-radius: 999px;
        }

        .marker-shell {
            width: 26px;
            height: 26px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 18px rgba(0,0,0,0.25);
            border: 3px solid white;
        }

        .marker-core {
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: white;
        }

        .leaflet-control-layers {
            border-radius: 16px !important;
            overflow: hidden;
            border: none !important;
            box-shadow: 0 14px 35px rgba(15,23,42,0.18) !important;
        }

        .leaflet-control-layers-expanded {
            padding: 12px 14px !important;
            border-radius: 18px !important;
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #334155;
        }

        .leaflet-control-layers-base label,
        .leaflet-control-layers-overlays label {
            margin-bottom: 7px;
        }

        .leaflet-control-layers-separator {
            margin: 8px 0 !important;
        }

        .sidebar-hidden {
            transform: translateX(-430px);
        }

        .premium-btn {
            transition: 0.2s ease;
        }

        .premium-btn:hover {
            transform: translateY(-1px);
        }

        .faskes-item {
            transition: 0.2s ease;
        }

        .faskes-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.10);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800">

<header class="h-[82px] bg-white border-b border-slate-200 shadow-sm px-6 flex items-center justify-between">
    <div class="flex items-center gap-4 min-w-0">
        <div class="hidden md:flex w-11 h-11 rounded-2xl bg-teal-700 text-white items-center justify-center shadow-md">
            <i class="fa-solid fa-heart-pulse text-xl"></i>
        </div>

        <div class="min-w-0">
            <h1 class="text-slate-950 text-lg md:text-xl font-black tracking-wide truncate">
                SIG Pemetaan Fasilitas Kesehatan Kecamatan Medan Kota
            </h1>
            <p class="text-slate-500 text-xs md:text-sm mt-1 truncate">
                Sistem Informasi Geografis Fasilitas Kesehatan, Kecamatan Medan Kota
            </p>
        </div>
    </div>

    <div class="hidden md:flex items-center gap-3 ml-6">
        <div class="stat-card px-4 py-2">
            <p class="text-[10px] uppercase tracking-wide text-slate-500 font-bold">Faskes</p>
            <p id="totalFaskes" class="text-xl font-black leading-none mt-1 text-teal-700">0</p>
        </div>

        <div class="stat-card px-4 py-2">
            <p class="text-[10px] uppercase tracking-wide text-slate-500 font-bold">Polygon</p>
            <p id="totalPolygon" class="text-xl font-black leading-none mt-1 text-teal-700">0</p>
        </div>

        <div class="stat-card px-4 py-2">
            <p class="text-[10px] uppercase tracking-wide text-slate-500 font-bold">Filter</p>
            <p id="hasilFilterHeader" class="text-xl font-black leading-none mt-1 text-teal-700">0</p>
        </div>

        <a href="/login"
           class="inline-flex items-center px-4 py-3 rounded-2xl bg-teal-700 text-white text-sm font-black shadow hover:bg-teal-800 transition premium-btn">
            <i class="fa-solid fa-user-shield mr-2"></i>
            Admin
        </a>
    </div>
</header>

<main class="relative">

    <button
        onclick="toggleSidebar()"
        class="absolute top-4 left-4 z-[1200] rounded-2xl bg-white px-4 py-2 text-sm font-black text-slate-700 shadow-lg border border-slate-200 hover:bg-slate-50 transition premium-btn">
        <i class="fa-solid fa-bars mr-2 text-teal-700"></i> Menu
    </button>

    <aside
        id="sidebar"
        class="absolute top-4 left-4 z-[1100] w-[340px] max-h-[calc(100vh-112px)] overflow-hidden rounded-[24px] map-panel transition-transform duration-300">

        <div class="px-5 py-4 border-b border-slate-200 ml-20">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <div>
                    <h2 class="text-lg font-black text-slate-950">Kontrol Peta</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Filter, rute, buffer, dan batas wilayah.
                    </p>
                </div>
            </div>
        </div>

        <div class="p-5 space-y-4 overflow-y-auto custom-scroll max-h-[calc(100vh-200px)]">

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Cari Faskes</label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Apotek, Klinik, RS..."
                        class="w-full rounded-2xl border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm shadow-sm outline-none focus:ring-2 focus:ring-teal-500"
                    >
                </div>
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Filter Jenis</label>
                <select
                    id="filterJenis"
                    class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm outline-none focus:ring-2 focus:ring-teal-500"
                >
                    <option value="">Semua Jenis</option>
                    <option value="Rumah Sakit Umum">Rumah Sakit Umum</option>
                    <option value="Rumah Sakit">Rumah Sakit</option>
                    <option value="Puskesmas">Puskesmas</option>
                    <option value="Apotek">Apotek</option>
                    <option value="Klinik">Klinik</option>
                    <option value="Praktik Dokter Umum">Praktik Dokter Umum</option>
                    <option value="Praktik Dokter Gigi">Praktik Dokter Gigi</option>
                    <option value="Laboratorium Medis">Laboratorium Medis</option>
                </select>
            </div>



            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-black text-slate-700 mb-2">Rawat Inap</label>
                    <select
                        id="filterRawatInap"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm outline-none focus:ring-2 focus:ring-teal-500"
                    >
                        <option value="">Semua</option>
                        <option value="ya">Tersedia</option>
                        <option value="tidak">Tidak</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-black text-slate-700 mb-2">Radius GPS</label>
                    <input
                        type="number"
                        min="0"
                        step="0.5"
                        id="radiusKm"
                        placeholder="Km"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm outline-none focus:ring-2 focus:ring-teal-500"
                    >
                </div>
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Urutkan Data</label>
                <select
                    id="sortMode"
                    class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm outline-none focus:ring-2 focus:ring-teal-500"
                >
                    <option value="nama_az">Nama A-Z</option>
                    <option value="jenis_az">Jenis A-Z</option>
                    <option value="rawat_inap">Rawat inap dulu</option>
                    <option value="terdekat">Terdekat dari GPS</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button onclick="fitSemuaData()" class="rounded-2xl bg-white border border-slate-200 text-slate-700 py-3 text-xs font-black shadow-sm hover:bg-slate-50 transition premium-btn">
                    <i class="fa-solid fa-expand mr-1 text-teal-700"></i>
                    Lihat Semua
                </button>

                <button onclick="toggleFullscreenMap()" class="rounded-2xl bg-white border border-slate-200 text-slate-700 py-3 text-xs font-black shadow-sm hover:bg-slate-50 transition premium-btn">
                    <i class="fa-solid fa-maximize mr-1 text-teal-700"></i>
                    Fullscreen
                </button>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button onclick="ambilLokasiSaya()" class="rounded-2xl bg-teal-700 text-white py-3 text-sm font-black shadow hover:bg-teal-800 transition premium-btn">
                    <i class="fa-solid fa-location-crosshairs mr-2"></i>GPS
                </button>

                <button onclick="hapusRute()" class="rounded-2xl bg-rose-600 text-white py-3 text-sm font-black shadow hover:bg-rose-700 transition premium-btn">
                    <i class="fa-solid fa-xmark mr-2"></i>Rute
                </button>
            </div>

            <button
                id="btnTerdekat"
                onclick="cariFaskesTerdekat()"
                class="w-full rounded-2xl bg-slate-950 text-white py-3 text-sm font-black shadow hover:bg-slate-800 transition premium-btn">
                <i class="fa-solid fa-route mr-2"></i>
                Cari Faskes Terdekat
            </button>

            <div class="rounded-3xl border border-teal-100 bg-teal-50 p-4">
                <h3 class="font-black text-teal-900 mb-2">
                    <i class="fa-solid fa-crosshairs mr-2"></i>
                    Analisis Titik Lokasi
                </h3>
                <p id="statusPilihTitik" class="text-xs leading-5 text-teal-700 mb-3">
                    Pilih titik dari GPS atau klik manual di peta untuk mengetahui jangkauan faskes.
                </p>

                <div class="grid grid-cols-2 gap-3">
                    <button
                        id="btnPilihTitik"
                        onclick="togglePilihTitik()"
                        class="rounded-2xl bg-teal-700 text-white py-3 text-xs font-black shadow hover:bg-teal-800 transition premium-btn">
                        <i class="fa-solid fa-map-pin mr-1"></i>
                        Pilih Titik
                    </button>

                    <button
                        onclick="ambilLokasiSaya()"
                        class="rounded-2xl bg-white border border-teal-200 text-teal-800 py-3 text-xs font-black shadow-sm hover:bg-teal-100 transition premium-btn">
                        <i class="fa-solid fa-location-crosshairs mr-1"></i>
                        Analisis GPS
                    </button>
                </div>

                <button
                    onclick="resetTitikAnalisis()"
                    class="mt-3 w-full rounded-2xl border border-teal-200 bg-white py-3 text-xs text-teal-800 font-black hover:bg-teal-100 transition premium-btn">
                    <i class="fa-solid fa-eraser mr-2"></i>
                    Bersihkan Titik Analisis
                </button>
            </div>

            <div id="infoJangkauan" class="hidden rounded-3xl border border-emerald-100 bg-emerald-50 p-4">
                <h3 class="font-black text-emerald-800 mb-2">
                    <i class="fa-solid fa-shield-heart mr-2"></i>
                    Hasil Analisis Jangkauan
                </h3>
                <div id="textInfoJangkauan" class="text-sm leading-6 text-emerald-700"></div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button id="btnAdmin" onclick="toggleLayerView('administrasi')" class="rounded-2xl bg-teal-700 text-white py-3 text-xs font-black shadow transition premium-btn">
                    <i class="fa-solid fa-draw-polygon mr-1"></i>
                    Batas
                </button>

                <button id="btnBuffer" onclick="toggleLayerView('buffer')" class="rounded-2xl bg-amber-500 text-white py-3 text-xs font-black shadow transition premium-btn">
                    <i class="fa-solid fa-circle-nodes mr-1"></i>
                    Buffer
                </button>
            </div>

            <button onclick="resetFilter()" class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 text-sm text-slate-700 font-black hover:bg-slate-100 transition premium-btn">
                <i class="fa-solid fa-rotate-right mr-2"></i>
                Reset Filter
            </button>

            <div id="infoTerdekat" class="hidden rounded-3xl border border-blue-100 bg-blue-50 p-4">
                <h3 class="font-black text-blue-800 mb-2">
                    <i class="fa-solid fa-location-dot mr-2"></i>
                    Faskes Terdekat
                </h3>
                <p id="textInfoTerdekat" class="text-sm leading-6 text-blue-700"></p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                <h3 class="font-black text-slate-900 mb-3">
                    <i class="fa-solid fa-circle-info mr-2 text-teal-700"></i>
                    Legenda
                </h3>

                <div class="grid grid-cols-2 gap-y-2 gap-x-3 text-xs text-slate-600">
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-500"></span> Rumah Sakit</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-green-500"></span> Puskesmas</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-amber-500"></span> Apotek</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-blue-500"></span> Dokter</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-violet-500"></span> Dokter Gigi</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-cyan-500"></span> Lab</div>
                    <div class="flex items-center gap-2 col-span-2"><span class="w-4 h-3 rounded bg-teal-500/20 border border-teal-700"></span> Batas Administrasi</div>
                    <div class="flex items-center gap-2 col-span-2"><span class="w-4 h-3 rounded bg-amber-400/25 border border-amber-600 border-dashed"></span> Buffer Jangkauan</div>
                    <div class="flex items-center gap-2 col-span-2"><span class="w-4 h-3 rounded bg-emerald-400/25 border border-emerald-700"></span> Jangkauan Titik Terpilih</div>
                    <div class="flex items-center gap-2 col-span-2"><span class="w-3 h-3 rounded-full bg-slate-950"></span> Titik Analisis Pengguna</div>
                </div>
            </div>



            <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                <h3 class="font-black text-slate-900 mb-3">
                    <i class="fa-solid fa-chart-simple mr-2 text-teal-700"></i>
                    Ringkasan Data Aktif
                </h3>
                <div id="ringkasanKategori" class="flex flex-wrap gap-2 text-xs"></div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-black text-slate-900">
                        <i class="fa-solid fa-list mr-2 text-teal-700"></i>
                        Daftar Faskes
                    </h3>
                    <span id="jumlahData" class="text-xs bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full font-bold">
                        0 data
                    </span>
                </div>

                <div id="listFaskes" class="space-y-3"></div>
            </div>

        </div>
    </aside>

    <section id="map"></section>

</main>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

<script>
    const map = L.map('map', {
        zoomControl: false
    }).setView([3.595, 98.685], 13);

    L.control.zoom({
        position: 'bottomright'
    }).addTo(map);

    const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    });

    const cartoLight = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap &copy; CARTO',
        subdomains: 'abcd',
        maxZoom: 20
    });

    const cartoVoyager = L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap &copy; CARTO',
        subdomains: 'abcd',
        maxZoom: 20
    });

    const cartoDark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap &copy; CARTO',
        subdomains: 'abcd',
        maxZoom: 20
    });

    const esriStreet = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: 'Tiles &copy; Esri',
            maxZoom: 20
        }
    );

    const esriSatellite = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: 'Tiles &copy; Esri',
            maxZoom: 20
        }
    );

    cartoVoyager.addTo(map);

    const administrasiLayer = L.layerGroup().addTo(map);
    const bufferLayer = L.layerGroup().addTo(map);
    const markerLayer = L.layerGroup().addTo(map);
    const titikAnalisisLayer = L.layerGroup().addTo(map);
    const highlightJangkauanLayer = L.layerGroup().addTo(map);

    L.control.layers(
        {
            "Carto Voyager": cartoVoyager,
            "Carto Light": cartoLight,
            "Carto Dark": cartoDark,
            "OpenStreetMap": osm,
            "Esri Street": esriStreet,
            "Esri Satellite": esriSatellite
        },
        {
            "Batas Administrasi": administrasiLayer,
            "Buffer Faskes": bufferLayer,
            "Marker Faskes": markerLayer,
            "Titik Analisis": titikAnalisisLayer,
            "Highlight Jangkauan": highlightJangkauanLayer
        },
        {
            position: 'topright',
            collapsed: true
        }
    ).addTo(map);

    let semuaFaskes = [];
    let semuaWilayah = [];
    let markerRefs = [];
    let visibleBufferLayers = [];

    let showAdministrasi = true;
    let showBuffer = true;

    let userLat = null;
    let userLng = null;
    let userMarker = null;

    let routeLine = null;
    let routingControl = null;
    let nearestCircle = null;
    let lastFilteredMarkerLayers = [];

    let modePilihTitik = false;
    let selectedPointMarker = null;

    function escapeHtml(value = '') {
        const div = document.createElement('div');
        div.textContent = value ?? '-';
        return div.innerHTML;
    }

    function isTruthyRawatInap(value) {
        return value === true || value === 1 || value === '1' || normalizeText(value) === 'ya' || normalizeText(value) === 'true';
    }

    function getDistanceFromUser(faskes) {
        if (userLat === null || userLng === null) return null;

        const lat = parseFloat(faskes.latitude);
        const lng = parseFloat(faskes.longitude);

        if (isNaN(lat) || isNaN(lng)) return null;

        return map.distance([userLat, userLng], [lat, lng]);
    }

    function formatDistance(distanceMeter) {
        if (distanceMeter === null || distanceMeter === undefined || isNaN(distanceMeter)) return '-';
        if (distanceMeter < 1000) return `${Math.round(distanceMeter)} m`;
        return `${(distanceMeter / 1000).toFixed(2)} km`;
    }

    function getFaskesLatLng(faskes) {
        const lat = parseFloat(faskes.latitude);
        const lng = parseFloat(faskes.longitude);

        if (isNaN(lat) || isNaN(lng)) return null;

        return { lat, lng };
    }

    function getDistanceFromPointToFaskes(lat, lng, faskes) {
        const lokasi = getFaskesLatLng(faskes);
        if (!lokasi) return null;
        return map.distance([lat, lng], [lokasi.lat, lokasi.lng]);
    }

    function createSelectedPointIcon() {
        return L.divIcon({
            className: '',
            html: `
                <div style="width:34px;height:34px;border-radius:999px;background:#0f172a;border:4px solid white;box-shadow:0 12px 28px rgba(15,23,42,.35);display:flex;align-items:center;justify-content:center;">
                    <div style="width:10px;height:10px;border-radius:999px;background:#34d399;"></div>
                </div>
            `,
            iconSize: [34, 34],
            iconAnchor: [17, 17]
        });
    }

    function isBufferFeature(feature) {
        const props = feature.properties || {};
        return normalizeText(props.kategori || '').includes('buffer') || normalizeText(props.nama_area || '').includes('buffer');
    }

    function pointInRing(point, ring) {
        const x = point[0];
        const y = point[1];
        let inside = false;

        for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
            const xi = ring[i][0];
            const yi = ring[i][1];
            const xj = ring[j][0];
            const yj = ring[j][1];

            const intersect = ((yi > y) !== (yj > y))
                && (x < ((xj - xi) * (y - yi)) / ((yj - yi) || 1e-12) + xi);

            if (intersect) inside = !inside;
        }

        return inside;
    }

    function pointInPolygon(point, polygonCoordinates) {
        if (!polygonCoordinates || polygonCoordinates.length === 0) return false;

        const outerRing = polygonCoordinates[0];
        if (!pointInRing(point, outerRing)) return false;

        for (let i = 1; i < polygonCoordinates.length; i++) {
            if (pointInRing(point, polygonCoordinates[i])) return false;
        }

        return true;
    }

    function pointInGeoJsonFeature(lat, lng, feature) {
        const geometry = feature.geometry || feature;
        if (!geometry || !geometry.type || !geometry.coordinates) return false;

        const point = [lng, lat];

        if (geometry.type === 'Polygon') {
            return pointInPolygon(point, geometry.coordinates);
        }

        if (geometry.type === 'MultiPolygon') {
            return geometry.coordinates.some(polygon => pointInPolygon(point, polygon));
        }

        return false;
    }

    function cleanNameForMatching(value = '') {
        return normalizeText(value)
            .replace(/buffer/g, ' ')
            .replace(/jangkauan/g, ' ')
            .replace(/faskes/g, ' ')
            .replace(/radius/g, ' ')
            .replace(/[^a-z0-9\s]/g, ' ')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function findFaskesByBufferFeature(feature) {
        const props = feature.properties || {};

        if (props.faskes_id) {
            const byId = semuaFaskes.find(item => Number(item.id) === Number(props.faskes_id));
            if (byId) return byId;
        }

        const kemungkinanNamaBuffer = [
            props.nama_area,
            props.nama,
            props.name,
            props.faskes_nama,
            props.nama_faskes,
            props.keterangan
        ].map(cleanNameForMatching).filter(Boolean).join(' ');

        if (!kemungkinanNamaBuffer) return null;

        return semuaFaskes.find(item => {
            const nama = cleanNameForMatching(item.nama || '');
            if (!nama) return false;

            return kemungkinanNamaBuffer.includes(nama) || nama.includes(kemungkinanNamaBuffer);
        }) || null;
    }

    function uniqueFaskesWithDistance(list, lat, lng) {
        const mapById = new Map();

        list.forEach(faskes => {
            if (!faskes || !faskes.id) return;

            const distance = getDistanceFromPointToFaskes(lat, lng, faskes);
            if (distance === null) return;

            const existing = mapById.get(Number(faskes.id));
            if (!existing || distance < existing.distance) {
                mapById.set(Number(faskes.id), { faskes, distance });
            }
        });

        return [...mapById.values()].sort((a, b) => a.distance - b.distance);
    }

    function getNearestFaskesFromPoint(lat, lng) {
        const candidates = markerRefs.length > 0
            ? markerRefs.map(item => item.data)
            : semuaFaskes;

        const sorted = uniqueFaskesWithDistance(candidates, lat, lng);
        return sorted[0] || null;
    }

    function openGoogleMaps(lat, lng) {
        if (isNaN(lat) || isNaN(lng)) {
            alert('Koordinat faskes tidak valid.');
            return;
        }

        const destination = `${lat},${lng}`;
        const url = userLat !== null && userLng !== null
            ? `https://www.google.com/maps/dir/?api=1&origin=${userLat},${userLng}&destination=${destination}`
            : `https://www.google.com/maps/search/?api=1&query=${destination}`;

        window.open(url, '_blank');
    }

    function copyKoordinat(lat, lng) {
        if (isNaN(lat) || isNaN(lng)) {
            alert('Koordinat faskes tidak valid.');
            return;
        }

        const text = `${lat}, ${lng}`;

        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(() => alert('Koordinat berhasil disalin.'));
        } else {
            prompt('Salin koordinat berikut:', text);
        }
    }

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('sidebar-hidden');
    }

    function normalizeText(text = '') {
        return text.toString().toLowerCase().replace(/\s+/g, ' ').trim();
    }

    function getJenisColor(jenis) {
        const value = normalizeText(jenis);

        if (value.includes('rumah sakit')) return '#ef4444';
        if (value.includes('puskesmas')) return '#22c55e';
        if (value.includes('apotek')) return '#f59e0b';
        if (value.includes('dokter umum')) return '#3b82f6';
        if (value.includes('dokter gigi')) return '#8b5cf6';
        if (value.includes('laboratorium')) return '#06b6d4';
        if (value.includes('klinik')) return '#0f766e';

        return '#0f766e';
    }

    function createMarkerIcon(jenis) {
        const color = getJenisColor(jenis);

        return L.divIcon({
            className: '',
            html: `<div class="marker-shell" style="background:${color}"><div class="marker-core"></div></div>`,
            iconSize: [26, 26],
            iconAnchor: [13, 13]
        });
    }

    function popupFaskesHtml(faskes) {
        const lat = parseFloat(faskes.latitude);
        const lng = parseFloat(faskes.longitude);
        const rawatInapText = isTruthyRawatInap(faskes.rawat_inap) ? 'Ya' : 'Tidak';

        return `
            <div style="min-width:245px">
                <h3 style="margin:0 0 8px 0;font-size:16px;font-weight:800;color:#0f172a;">${escapeHtml(faskes.nama)}</h3>
                <div style="font-size:13px;line-height:1.7;color:#475569;">
                    <b>Jenis:</b> ${escapeHtml(faskes.jenis)}<br>
                    <b>Alamat:</b> ${escapeHtml(faskes.alamat)}<br>
                    <b>Jam:</b> ${escapeHtml(faskes.jam_buka)} - ${escapeHtml(faskes.jam_tutup)}<br>
                    <b>Rawat Inap:</b> ${rawatInapText}<br>
                    <b>Koordinat:</b> ${isNaN(lat) || isNaN(lng) ? '-' : `${lat}, ${lng}`}
                </div>

                <div style="display:grid;grid-template-columns:1fr;gap:8px;margin-top:12px;">
                    <button onclick="buatRuteKeFaskes(${Number(faskes.id)})"
                        style="width:100%;padding:10px 12px;border:none;border-radius:12px;background:#0f766e;color:white;font-weight:700;cursor:pointer;">
                        Rute Mengikuti Jalan
                    </button>

                    <button onclick="openGoogleMaps(${lat}, ${lng})"
                        style="width:100%;padding:10px 12px;border:none;border-radius:12px;background:#0f172a;color:white;font-weight:700;cursor:pointer;">
                        Buka Google Maps
                    </button>

                    <button onclick="copyKoordinat(${lat}, ${lng})"
                        style="width:100%;padding:10px 12px;border:1px solid #e2e8f0;border-radius:12px;background:#f8fafc;color:#334155;font-weight:700;cursor:pointer;">
                        Salin Koordinat
                    </button>
                </div>
            </div>
        `;
    }

    function popupWilayahHtml(feature) {
        const props = feature.properties || {};

        return `
            <div style="min-width:220px">
                <h3 style="margin:0 0 8px 0;font-size:15px;font-weight:800;color:#0f172a;">${props.nama_area ?? 'Wilayah'}</h3>
                <div style="font-size:13px;line-height:1.7;color:#475569;">
                    <b>Kategori:</b> ${props.kategori ?? '-'}<br>
                    <b>Luas:</b> ${props.luas_ha ?? '-'} ha<br>
                    <b>Keterangan:</b><br>${props.keterangan ?? '-'}
                </div>
            </div>
        `;
    }

    function sortFaskesList(data) {
        const sortMode = document.getElementById('sortMode')?.value || 'nama_az';
        const cloned = [...data];

        if (sortMode === 'jenis_az') {
            return cloned.sort((a, b) => normalizeText(a.jenis).localeCompare(normalizeText(b.jenis)) || normalizeText(a.nama).localeCompare(normalizeText(b.nama)));
        }

        if (sortMode === 'rawat_inap') {
            return cloned.sort((a, b) => Number(isTruthyRawatInap(b.rawat_inap)) - Number(isTruthyRawatInap(a.rawat_inap)) || normalizeText(a.nama).localeCompare(normalizeText(b.nama)));
        }

        if (sortMode === 'terdekat') {
            return cloned.sort((a, b) => {
                const da = getDistanceFromUser(a);
                const db = getDistanceFromUser(b);

                if (da === null && db === null) return normalizeText(a.nama).localeCompare(normalizeText(b.nama));
                if (da === null) return 1;
                if (db === null) return -1;
                return da - db;
            });
        }

        return cloned.sort((a, b) => normalizeText(a.nama).localeCompare(normalizeText(b.nama)));
    }

    function getFilteredFaskes() {
        const search = normalizeText(document.getElementById('searchInput').value);
        const filterJenis = document.getElementById('filterJenis').value;
        const filterRawatInap = document.getElementById('filterRawatInap')?.value || '';
        const radiusKm = parseFloat(document.getElementById('radiusKm')?.value || '');

        const filtered = semuaFaskes.filter(item => {
            const nama = normalizeText(item.nama);
            const jenis = normalizeText(item.jenis);
            const alamat = normalizeText(item.alamat);

            const matchSearch = search === '' || nama.includes(search) || jenis.includes(search) || alamat.includes(search);
            const matchJenis = filterJenis === '' || item.jenis === filterJenis;
            const matchRawatInap = filterRawatInap === ''
                || (filterRawatInap === 'ya' && isTruthyRawatInap(item.rawat_inap))
                || (filterRawatInap === 'tidak' && !isTruthyRawatInap(item.rawat_inap));

            let matchRadius = true;
            if (!isNaN(radiusKm) && radiusKm > 0) {
                const distance = getDistanceFromUser(item);
                matchRadius = distance !== null && distance <= radiusKm * 1000;
            }

            return matchSearch && matchJenis && matchRawatInap && matchRadius;
        });

        return sortFaskesList(filtered);
    }

    function getBufferFeaturesByFilteredFaskes(filteredFaskes) {
        const filteredIds = filteredFaskes.map(item => Number(item.id));
        const filteredNames = filteredFaskes.map(item => normalizeText(item.nama));

        return semuaWilayah.filter(feature => {
            const props = feature.properties || {};
            if (!isBufferFeature(feature)) return false;

            if (props.faskes_id && filteredIds.includes(Number(props.faskes_id))) {
                return true;
            }

            const namaArea = normalizeText(props.nama_area || '');

            return filteredNames.some(namaFaskes => {
                const exactPattern = normalizeText(`buffer ${namaFaskes}`);
                return namaArea === exactPattern || namaArea.includes(namaFaskes);
            });
        });
    }


    function handleLayerClickUntukPilihTitik(e) {
        if (!modePilihTitik) return false;

        if (e && e.originalEvent) {
            L.DomEvent.stopPropagation(e.originalEvent);
            L.DomEvent.preventDefault(e.originalEvent);
        }

        const latlng = e.latlng;
        if (!latlng) return false;

        pilihTitikDariMap(latlng.lat, latlng.lng, 'Titik Pilihan');
        return true;
    }

    function renderWilayah(filteredFaskes) {
        administrasiLayer.clearLayers();
        bufferLayer.clearLayers();
        visibleBufferLayers = [];

        if (showAdministrasi) {
            semuaWilayah
                .filter(feature => !normalizeText(feature.properties?.kategori || '').includes('buffer'))
                .forEach(feature => {
                    L.geoJSON(feature, {
                        style: {
                            color: '#0f766e',
                            weight: 3,
                            fillColor: '#14b8a6',
                            fillOpacity: 0.08
                        },
                        onEachFeature: function(feature, layer) {
                            layer.bindPopup(popupWilayahHtml(feature));
                            layer.on('click', function(e) {
                                if (handleLayerClickUntukPilihTitik(e)) return;
                            });
                        }
                    }).addTo(administrasiLayer);
                });
        }

        if (showBuffer) {
            getBufferFeaturesByFilteredFaskes(filteredFaskes).forEach(feature => {
                const layer = L.geoJSON(feature, {
                    style: {
                        color: '#d97706',
                        weight: 2,
                        fillColor: '#f59e0b',
                        fillOpacity: 0.14,
                        dashArray: '8 6'
                    },
                    onEachFeature: function(feature, layer) {
                        layer.bindPopup(popupWilayahHtml(feature));
                        layer.on('click', function(e) {
                            if (handleLayerClickUntukPilihTitik(e)) return;
                        });
                    }
                });

                layer.addTo(bufferLayer);
                visibleBufferLayers.push(layer);
            });
        }

        setTimeout(() => {
            administrasiLayer.eachLayer(layer => {
                if (layer.bringToBack) layer.bringToBack();
            });

            bufferLayer.eachLayer(layer => {
                if (layer.bringToBack) layer.bringToBack();
            });
        }, 100);
    }

    function zoomToFilteredResults(markerLayers, bufferLayers) {
        const group = L.featureGroup();

        markerLayers.forEach(layer => group.addLayer(layer));
        bufferLayers.forEach(layer => group.addLayer(layer));

        if (group.getLayers().length > 0) {
            const bounds = group.getBounds();

            if (bounds.isValid()) {
                map.fitBounds(bounds, {
                    padding: [70, 70],
                    maxZoom: 16
                });
            }
        }
    }

    function renderRingkasanKategori(filteredFaskes) {
        const container = document.getElementById('ringkasanKategori');
        if (!container) return;

        const counter = {};
        filteredFaskes.forEach(item => {
            const jenis = item.jenis || 'Lainnya';
            counter[jenis] = (counter[jenis] || 0) + 1;
        });

        const entries = Object.entries(counter).sort((a, b) => b[1] - a[1]);

        if (entries.length === 0) {
            container.innerHTML = '<span class="text-slate-500">Belum ada data yang tampil.</span>';
            return;
        }

        container.innerHTML = entries.map(([jenis, total]) => `
            <span class="inline-flex items-center gap-2 rounded-full bg-slate-50 border border-slate-200 px-3 py-2 text-slate-700 font-bold">
                <span class="w-2.5 h-2.5 rounded-full" style="background:${getJenisColor(jenis)}"></span>
                ${escapeHtml(jenis)}: ${total}
            </span>
        `).join('');
    }

    function renderList(filteredFaskes) {
        const container = document.getElementById('listFaskes');
        container.innerHTML = '';

        if (filteredFaskes.length === 0) {
            container.innerHTML = `
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-500 text-center">
                    Tidak ada data yang cocok.
                </div>
            `;
            return;
        }

        filteredFaskes.forEach(faskes => {
            const item = document.createElement('div');
            item.className = 'faskes-item rounded-3xl border border-slate-200 bg-white p-4 shadow-sm hover:border-teal-200 cursor-pointer';

            const distance = getDistanceFromUser(faskes);
            const rawatBadge = isTruthyRawatInap(faskes.rawat_inap)
                ? '<span class="rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-1 text-[11px] font-black">Rawat Inap</span>'
                : '<span class="rounded-full bg-slate-50 text-slate-500 border border-slate-200 px-2.5 py-1 text-[11px] font-black">Non Rawat</span>';

            const distanceBadge = distance !== null
                ? `<span class="rounded-full bg-blue-50 text-blue-700 border border-blue-100 px-2.5 py-1 text-[11px] font-black">${formatDistance(distance)}</span>`
                : '';

            item.innerHTML = `
                <div class="flex items-start gap-3">
                    <div class="w-4 h-4 rounded-full mt-1 shrink-0" style="background:${getJenisColor(faskes.jenis)}"></div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-black text-slate-900 leading-snug text-sm">${escapeHtml(faskes.nama)}</h4>
                        <p class="text-sm text-slate-500 mt-1">${escapeHtml(faskes.jenis)}</p>
                        <p class="text-xs text-slate-400 mt-1 leading-5">${escapeHtml(faskes.alamat)}</p>
                        <div class="flex flex-wrap gap-2 mt-3">
                            ${rawatBadge}
                            ${distanceBadge}
                        </div>
                    </div>
                </div>
            `;

            item.onclick = () => {
                const marker = markerRefs.find(m => Number(m.id) === Number(faskes.id));

                if (marker) {
                    map.setView(marker.layer.getLatLng(), 17);
                    marker.layer.openPopup();
                }
            };

            container.appendChild(item);
        });
    }

    function applyFilter(shouldZoom = true) {
        markerLayer.clearLayers();
        markerRefs = [];

        const filteredFaskes = getFilteredFaskes();

        document.getElementById('jumlahData').innerText = `${filteredFaskes.length} data`;
        document.getElementById('hasilFilterHeader').innerText = filteredFaskes.length;

        renderWilayah(filteredFaskes);

        const currentMarkerLayers = [];

        filteredFaskes.forEach(faskes => {
            const lat = parseFloat(faskes.latitude);
            const lng = parseFloat(faskes.longitude);

            if (isNaN(lat) || isNaN(lng)) return;

            const marker = L.marker([lat, lng], {
                icon: createMarkerIcon(faskes.jenis)
            });

            marker.bindPopup(popupFaskesHtml(faskes));
            marker.addTo(markerLayer);

            markerRefs.push({
                id: faskes.id,
                layer: marker,
                data: faskes
            });

            currentMarkerLayers.push(marker);
        });

        lastFilteredMarkerLayers = currentMarkerLayers;
        renderRingkasanKategori(filteredFaskes);
        renderList(filteredFaskes);

        if (userLat !== null && userLng !== null) {
            analisisJangkauanTitik(userLat, userLng);
        }

        if (shouldZoom) {
            zoomToFilteredResults(currentMarkerLayers, visibleBufferLayers);
        }
    }

    function updatePilihTitikButton() {
        const btn = document.getElementById('btnPilihTitik');
        const status = document.getElementById('statusPilihTitik');

        if (!btn || !status) return;

        if (modePilihTitik) {
            btn.className = 'rounded-2xl bg-slate-950 text-white py-3 text-xs font-black shadow hover:bg-slate-800 transition premium-btn';
            btn.innerHTML = '<i class="fa-solid fa-hand-pointer mr-1"></i> Klik Peta';
            status.innerText = 'Mode pilih titik aktif. Klik lokasi mana saja di peta untuk dianalisis.';
            map.getContainer().style.cursor = 'crosshair';
        } else {
            btn.className = 'rounded-2xl bg-teal-700 text-white py-3 text-xs font-black shadow hover:bg-teal-800 transition premium-btn';
            btn.innerHTML = '<i class="fa-solid fa-map-pin mr-1"></i> Pilih Titik';
            status.innerText = 'Pilih titik dari GPS atau klik manual di peta untuk mengetahui jangkauan faskes.';
            map.getContainer().style.cursor = '';
        }
    }

    function togglePilihTitik() {
        modePilihTitik = !modePilihTitik;
        updatePilihTitikButton();
    }

    function pilihTitikDariMap(lat, lng, label = 'Titik Pilihan') {
        modePilihTitik = false;
        updatePilihTitikButton();
        setTitikAnalisis(lat, lng, label);
    }

    function setTitikAnalisis(lat, lng, label = 'Titik Analisis') {
        userLat = lat;
        userLng = lng;

        titikAnalisisLayer.clearLayers();

        selectedPointMarker = L.marker([lat, lng], {
            icon: createSelectedPointIcon()
        }).addTo(titikAnalisisLayer)
            .bindPopup(`
                <div style="min-width:260px;font-size:13px;line-height:1.6;color:#334155;">
                    <b>${escapeHtml(label)}</b><br>
                    Lat: ${lat.toFixed(6)}<br>
                    Lng: ${lng.toFixed(6)}<br>
                    <span style="color:#64748b;">Menganalisis jangkauan faskes...</span>
                </div>
            `)
            .openPopup();

        map.setView([lat, lng], 16);
        applyFilter(false);
    }

    function resetTitikAnalisis() {
        userLat = null;
        userLng = null;
        selectedPointMarker = null;
        modePilihTitik = false;
        lastAnalisisJangkauan = null;

        titikAnalisisLayer.clearLayers();
        highlightJangkauanLayer.clearLayers();

        const info = document.getElementById('infoJangkauan');
        if (info) info.classList.add('hidden');

        updatePilihTitikButton();
        hapusRute();
        applyFilter(false);
    }

    function highlightBufferJangkauan(features) {
        highlightJangkauanLayer.clearLayers();

        features.forEach(feature => {
            L.geoJSON(feature, {
                style: {
                    color: '#047857',
                    weight: 4,
                    fillColor: '#10b981',
                    fillOpacity: 0.22,
                    dashArray: '4 4'
                },
                onEachFeature: function(feature, layer) {
                    layer.bindPopup(popupWilayahHtml(feature));
                    layer.on('click', function(e) {
                        if (handleLayerClickUntukPilihTitik(e)) return;
                    });
                }
            }).addTo(highlightJangkauanLayer);
        });

        highlightJangkauanLayer.bringToFront?.();
    }


    function buildAnalisisJangkauanHtml(lat, lng, coverageFaskes, nearestOverall, coverageFeatures = []) {
        const masukBuffer = coverageFeatures.length > 0;
        const rekomendasi = coverageFaskes.length > 0 ? coverageFaskes[0] : nearestOverall;

        const daftarJangkauan = coverageFaskes.slice(0, 5).map((item, index) => {
            const f = item.faskes;
            return `
                <div style="margin-top:8px;padding:10px;border-radius:14px;background:white;border:1px solid #d1fae5;">
                    <b>${index + 1}. ${escapeHtml(f.nama)}</b><br>
                    Jenis: ${escapeHtml(f.jenis)}<br>
                    Jarak garis lurus: ${formatDistance(item.distance)}
                </div>
            `;
        }).join('');

        const daftarBufferTanpaFaskes = masukBuffer && coverageFaskes.length === 0
            ? coverageFeatures.slice(0, 5).map((feature, index) => {
                const props = feature.properties || {};
                return `
                    <div style="margin-top:8px;padding:10px;border-radius:14px;background:#fffbeb;border:1px solid #fde68a;color:#92400e;">
                        <b>${index + 1}. ${escapeHtml(props.nama_area || 'Buffer jangkauan')}</b><br>
                        Data buffer terdeteksi, tapi belum tersambung ke data faskes. Pastikan polygon buffer punya <b>faskes_id</b>.
                    </div>
                `;
            }).join('')
            : '';

        const rekomendasiHtml = rekomendasi ? `
            <div style="margin-top:10px;padding:12px;border-radius:16px;background:#ffffff;border:1px solid #bbf7d0;">
                <b>Rekomendasi terdekat:</b><br>
                <span style="font-weight:800;color:#065f46;">${escapeHtml(rekomendasi.faskes.nama)}</span><br>
                Jenis: ${escapeHtml(rekomendasi.faskes.jenis)}<br>
                Jarak garis lurus: ${formatDistance(rekomendasi.distance)}
                <div style="display:grid;grid-template-columns:1fr;gap:8px;margin-top:10px;">
                    <button onclick="buatRuteKeFaskes(${Number(rekomendasi.faskes.id)})"
                        style="width:100%;padding:9px 11px;border:none;border-radius:12px;background:#047857;color:white;font-weight:800;cursor:pointer;">
                        Buat Rute ke Rekomendasi
                    </button>
                    <button onclick="openGoogleMaps(${parseFloat(rekomendasi.faskes.latitude)}, ${parseFloat(rekomendasi.faskes.longitude)})"
                        style="width:100%;padding:9px 11px;border:none;border-radius:12px;background:#0f172a;color:white;font-weight:800;cursor:pointer;">
                        Buka di Google Maps
                    </button>
                </div>
            </div>
        ` : `
            <div style="margin-top:10px;padding:12px;border-radius:16px;background:#ffffff;border:1px solid #bbf7d0;">
                Belum ada faskes yang bisa direkomendasikan dari titik ini.
            </div>
        `;

        return `
            <div style="min-width:270px;max-width:330px;font-size:13px;line-height:1.7;color:#334155;">
                <b>Titik dianalisis:</b> ${lat.toFixed(6)}, ${lng.toFixed(6)}<br>
                <b>Status:</b> ${masukBuffer
                    ? `Masuk ke ${coverageFeatures.length} buffer jangkauan.`
                    : 'Belum masuk ke buffer jangkauan faskes yang tersedia.'}
                ${rekomendasiHtml}
                ${coverageFaskes.length > 0 ? `<div style="margin-top:10px;"><b>Faskes yang menjangkau titik ini:</b>${daftarJangkauan}</div>` : ''}
                ${daftarBufferTanpaFaskes ? `<div style="margin-top:10px;"><b>Buffer terdeteksi:</b>${daftarBufferTanpaFaskes}</div>` : ''}
            </div>
        `;
    }

    function updatePopupTitikAnalisis(lat, lng, coverageFaskes, nearestOverall, coverageFeatures) {
        if (!selectedPointMarker) return;

        const html = buildAnalisisJangkauanHtml(lat, lng, coverageFaskes, nearestOverall, coverageFeatures);
        selectedPointMarker.bindPopup(html, {
            maxWidth: 360,
            autoPan: true
        }).openPopup();
    }

    function renderHasilAnalisisJangkauan(lat, lng, coverageFaskes, nearestOverall, coverageFeatures = []) {
        const info = document.getElementById('infoJangkauan');
        const text = document.getElementById('textInfoJangkauan');

        if (!info || !text) return;

        text.innerHTML = buildAnalisisJangkauanHtml(lat, lng, coverageFaskes, nearestOverall, coverageFeatures);
        info.classList.remove('hidden');
    }

    function analisisJangkauanTitik(lat, lng) {
        if (lat === null || lng === null || isNaN(lat) || isNaN(lng)) return;

        const bufferFeatures = semuaWilayah.filter(feature => isBufferFeature(feature));
        const coverageFeatures = bufferFeatures.filter(feature => pointInGeoJsonFeature(lat, lng, feature));

        const coverageFaskesRaw = coverageFeatures
            .map(feature => findFaskesByBufferFeature(feature))
            .filter(Boolean);

        const coverageFaskes = uniqueFaskesWithDistance(coverageFaskesRaw, lat, lng);
        const nearestOverall = getNearestFaskesFromPoint(lat, lng);

        lastAnalisisJangkauan = {
            lat,
            lng,
            coverageFeatures,
            coverageFaskes,
            nearestOverall
        };

        highlightBufferJangkauan(coverageFeatures);
        renderHasilAnalisisJangkauan(lat, lng, coverageFaskes, nearestOverall, coverageFeatures);
        updatePopupTitikAnalisis(lat, lng, coverageFaskes, nearestOverall, coverageFeatures);
    }

    map.on('click', function(e) {
        if (!modePilihTitik) return;
        pilihTitikDariMap(e.latlng.lat, e.latlng.lng, 'Titik Pilihan');
    });

    function resetFilter() {
        document.getElementById('searchInput').value = '';
        document.getElementById('filterJenis').value = '';
        document.getElementById('filterRawatInap').value = '';
        document.getElementById('radiusKm').value = '';
        document.getElementById('sortMode').value = 'nama_az';
        document.getElementById('infoTerdekat').classList.add('hidden');

        hapusRute();
        applyFilter(true);
    }

    function updateToggleButtons() {
        const btnAdmin = document.getElementById('btnAdmin');
        const btnBuffer = document.getElementById('btnBuffer');

        btnAdmin.className = showAdministrasi
            ? 'rounded-2xl bg-teal-700 text-white py-3 text-xs font-black shadow transition premium-btn'
            : 'rounded-2xl bg-slate-200 text-slate-700 py-3 text-xs font-black shadow transition premium-btn';

        btnBuffer.className = showBuffer
            ? 'rounded-2xl bg-amber-500 text-white py-3 text-xs font-black shadow transition premium-btn'
            : 'rounded-2xl bg-slate-200 text-slate-700 py-3 text-xs font-black shadow transition premium-btn';
    }

    function toggleLayerView(type) {
        if (type === 'administrasi') showAdministrasi = !showAdministrasi;
        if (type === 'buffer') showBuffer = !showBuffer;

        updateToggleButtons();
        applyFilter(false);
    }

    function ambilLokasiSaya() {
        if (!navigator.geolocation) {
            alert('Browser tidak mendukung geolocation.');
            return;
        }

        navigator.geolocation.getCurrentPosition(function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            modePilihTitik = false;
            updatePilihTitikButton();
            setTitikAnalisis(lat, lng, 'Lokasi GPS Saya');
        }, function() {
            alert('Gagal mengambil lokasi GPS. Izinkan akses lokasi pada browser.');
        });
    }

    function cariTerdekatGarisLurus() {
        if (markerRefs.length === 0) return null;

        let nearest = null;
        let minDistance = Infinity;

        markerRefs.forEach(item => {
            const latlng = item.layer.getLatLng();
            const distance = map.distance([userLat, userLng], [latlng.lat, latlng.lng]);

            if (distance < minDistance) {
                minDistance = distance;
                nearest = {
                    markerObj: item,
                    distance: distance,
                    duration: null,
                    method: 'garis_lurus'
                };
            }
        });

        return nearest;
    }

    async function cariFaskesTerdekat() {
        if (userLat === null || userLng === null) {
            alert('Klik tombol GPS Saya terlebih dahulu.');
            return;
        }

        if (markerRefs.length === 0) {
            alert('Tidak ada faskes yang sedang tampil.');
            return;
        }

        const btn = document.getElementById('btnTerdekat');
        const originalText = btn.innerText;

        btn.disabled = true;
        btn.innerText = 'Mencari rute...';
        btn.classList.add('opacity-70');

        try {
            const coordinates = [
                `${userLng},${userLat}`,
                ...markerRefs.map(item => {
                    const latlng = item.layer.getLatLng();
                    return `${latlng.lng},${latlng.lat}`;
                })
            ];

            const destinationIndexes = markerRefs.map((_, index) => index + 1).join(';');

            const url =
                `https://router.project-osrm.org/table/v1/driving/${coordinates.join(';')}` +
                `?sources=0&destinations=${destinationIndexes}&annotations=distance,duration`;

            const response = await fetch(url);
            const result = await response.json();

            if (!response.ok || !result.distances || !result.distances[0]) {
                throw new Error('OSRM gagal');
            }

            const distances = result.distances[0];
            const durations = result.durations ? result.durations[0] : [];

            let bestIndex = -1;
            let bestDistance = Infinity;
            let bestDuration = null;

            distances.forEach((distance, index) => {
                if (distance !== null && distance < bestDistance) {
                    bestDistance = distance;
                    bestDuration = durations[index] ?? null;
                    bestIndex = index;
                }
            });

            if (bestIndex === -1) throw new Error('Tidak ada rute valid');

            const nearest = {
                markerObj: markerRefs[bestIndex],
                distance: bestDistance,
                duration: bestDuration,
                method: 'jalan'
            };

            tampilkanFaskesTerdekat(nearest);
            buatRuteKeFaskes(nearest.markerObj.id);

        } catch (error) {
            const fallback = cariTerdekatGarisLurus();

            if (!fallback) {
                alert('Gagal mencari faskes terdekat.');
                return;
            }

            tampilkanFaskesTerdekat(fallback);
            buatRuteKeFaskes(fallback.markerObj.id);
        } finally {
            btn.disabled = false;
            btn.innerText = originalText;
            btn.classList.remove('opacity-70');
        }
    }

    function tampilkanFaskesTerdekat(nearest) {
        const faskes = nearest.markerObj.data;
        const tujuan = nearest.markerObj.layer.getLatLng();

        if (nearestCircle) map.removeLayer(nearestCircle);

        nearestCircle = L.circleMarker(tujuan, {
            radius: 22,
            color: '#0f766e',
            weight: 4,
            fillColor: '#14b8a6',
            fillOpacity: 0.25
        }).addTo(map);

        nearestCircle.bringToFront();
        nearest.markerObj.layer.openPopup();

        const jarakKm = (nearest.distance / 1000).toFixed(2);
        const waktuText = nearest.duration ? `${Math.round(nearest.duration / 60)} menit` : 'Tidak tersedia';
        const metodeText = nearest.method === 'jalan' ? 'jarak mengikuti jalan' : 'jarak garis lurus cadangan';

        document.getElementById('infoTerdekat').classList.remove('hidden');
        document.getElementById('textInfoTerdekat').innerHTML = `
            <b>${faskes.nama}</b><br>
            Jenis: ${faskes.jenis ?? '-'}<br>
            Jarak: ${jarakKm} km<br>
            Estimasi waktu: ${waktuText}<br>
            Metode: ${metodeText}
        `;

        map.setView(tujuan, 16);
    }

    function buatRuteKeFaskes(id) {
        if (userLat === null || userLng === null) {
            alert('Klik tombol GPS Saya terlebih dahulu.');
            return;
        }

        const markerObj = markerRefs.find(item => Number(item.id) === Number(id));

        if (!markerObj) {
            alert('Faskes tidak ditemukan.');
            return;
        }

        const tujuan = markerObj.layer.getLatLng();

        if (routeLine) {
            map.removeLayer(routeLine);
            routeLine = null;
        }

        if (routingControl) {
            map.removeControl(routingControl);
            routingControl = null;
        }

        routingControl = L.Routing.control({
            waypoints: [
                L.latLng(userLat, userLng),
                L.latLng(tujuan.lat, tujuan.lng)
            ],
            router: L.Routing.osrmv1({
                serviceUrl: 'https://router.project-osrm.org/route/v1',
                profile: 'driving'
            }),
            routeWhileDragging: false,
            addWaypoints: false,
            draggableWaypoints: false,
            fitSelectedRoutes: true,
            show: false,
            createMarker: function() {
                return null;
            },
            lineOptions: {
                styles: [
                    { color: '#0f766e', opacity: 0.95, weight: 7 },
                    { color: '#99f6e4', opacity: 0.9, weight: 4 }
                ]
            }
        }).addTo(map);

        routingControl.on('routesfound', function(e) {
            const route = e.routes[0];
            const jarakKm = (route.summary.totalDistance / 1000).toFixed(2);
            const waktuMenit = Math.round(route.summary.totalTime / 60);

            L.popup()
                .setLatLng(tujuan)
                .setContent(`
                    <div style="min-width:230px;font-size:13px;line-height:1.7;color:#475569;">
                        <h3 style="margin:0 0 8px 0;font-size:15px;font-weight:800;color:#0f172a;">
                            Rute ke ${markerObj.data.nama}
                        </h3>
                        <b>Jarak mengikuti jalan:</b> ${jarakKm} km<br>
                        <b>Estimasi waktu:</b> ${waktuMenit} menit<br>
                        <span style="color:#64748b;">Rute dibuat berdasarkan jalur jalan.</span>
                    </div>
                `)
                .openOn(map);
        });

        routingControl.on('routingerror', function() {
            alert('Rute jalan gagal. Menampilkan garis lurus cadangan.');

            routeLine = L.polyline([
                [userLat, userLng],
                [tujuan.lat, tujuan.lng]
            ], {
                color: '#0f766e',
                weight: 5,
                opacity: 0.8,
                dashArray: '10 8'
            }).addTo(map);

            map.fitBounds(routeLine.getBounds(), {
                padding: [80, 80]
            });
        });
    }

    function hapusRute() {
        if (routeLine) {
            map.removeLayer(routeLine);
            routeLine = null;
        }

        if (routingControl) {
            map.removeControl(routingControl);
            routingControl = null;
        }

        if (nearestCircle) {
            map.removeLayer(nearestCircle);
            nearestCircle = null;
        }

        document.getElementById('infoTerdekat').classList.add('hidden');
    }

    function fitSemuaData() {
        const layers = [
            ...markerRefs.map(item => item.layer),
            ...visibleBufferLayers
        ];

        if (layers.length === 0) {
            alert('Tidak ada data yang dapat ditampilkan.');
            return;
        }

        zoomToFilteredResults(markerRefs.map(item => item.layer), visibleBufferLayers);
    }

    function toggleFullscreenMap() {
        const target = document.querySelector('main');

        if (!document.fullscreenElement) {
            target.requestFullscreen?.();
        } else {
            document.exitFullscreen?.();
        }

        setTimeout(() => map.invalidateSize(), 300);
    }

    document.getElementById('searchInput').addEventListener('keyup', function() {
        hapusRute();
        applyFilter(true);
    });

    document.getElementById('filterJenis').addEventListener('change', function() {
        hapusRute();
        applyFilter(true);
    });

    ['filterRawatInap', 'sortMode'].forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('change', function() {
                hapusRute();
                applyFilter(true);
            });
        }
    });

    const radiusInput = document.getElementById('radiusKm');
    if (radiusInput) {
        radiusInput.addEventListener('input', function() {
            hapusRute();
            applyFilter(true);
        });
    }

    updatePilihTitikButton();

    Promise.all([
        fetch('/api/faskes').then(response => {
            if (!response.ok) throw new Error('API faskes tidak merespons');
            return response.json();
        }),
        fetch('/api/wilayah').then(response => {
            if (!response.ok) throw new Error('API wilayah tidak merespons');
            return response.json();
        })
    ])
    .then(([faskesData, wilayahData]) => {
        semuaFaskes = faskesData;
        semuaWilayah = wilayahData.features || [];

        document.getElementById('totalFaskes').innerText = semuaFaskes.length;
        document.getElementById('totalPolygon').innerText = semuaWilayah.length;

        updateToggleButtons();
        applyFilter(true);
    })
    .catch(error => {
        console.error(error);
        alert('Gagal memuat data dari API.');
    });
</script>

</body>
</html>