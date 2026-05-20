<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIG Faskes Medan Kota</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css"/>

    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        #map {
            height: calc(100vh - 76px);
            width: 100%;
            z-index: 1;
        }

        .leaflet-routing-container {
            display: none !important;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 18px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.22);
        }

        .leaflet-popup-content {
            margin: 14px 16px;
            font-family: Arial, sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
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
            box-shadow: 0 14px 35px rgba(15,23,42,0.22) !important;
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
            transform: translateX(-420px);
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">

<header class="h-[76px] bg-gradient-to-r from-teal-700 via-emerald-700 to-cyan-700 shadow-xl px-6 flex items-center justify-between">
    <div class="min-w-0">
        <h1 class="text-white text-xl md:text-2xl font-bold tracking-wide truncate">
            SIG Pemetaan Fasilitas Kesehatan Kecamatan Medan Kota
        </h1>
        <p class="text-teal-50/90 text-xs md:text-sm mt-1 truncate">
            Laravel • PostgreSQL/PostGIS • QGIS • Leaflet Routing
        </p>
    </div>

    <div class="hidden md:flex items-center gap-3 ml-6">
        <div class="bg-white/15 text-white px-4 py-2 rounded-2xl min-w-[105px]">
            <p class="text-[11px] uppercase tracking-wide text-white/75">Faskes</p>
            <p id="totalFaskes" class="text-2xl font-bold leading-none mt-1">0</p>
        </div>

        <div class="bg-white/15 text-white px-4 py-2 rounded-2xl min-w-[105px]">
            <p class="text-[11px] uppercase tracking-wide text-white/75">Polygon</p>
            <p id="totalPolygon" class="text-2xl font-bold leading-none mt-1">0</p>
        </div>

        <div class="bg-white/15 text-white px-4 py-2 rounded-2xl min-w-[105px]">
            <p class="text-[11px] uppercase tracking-wide text-white/75">Filter</p>
            <p id="hasilFilterHeader" class="text-2xl font-bold leading-none mt-1">0</p>
        </div>
    </div>
</header>

<main class="relative">

    <button
        onclick="toggleSidebar()"
        class="absolute top-4 left-4 z-[1200] rounded-2xl bg-white/95 backdrop-blur px-4 py-2 text-sm font-bold text-slate-700 shadow-xl border border-white/70 hover:bg-slate-50 transition">
        ☰ Menu
    </button>

    <aside
        id="sidebar"
        class="absolute top-4 left-4 z-[1100] w-[340px] max-h-[calc(100vh-105px)] overflow-hidden rounded-[26px] border border-white/70 glass-card shadow-2xl transition-transform duration-300">

        <div class="px-5 py-4 border-b border-slate-200/80 ml-20">
            <h2 class="text-xl font-bold text-slate-800">Kontrol Peta</h2>
            <p class="text-sm text-slate-500 mt-1">
                Filter, rute terdekat, buffer, dan batas wilayah.
            </p>
        </div>

        <div class="p-5 space-y-4 overflow-y-auto custom-scroll max-h-[calc(100vh-190px)]">

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Cari Faskes</label>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Apotek, Klinik, RS..."
                    class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm outline-none focus:ring-2 focus:ring-emerald-500"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Filter Jenis</label>
                <select
                    id="filterJenis"
                    class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm outline-none focus:ring-2 focus:ring-emerald-500"
                >
                    <option value="">Semua Jenis</option>
                    <option value="Rumah Sakit Umum">Rumah Sakit Umum</option>
                    <option value="Rumah Sakit">Rumah Sakit</option>
                    <option value="Puskesmas">Puskesmas</option>
                    <option value="Apotek">Apotek</option>
                    <option value="Praktik Dokter Umum">Praktik Dokter Umum</option>
                    <option value="Praktik Dokter Gigi">Praktik Dokter Gigi</option>
                    <option value="Laboratorium Medis">Laboratorium Medis</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button onclick="ambilLokasiSaya()" class="rounded-2xl bg-emerald-600 text-white py-3 text-sm font-bold shadow-lg hover:bg-emerald-700 transition">
                    GPS Saya
                </button>

                <button onclick="hapusRute()" class="rounded-2xl bg-rose-600 text-white py-3 text-sm font-bold shadow-lg hover:bg-rose-700 transition">
                    Hapus Rute
                </button>
            </div>

            <button
                id="btnTerdekat"
                onclick="cariFaskesTerdekat()"
                class="w-full rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 text-sm font-bold shadow-lg hover:scale-[1.01] transition">
                Cari Faskes Terdekat
            </button>

            <div class="grid grid-cols-2 gap-3">
                <button id="btnAdmin" onclick="toggleLayerView('administrasi')" class="rounded-2xl bg-emerald-600 text-white py-3 text-xs font-bold shadow-md transition">
                    Batas Wilayah
                </button>

                <button id="btnBuffer" onclick="toggleLayerView('buffer')" class="rounded-2xl bg-amber-500 text-white py-3 text-xs font-bold shadow-md transition">
                    Buffer Faskes
                </button>
            </div>

            <button onclick="resetFilter()" class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 text-sm text-slate-700 font-bold hover:bg-slate-100 transition">
                Reset Filter
            </button>

            <div id="infoTerdekat" class="hidden rounded-3xl border border-blue-100 bg-blue-50 p-4">
                <h3 class="font-bold text-blue-800 mb-2">Faskes Terdekat</h3>
                <p id="textInfoTerdekat" class="text-sm leading-6 text-blue-700"></p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                <h3 class="font-bold text-slate-800 mb-3">Legenda</h3>

                <div class="grid grid-cols-2 gap-y-2 gap-x-3 text-xs text-slate-600">
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-500"></span> Rumah Sakit</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-green-500"></span> Puskesmas</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-amber-500"></span> Apotek</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-blue-500"></span> Dokter</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-violet-500"></span> Dokter Gigi</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-cyan-500"></span> Lab</div>
                    <div class="flex items-center gap-2 col-span-2"><span class="w-4 h-3 rounded bg-teal-500/20 border border-teal-700"></span> Batas Administrasi</div>
                    <div class="flex items-center gap-2 col-span-2"><span class="w-4 h-3 rounded bg-amber-400/25 border border-amber-600 border-dashed"></span> Buffer Jangkauan</div>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-bold text-slate-800">Daftar Faskes</h3>
                    <span id="jumlahData" class="text-xs bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full">0 data</span>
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

    const cartoVoyager = L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap &copy; CARTO',
        subdomains: 'abcd',
        maxZoom: 20
    });

    const cartoLight = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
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

    const esriTopo = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: 'Tiles &copy; Esri',
            maxZoom: 20
        }
    );

    cartoVoyager.addTo(map);

    const administrasiLayer = L.layerGroup().addTo(map);
    const bufferLayer = L.layerGroup().addTo(map);
    const markerLayer = L.layerGroup().addTo(map);

    L.control.layers(
        {
            "Carto Voyager": cartoVoyager,
            "Carto Light": cartoLight,
            "Carto Dark": cartoDark,
            "OpenStreetMap": osm,
            "Esri Street": esriStreet,
            "Esri Topographic": esriTopo,
            "Esri Satellite": esriSatellite
        },
        {
            "Batas Administrasi": administrasiLayer,
            "Buffer Faskes": bufferLayer,
            "Marker Faskes": markerLayer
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
        return `
            <div style="min-width:235px">
                <h3 style="margin:0 0 8px 0;font-size:16px;font-weight:700;color:#0f172a;">${faskes.nama}</h3>
                <div style="font-size:13px;line-height:1.7;color:#475569;">
                    <b>Jenis:</b> ${faskes.jenis ?? '-'}<br>
                    <b>Alamat:</b> ${faskes.alamat ?? '-'}<br>
                    <b>Jam:</b> ${faskes.jam_buka ?? '-'} - ${faskes.jam_tutup ?? '-'}<br>
                    <b>Rawat Inap:</b> ${faskes.rawat_inap ? 'Ya' : 'Tidak'}
                </div>
                <button onclick="buatRuteKeFaskes(${faskes.id})"
                    style="margin-top:12px;width:100%;padding:10px 12px;border:none;border-radius:12px;background:linear-gradient(90deg,#0f766e,#10b981);color:white;font-weight:600;cursor:pointer;">
                    Rute Mengikuti Jalan
                </button>
            </div>
        `;
    }

    function popupWilayahHtml(feature) {
        const props = feature.properties || {};

        return `
            <div style="min-width:220px">
                <h3 style="margin:0 0 8px 0;font-size:15px;font-weight:700;color:#0f172a;">${props.nama_area ?? 'Wilayah'}</h3>
                <div style="font-size:13px;line-height:1.7;color:#475569;">
                    <b>Kategori:</b> ${props.kategori ?? '-'}<br>
                    <b>Luas:</b> ${props.luas_ha ?? '-'} ha<br>
                    <b>Keterangan:</b><br>${props.keterangan ?? '-'}
                </div>
            </div>
        `;
    }

    function getFilteredFaskes() {
        const search = normalizeText(document.getElementById('searchInput').value);
        const filterJenis = document.getElementById('filterJenis').value;

        return semuaFaskes.filter(item => {
            const nama = normalizeText(item.nama);
            const jenis = normalizeText(item.jenis);
            const alamat = normalizeText(item.alamat);

            const matchSearch = search === '' || nama.includes(search) || jenis.includes(search) || alamat.includes(search);
            const matchJenis = filterJenis === '' || item.jenis === filterJenis;

            return matchSearch && matchJenis;
        });
    }

    function getBufferFeaturesByFilteredFaskes(filteredFaskes) {
        const filteredNames = filteredFaskes.map(item => normalizeText(item.nama));

        return semuaWilayah.filter(feature => {
            const kategori = normalizeText(feature.properties?.kategori || '');

            if (!kategori.includes('buffer')) return false;

            const namaArea = normalizeText(feature.properties?.nama_area || '');

            return filteredNames.some(namaFaskes => {
                const exactPattern = normalizeText(`buffer ${namaFaskes}`);
                return namaArea === exactPattern || namaArea.includes(namaFaskes);
            });
        });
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
                            fillOpacity: 0.10
                        },
                        onEachFeature: function(feature, layer) {
                            layer.bindPopup(popupWilayahHtml(feature));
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
                        fillColor: '#fbbf24',
                        fillOpacity: 0.16,
                        dashArray: '8 6'
                    },
                    onEachFeature: function(feature, layer) {
                        layer.bindPopup(popupWilayahHtml(feature));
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
            item.className = 'rounded-3xl border border-slate-200 bg-white p-4 shadow-sm hover:shadow-md hover:border-emerald-200 transition cursor-pointer';

            item.innerHTML = `
                <div class="flex items-start gap-3">
                    <div class="w-4 h-4 rounded-full mt-1 shrink-0" style="background:${getJenisColor(faskes.jenis)}"></div>
                    <div class="flex-1">
                        <h4 class="font-bold text-slate-800 leading-snug">${faskes.nama}</h4>
                        <p class="text-sm text-slate-500 mt-1">${faskes.jenis ?? '-'}</p>
                        <p class="text-xs text-slate-400 mt-1 leading-5">${faskes.alamat ?? '-'}</p>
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

        renderList(filteredFaskes);

        if (shouldZoom) {
            zoomToFilteredResults(currentMarkerLayers, visibleBufferLayers);
        }
    }

    function resetFilter() {
        document.getElementById('searchInput').value = '';
        document.getElementById('filterJenis').value = '';
        document.getElementById('infoTerdekat').classList.add('hidden');

        hapusRute();
        applyFilter(true);
    }

    function updateToggleButtons() {
        const btnAdmin = document.getElementById('btnAdmin');
        const btnBuffer = document.getElementById('btnBuffer');

        btnAdmin.className = showAdministrasi
            ? 'rounded-2xl bg-emerald-600 text-white py-3 text-xs font-bold shadow-md transition'
            : 'rounded-2xl bg-slate-200 text-slate-700 py-3 text-xs font-bold shadow-md transition';

        btnBuffer.className = showBuffer
            ? 'rounded-2xl bg-amber-500 text-white py-3 text-xs font-bold shadow-md transition'
            : 'rounded-2xl bg-slate-200 text-slate-700 py-3 text-xs font-bold shadow-md transition';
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
            userLat = position.coords.latitude;
            userLng = position.coords.longitude;

            if (userMarker) map.removeLayer(userMarker);

            userMarker = L.marker([userLat, userLng]).addTo(map)
                .bindPopup('<b>Lokasi Saya</b><br>Posisi GPS pengguna.')
                .openPopup();

            map.setView([userLat, userLng], 16);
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
            color: '#1d4ed8',
            weight: 4,
            fillColor: '#60a5fa',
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
                    { color: '#1d4ed8', opacity: 0.95, weight: 7 },
                    { color: '#93c5fd', opacity: 0.9, weight: 4 }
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
                        <h3 style="margin:0 0 8px 0;font-size:15px;font-weight:700;color:#0f172a;">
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
                color: '#2563eb',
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

    document.getElementById('searchInput').addEventListener('keyup', function() {
        hapusRute();
        applyFilter(true);
    });

    document.getElementById('filterJenis').addEventListener('change', function() {
        hapusRute();
        applyFilter(true);
    });

    Promise.all([
        fetch('/api/faskes').then(response => response.json()),
        fetch('/api/wilayah').then(response => response.json())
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