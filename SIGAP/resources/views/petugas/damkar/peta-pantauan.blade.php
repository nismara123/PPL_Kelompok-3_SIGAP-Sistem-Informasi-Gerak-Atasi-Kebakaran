
@extends('layouts.app')

@section('title', 'Peta Persebaran — SIGAP')

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
    .map-container,
    .map-container * {
        box-sizing: border-box;
    }

    .map-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        font-family: Arial, sans-serif;
        color: #292725;
    }

    .page-header {
        margin-bottom: 18px;
    }

    .page-header h1 {
        margin: 0 0 7px;
        color: #81272B;
        font-size: 28px;
        font-weight: 700;
    }

    .page-header p {
        margin: 0;
        color: #777;
        font-size: 14px;
        line-height: 1.6;
    }

    .map-layout {
        display: flex;
        align-items: stretch;
        width: 100%;
        height: 650px;
        background: #fff;
        border: 1px solid #E6E1DB;
        border-radius: 10px;
        overflow: hidden;
    }

    /* PANEL KIRI */
    .map-sidebar {
        width: 350px;
        min-width: 350px;
        height: 650px;
        padding: 20px;
        background: #fff;
        border-right: 1px solid #E6E1DB;
        overflow-y: auto;
    }

    .map-sidebar h3 {
        margin: 0 0 14px;
        color: #292725;
        font-size: 15px;
        font-weight: 600;
    }

    /* STATISTIK */
    .statistik-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .stat-item {
        padding: 13px;
        background: #F7F5F1;
        border-radius: 7px;
    }

    .stat-item span {
        display: block;
        margin-bottom: 7px;
        color: #777;
        font-size: 11px;
    }

    .stat-item strong {
        display: block;
        color: #81272B;
        font-size: 23px;
    }

    /* SECTION */
    .search-section,
    .filter-section,
    .location-section,
    .legend-section {
        margin-top: 20px;
        padding-top: 17px;
        border-top: 1px solid #EAE6E1;
    }

    #cariLaporan,
    #filterStatus {
        width: 100%;
        padding: 11px;
        border: 1px solid #DED9D3;
        border-radius: 6px;
        outline: none;
        background: #fff;
        color: #292725;
        font-size: 12px;
    }

    #cariLaporan:focus,
    #filterStatus:focus {
        border-color: #81272B;
    }

    #filterStatus {
        cursor: pointer;
    }

    .petunjuk {
        color: #888;
        font-size: 12px;
        line-height: 1.6;
    }

    /* DAFTAR LOKASI */
    .location-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .location-item {
        width: 100%;
        padding: 11px;
        text-align: left;
        background: #FAF8F5;
        border: 1px solid #EAE6E1;
        border-radius: 7px;
        cursor: pointer;
        transition: .2s;
    }

    .location-item:hover {
        background: #F9EEEE;
        border-color: #81272B;
    }

    .location-item.active {
        background: #F9EEEE;
        border-color: #81272B;
    }

    .location-item strong {
        display: block;
        margin-bottom: 5px;
        color: #81272B;
        font-size: 12px;
        font-weight: 700;
    }

    .location-item span {
        display: block;
        color: #777;
        font-size: 11px;
        line-height: 1.5;
    }

    .location-item small {
        display: block;
        margin-top: 6px;
        color: #999;
        font-size: 10px;
    }

    .empty-location {
        padding: 15px 10px;
        text-align: center;
        color: #999;
        background: #FAF8F5;
        border-radius: 7px;
        font-size: 12px;
    }

    /* LEGENDA */
    .legend-section p {
        color: #666;
        font-size: 13px;
        line-height: 1.7;
    }

    /* PETA */
    #map {
        flex: 1;
        min-width: 0;
        height: 650px;
        background: #E9EDE7;
    }

    .custom-fire-marker {
        background: transparent;
        border: none;
    }

    .fire-marker {
        font-size: 23px;
        filter: drop-shadow(0 1px 2px rgba(0,0,0,.35));
    }

    /* POPUP */
    .leaflet-popup-content-wrapper {
        padding: 0;
        border-radius: 9px;
        box-shadow: 0 8px 28px rgba(35,28,24,.18);
        overflow: hidden;
    }

    .leaflet-popup-content {
        width: 300px !important;
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .popup-kejadian {
        color: #302c29;
        background: #fff;
    }

    .popup-header {
        padding: 15px 17px 13px;
        background: #81272B;
        color: #fff;
    }

    .popup-header small {
        display: block;
        margin-bottom: 5px;
        color: rgba(255,255,255,.78);
        font-size: 10px;
        text-transform: uppercase;
    }

    .popup-header strong {
        display: block;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .popup-body {
        padding: 14px 17px 15px;
    }

    .popup-lokasi {
        margin: 0 0 13px;
        color: #49423d;
        font-size: 12px;
        line-height: 1.55;
    }

    .popup-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px 14px;
        padding-bottom: 13px;
        border-bottom: 1px solid #eee9e4;
    }

    .popup-field span {
        display: block;
        margin-bottom: 4px;
        color: #8a817a;
        font-size: 10px;
    }

    .popup-field strong {
        display: block;
        color: #39332f;
        font-size: 11px;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .popup-deskripsi {
        padding-top: 12px;
    }

    .popup-deskripsi span {
        display: block;
        margin-bottom: 5px;
        color: #8a817a;
        font-size: 10px;
    }

    .popup-deskripsi p {
        margin: 0;
        color: #49423d;
        font-size: 11px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .popup-status {
        display: inline-block;
        margin-top: 11px;
        padding: 5px 9px;
        border-radius: 4px;
        background: #f4eee8;
        color: #81272B;
        font-size: 10px;
        font-weight: 700;
    }

    .map-sidebar::-webkit-scrollbar {
        width: 5px;
    }

    .map-sidebar::-webkit-scrollbar-thumb {
        background: #D8D1C9;
        border-radius: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .map-layout {
            flex-direction: column;
            height: auto;
        }

        .map-sidebar {
            width: 100%;
            min-width: 0;
            height: auto;
            overflow: visible;
            border-right: none;
            border-bottom: 1px solid #E6E1DB;
        }

        #map {
            width: 100%;
            height: 450px;
            flex: none;
        }
    }

    @media (max-width: 480px) {
        .map-sidebar {
            padding: 17px;
        }

        #map {
            height: 350px;
        }
    }
</style>

<div class="map-container">

    <!-- HEADER -->
    <div class="page-header">
        <h1>Peta Pantauan</h1>
        <p>
            Pemantauan persebaran kejadian kebakaran hutan
            dan lahan di Kabupaten Banyumas.
        </p>
    </div>

    <div class="map-layout">

        <!-- PANEL KIRI -->
        <aside class="map-sidebar">

            <!-- RINGKASAN -->
            <h3>Ringkasan Kejadian</h3>

            <div class="statistik-grid">

                <div class="stat-item">
                    <span>Total Laporan</span>
                    <strong>{{ $statistik['total_laporan'] ?? 0 }}</strong>
                </div>

                <div class="stat-item">
                    <span>Titik Terpetakan</span>
                    <strong>{{ $statistik['total_titik'] ?? 0 }}</strong>
                </div>

                <div class="stat-item">
                    <span>Terverifikasi</span>
                    <strong>{{ $statistik['terverifikasi'] ?? 0 }}</strong>
                </div>

                <div class="stat-item">
                    <span>Menunggu</span>
                    <strong>{{ $statistik['menunggu'] ?? 0 }}</strong>
                </div>

            </div>

            <!-- PENCARIAN -->
            <div class="search-section">

                <h3>Cari Kejadian</h3>

                <input
                    type="text"
                    id="cariLaporan"
                    placeholder="Cari kode laporan atau nama desa..."
                    autocomplete="off"
                >

                <p
                    id="hasilPencarian"
                    class="petunjuk"
                    style="display:none;"
                ></p>

            </div>

            <!-- FILTER -->
            <div class="filter-section">

                <h3>Filter Status Penanganan</h3>

                <select id="filterStatus">
                    <option value="semua">Semua Status</option>
                    <option value="Terkirim">Terkirim</option>
                    <option value="Diterima">Diterima</option>
                    <option value="Sudah Ditangani">Sudah Ditangani</option>
                </select>

                <p
                    id="hasilFilter"
                    class="petunjuk"
                    style="margin-top:10px;"
                >
                    Menampilkan semua titik kejadian.
                </p>

            </div>

            <!-- DAFTAR LOKASI -->
            <div class="location-section">

                <h3>Daftar Lokasi Kejadian</h3>

                <div id="daftarLokasi" class="location-list">

                    <div class="empty-location">
                        Memuat data lokasi...
                    </div>

                </div>

            </div>

            <!-- LEGENDA -->
            <div class="legend-section">
                <h3>Legenda</h3>
                <p>🔥 Titik kejadian kebakaran</p>
                <p>Klik nama desa untuk melihat lokasinya pada peta.</p>
            </div>

        </aside>

        <!-- PETA -->
        <div id="map"></div>

    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // DATA LAPORAN
    const dataLaporan = @json($laporan);

    // PETA BANYUMAS
    const map = L.map('map').setView(
        [-7.43, 109.23],
        10
    );

    L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }
    ).addTo(map);

    // IKON API
    const ikonApi = L.divIcon({
        html: '<span class="fire-marker">🔥</span>',
        className: 'custom-fire-marker',
        iconSize: [28, 30],
        iconAnchor: [14, 25]
    });

    const daftarMarker = [];

    // ESCAPE HTML
    function escapeHtml(value) {
        return String(value ?? '-').replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    // MEMBUAT POPUP
    function buatPopup(item) {

        const kode = escapeHtml(item.kode_laporan || '-');
        const lokasi = escapeHtml(item.lokasi || '-');
        const desa = escapeHtml(item.desa_kelurahan || 'Belum tersedia');
        const kecamatan = escapeHtml(item.kecamatan || 'Belum tersedia');
        const waktu = escapeHtml(item.waktu_kejadian || '-');
        const status = escapeHtml(item.status || '-');

        const statusPenanganan = escapeHtml(
            item.status_penanganan || '-'
        );

        const risiko = escapeHtml(
            item.tingkat_risiko || 'Belum dinilai'
        );

        const deskripsi = escapeHtml(
            item.deskripsi || 'Tidak ada deskripsi.'
        );

        const latitude = Number(item.latitude);
        const longitude = Number(item.longitude);

        return `
            <article class="popup-kejadian">

                <header class="popup-header">
                    <small>Informasi Kejadian</small>
                    <strong>${kode}</strong>
                </header>

                <div class="popup-body">

                    <p class="popup-lokasi">
                        <strong>${lokasi}</strong><br>
                        ${desa} · ${kecamatan}
                    </p>

                    <div class="popup-grid">

                        <div class="popup-field">
                            <span>Waktu Kejadian</span>
                            <strong>${waktu}</strong>
                        </div>

                        <div class="popup-field">
                            <span>Status Laporan</span>
                            <strong>${status}</strong>
                        </div>

                        <div class="popup-field">
                            <span>Status Penanganan</span>
                            <strong>${statusPenanganan}</strong>
                        </div>

                        <div class="popup-field">
                            <span>Tingkat Risiko</span>
                            <strong>${risiko}</strong>
                        </div>

                        <div class="popup-field">
                            <span>Koordinat</span>
                            <strong>
                                ${latitude.toFixed(5)}, ${longitude.toFixed(5)}
                            </strong>
                        </div>

                    </div>

                    <div class="popup-deskripsi">
                        <span>Deskripsi Kejadian</span>
                        <p>${deskripsi}</p>
                    </div>

                    <div class="popup-status">
                        ${statusPenanganan}
                    </div>

                </div>
            </article>
        `;
    }

    // MEMBUAT MARKER
    dataLaporan.forEach(function(item) {

        const latitude = parseFloat(item.latitude);
        const longitude = parseFloat(item.longitude);

        if (
            !Number.isFinite(latitude) ||
            !Number.isFinite(longitude) ||
            latitude < -90 ||
            latitude > 90 ||
            longitude < -180 ||
            longitude > 180
        ) {
            return;
        }

        const marker = L.marker(
            [latitude, longitude],
            { icon: ikonApi }
        );

        marker.bindPopup(buatPopup(item), {
            maxWidth: 320,
            minWidth: 280,
            closeButton: true,
            autoPan: true
        });

        daftarMarker.push({
            marker: marker,
            item: item
        });

    });

    // ELEMEN HALAMAN
    const inputCari = document.getElementById('cariLaporan');
    const filterStatus = document.getElementById('filterStatus');
    const hasilPencarian = document.getElementById('hasilPencarian');
    const hasilFilter = document.getElementById('hasilFilter');
    const daftarLokasi = document.getElementById('daftarLokasi');

    // MENAMPILKAN DAFTAR LOKASI DI PANEL KIRI
    function tampilkanDaftarLokasi(data) {

        daftarLokasi.innerHTML = '';

        if (data.length === 0) {
            daftarLokasi.innerHTML = `
                <div class="empty-location">
                    Tidak ada lokasi yang sesuai.
                </div>
            `;
            return;
        }

        data.forEach(function(dataItem) {

            const item = dataItem.item;

            const desa = item.desa_kelurahan || 'Nama desa belum tersedia';
            const kecamatan = item.kecamatan || 'Kecamatan belum tersedia';
            const kode = item.kode_laporan || '-';
            const status = item.status_penanganan || '-';

            const tombol = document.createElement('button');

            tombol.type = 'button';
            tombol.className = 'location-item';

            tombol.innerHTML = `
                <strong>${escapeHtml(desa)}</strong>
                <span>${escapeHtml(kecamatan)}</span>
                <small>
                    ${escapeHtml(kode)} · ${escapeHtml(status)}
                </small>
            `;

            tombol.addEventListener('click', function() {

                // HAPUS STATUS AKTIF SEBELUMNYA
                document.querySelectorAll('.location-item')
                    .forEach(function(el) {
                        el.classList.remove('active');
                    });

                tombol.classList.add('active');

                // ARAHKAN PETA KE MARKER
                map.setView(
                    dataItem.marker.getLatLng(),
                    14
                );

                dataItem.marker.openPopup();

            });

            daftarLokasi.appendChild(tombol);

        });

    }

    // FILTER DAN PENCARIAN
    function terapkanFilter() {

        const keyword = inputCari.value.toLowerCase().trim();
        const statusDipilih = filterStatus.value;

        const hasil = daftarMarker.filter(function(dataItem) {

            const item = dataItem.item;

            const kode = String(item.kode_laporan || '').toLowerCase();
            const lokasi = String(item.lokasi || '').toLowerCase();
            const desa = String(item.desa_kelurahan || '').toLowerCase();
            const kecamatan = String(item.kecamatan || '').toLowerCase();

            const statusPenanganan = String(
                item.status_penanganan || ''
            );

            const cocokPencarian =
                kode.includes(keyword) ||
                lokasi.includes(keyword) ||
                desa.includes(keyword) ||
                kecamatan.includes(keyword);

            const cocokStatus =
                statusDipilih === 'semua' ||
                statusPenanganan === statusDipilih;

            return cocokPencarian && cocokStatus;

        });

        // TUTUP POPUP
        map.closePopup();

        // HAPUS SEMUA MARKER
        daftarMarker.forEach(function(dataItem) {

            if (map.hasLayer(dataItem.marker)) {
                map.removeLayer(dataItem.marker);
            }

        });

        // TAMPILKAN MARKER HASIL FILTER
        hasil.forEach(function(dataItem) {
            dataItem.marker.addTo(map);
        });

        // UPDATE DAFTAR LOKASI
        tampilkanDaftarLokasi(hasil);

        // INFORMASI PENCARIAN
        if (keyword !== '') {
            hasilPencarian.style.display = 'block';
            hasilPencarian.textContent =
                hasil.length + ' laporan ditemukan.';
        } else {
            hasilPencarian.style.display = 'none';
        }

        // INFORMASI FILTER
        hasilFilter.textContent =
            'Menampilkan ' + hasil.length +
            ' dari ' + daftarMarker.length +
            ' titik kejadian.';

    }

    // EVENT PENCARIAN
    inputCari.addEventListener('input', terapkanFilter);

    // EVENT FILTER
    filterStatus.addEventListener('change', terapkanFilter);

    // TAMPILKAN DATA AWAL
    terapkanFilter();

    // UKURAN PETA
    setTimeout(function() {
        map.invalidateSize();
    }, 500);

    window.addEventListener('resize', function() {
        map.invalidateSize();
    });

});
</script>

@endsection
