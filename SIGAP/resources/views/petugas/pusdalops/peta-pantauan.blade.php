
@extends('layouts.app')

@section('title', 'Peta Pantauan — SIGAP')

@section('content')


    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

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

        /* HEADER */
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

        /* LAYOUT UTAMA */
        .map-layout {
            display: flex;
            align-items: stretch;
            width: 100%;
            height: 620px;
            background: #fff;
            border: 1px solid #E6E1DB;
            border-radius: 10px;
            overflow: hidden;
        }

        /* PANEL KIRI */
        .map-sidebar {
            width: 340px;
            min-width: 340px;
            height: 620px;
            padding: 22px;
            background: #fff;
            border-right: 1px solid #E6E1DB;
            overflow-y: auto;
        }

        .map-sidebar h3 {
            margin: 0 0 15px;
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

        /* BAGIAN PANEL */
        .search-section,
        .detail-section,
        .legend-section {
            margin-top: 23px;
            padding-top: 19px;
            border-top: 1px solid #EAE6E1;
        }

        /* PENCARIAN */
        #cariLaporan {
            width: 100%;
            padding: 11px;
            border: 1px solid #DED9D3;
            border-radius: 6px;
            outline: none;
            font-size: 12px;
        }

        #cariLaporan:focus {
            border-color: #81272B;
        }

        .petunjuk {
            color: #888;
            font-size: 12px;
            line-height: 1.6;
        }

        /* POPUP DETAIL KEJADIAN */
        .leaflet-popup-content-wrapper {
            padding: 0;
            border-radius: 9px;
            box-shadow: 0 8px 28px rgba(35, 28, 24, 0.18);
            overflow: hidden;
        }

        .leaflet-popup-content {
            width: 300px !important;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .leaflet-popup-tip {
            box-shadow: none;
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
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .popup-header strong {
            display: block;
            font-size: 14px;
            font-weight: 700;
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
            font-weight: 600;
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
            white-space: normal;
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



        /* LEGENDA */
        .legend-section p {
            color: #666;
            font-size: 13px;
        }

        /* PETA */
        #map {
            flex: 1;
            min-width: 0;
            height: 620px;
            background: #E9EDE7;
        }

        /* IKON API */
        .custom-fire-marker {
            background: transparent;
            border: none;
        }

        .fire-marker {
            font-size: 23px;
            filter: drop-shadow(0 1px 2px rgba(0,0,0,0.35));
        }

        /* SCROLLBAR PANEL */
        .map-sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .map-sidebar::-webkit-scrollbar-thumb {
            background: #D8D1C9;
            border-radius: 10px;
        }

        /* RESPONSIVE TABLET DAN HP */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 24px;
            }

            .map-layout {
                flex-direction: column;
                height: auto;
            }

            .map-sidebar {
                width: 100%;
                min-width: 0;
                height: auto;
                max-height: none;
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
            .page-header h1 {
                font-size: 21px;
            }

            .page-header p {
                font-size: 13px;
            }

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

        <!-- PANEL INFORMASI KIRI -->
        <aside class="map-sidebar">

            <h3>Ringkasan Kejadian</h3>

            <div class="statistik-grid">

                <div class="stat-item">
                    <span>Total Laporan</span>
                    <strong>{{ $statistik['total_laporan'] }}</strong>
                </div>

                <div class="stat-item">
                    <span>Titik Terpetakan</span>
                    <strong>{{ $statistik['total_titik'] }}</strong>
                </div>

                <div class="stat-item">
                    <span>Terverifikasi</span>
                    <strong>{{ $statistik['terverifikasi'] }}</strong>
                </div>

                <div class="stat-item">
                    <span>Menunggu</span>
                    <strong>{{ $statistik['menunggu'] }}</strong>
                </div>

            </div>

            <!-- PENCARIAN -->
            <div class="search-section">
                <h3>Cari Kejadian</h3>

                <input
                    type="text"
                    id="cariLaporan"
                    placeholder="Cari kode laporan atau lokasi..."
                >

                <p
                    id="hasilPencarian"
                    class="petunjuk"
                    style="display:none;"
                ></p>
            </div>

            <!-- LEGENDA -->
            <div class="legend-section">
                <h3>Legenda</h3>
                <p>🔥 Titik kejadian kebakaran</p>
            </div>

        </aside>

        <!-- AREA PETA -->
        <div id="map"></div>

    </div>

</div>

<!-- LEAFLET JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Membuat peta Kabupaten Banyumas
    const map = L.map('map').setView(
        [-7.43, 109.23],
        10
    );

    // OpenStreetMap
    L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }
    ).addTo(map);

    // Ikon titik api
    const ikonApi = L.divIcon({
        html: '<span class="fire-marker">🔥</span>',
        className: 'custom-fire-marker',
        iconSize: [28, 30],
        iconAnchor: [14, 25]
    });

    // Data laporan dari database
    const dataLaporan = @json($laporan);

    // Menyimpan marker
    const daftarMarker = [];

    // Mengamankan data sebelum dimasukkan ke HTML popup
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

    // Menyusun informasi kejadian pada popup peta
    function buatPopup(item) {
        const kode = escapeHtml(item.kode_laporan || 'Kode laporan tidak tersedia');
        const lokasi = escapeHtml(item.lokasi || '-');
        const kecamatan = escapeHtml(item.kecamatan || '-');
        const desa = escapeHtml(item.desa_kelurahan || '-');
        const waktu = escapeHtml(item.waktu_kejadian || '-');
        const status = escapeHtml(item.status || '-');
        const risiko = escapeHtml(item.tingkat_risiko || 'Belum dinilai');
        const deskripsi = escapeHtml(item.deskripsi || 'Tidak ada deskripsi.');

        return `
            <article class="popup-kejadian">
                <header class="popup-header">
                    <small>Informasi kejadian</small>
                    <strong>${kode}</strong>
                </header>

                <div class="popup-body">
                    <p class="popup-lokasi">
                        <strong>${lokasi}</strong><br>
                        ${desa} · ${kecamatan}
                    </p>

                    <div class="popup-grid">
                        <div class="popup-field">
                            <span>Waktu kejadian</span>
                            <strong>${waktu}</strong>
                        </div>
                        <div class="popup-field">
                            <span>Status laporan</span>
                            <strong>${status}</strong>
                        </div>
                        <div class="popup-field">
                            <span>Tingkat risiko</span>
                            <strong>${risiko}</strong>
                        </div>
                        <div class="popup-field">
                            <span>Koordinat</span>
                            <strong>${Number(item.latitude).toFixed(5)}, ${Number(item.longitude).toFixed(5)}</strong>
                        </div>
                    </div>

                    <div class="popup-deskripsi">
                        <span>Deskripsi kejadian</span>
                        <p>${deskripsi}</p>
                    </div>

                    <div class="popup-status">${status}</div>
                </div>
            </article>
        `;
    }

// Membuat marker dari setiap laporan
    dataLaporan.forEach(function(item) {

        const latitude = parseFloat(item.latitude);
        const longitude = parseFloat(item.longitude);

        // Memastikan koordinat valid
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
        ).addTo(map);

        // Detail kejadian tampil sebagai popup saat marker dipilih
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

    // FITUR PENCARIAN
    document.getElementById('cariLaporan')
        .addEventListener('input', function() {

            const keyword = this.value.toLowerCase().trim();

            const hasil = daftarMarker.filter(function(data) {

                const kode = (data.item.kode_laporan || '').toLowerCase();
                const lokasi = (data.item.lokasi || '').toLowerCase();

                return kode.includes(keyword) ||
                       lokasi.includes(keyword);
            });

            const info = document.getElementById('hasilPencarian');

            // Jika kolom pencarian kosong
            if (keyword === '') {

                info.style.display = 'none';

                daftarMarker.forEach(function(data) {
                    data.marker.addTo(map);
                });

                return;
            }

            info.style.display = 'block';
            info.textContent = hasil.length + ' laporan ditemukan.';

            // Sembunyikan seluruh marker
            daftarMarker.forEach(function(data) {
                map.removeLayer(data.marker);
            });

            // Tampilkan marker sesuai pencarian
            hasil.forEach(function(data) {
                data.marker.addTo(map);
            });

            // Arahkan peta ke hasil pencarian pertama
            if (hasil.length > 0) {

                const dataPertama = hasil[0];

                map.setView(
                    dataPertama.marker.getLatLng(),
                    13
                );

                dataPertama.marker.openPopup();
            }
        });

    // Memastikan ukuran peta menyesuaikan layout
    window.addEventListener('load', function() {
        setTimeout(function() {
            map.invalidateSize();
        }, 500);
    });

    window.addEventListener('resize', function() {
        map.invalidateSize();
    });

</script>

@endsection
