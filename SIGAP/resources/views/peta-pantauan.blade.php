
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Peta Pantauan - SIGAP Banyumas</title>

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 26px;
            font-family: Arial, sans-serif;
            background: #F7F5F1;
            color: #292725;
        }

        .map-container {
            max-width: 1200px;
            margin: 0 auto;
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

        /* DETAIL LAPORAN */
        .detail-kode {
            margin-bottom: 15px;
            color: #81272B;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .detail-baris {
            margin-bottom: 13px;
        }

        .detail-baris span {
            display: block;
            margin-bottom: 4px;
            color: #888;
            font-size: 11px;
        }

        .detail-baris strong {
            display: block;
            color: #333;
            font-size: 12px;
            font-weight: 500;
            line-height: 1.5;
            overflow-wrap: anywhere;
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
            body {
                padding: 15px;
            }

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
            body {
                padding: 12px;
            }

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
</head>

<body>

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

            <!-- DETAIL LAPORAN -->
            <div class="detail-section">

                <h3>Informasi Kejadian</h3>

                <p class="petunjuk" id="petunjukDetail">
                    Pilih titik api pada peta untuk melihat
                    informasi kejadian.
                </p>

                <div id="isiDetail" style="display:none;">

                    <div class="detail-kode" id="detailKode"></div>

                    <div class="detail-baris">
                        <span>Lokasi</span>
                        <strong id="detailLokasi"></strong>
                    </div>

                    <div class="detail-baris">
                        <span>Waktu Kejadian</span>
                        <strong id="detailWaktu"></strong>
                    </div>

                    <div class="detail-baris">
                        <span>Deskripsi</span>
                        <strong id="detailDeskripsi"></strong>
                    </div>

                    <div class="detail-baris">
                        <span>Status</span>
                        <strong id="detailStatus"></strong>
                    </div>

                    <div class="detail-baris">
                        <span>Tingkat Risiko</span>
                        <strong id="detailRisiko"></strong>
                    </div>

                </div>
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

    // Menampilkan detail pada panel kiri
    function tampilkanDetail(item) {

        document.getElementById('petunjukDetail').style.display = 'none';
        document.getElementById('isiDetail').style.display = 'block';

        document.getElementById('detailKode').textContent =
            '🔥 ' + (item.kode_laporan || '-');

        document.getElementById('detailLokasi').textContent =
            item.lokasi || '-';

        document.getElementById('detailWaktu').textContent =
            item.waktu_kejadian || '-';

        document.getElementById('detailDeskripsi').textContent =
            item.deskripsi || '-';

        document.getElementById('detailStatus').textContent =
            item.status || '-';

        document.getElementById('detailRisiko').textContent =
            item.tingkat_risiko || '-';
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

        // Klik titik api untuk melihat detail
        marker.on('click', function() {
            tampilkanDetail(item);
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

                tampilkanDetail(dataPertama.item);
            }
        });

    // Memastikan ukuran peta menyesuaikan layout
    window.addEventListener('load', function() {
        setTimeout(function() {
            map.invalidateSize();
        }, 300);
    });

    window.addEventListener('resize', function() {
        map.invalidateSize();
    });

</script>

</body>
</html>
