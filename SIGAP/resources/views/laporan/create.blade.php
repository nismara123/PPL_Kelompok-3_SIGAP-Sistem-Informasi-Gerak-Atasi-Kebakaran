<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Form Laporan Karhutla - SIGAP</title>
    <link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff3ee;
            margin: 0;
            padding: 40px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            border-top: 5px solid #f4512c;
        }

        h2 {
            color: #d93620;
            text-align: center;
            margin-bottom: 12px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        label {
            display: block;
            font-weight: bold;
            margin-top: 20px;
            color: #333;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            transition: 0.2s;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #f4512c;
            box-shadow: 0 0 0 2px rgba(244,81,44,0.12);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input[type="file"] {
            background: #fffaf8;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button {
            background: #fff0e9;
            color: #d93620;
            border: 1px solid #ffded2;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 10px;
        }

        input[type="file"]::file-selector-button:hover {
            background: #ffe1d6;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 28px;
            background: #f4512c;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #d93620;
        }

        .error {
            color: #b42318;
            background: #fff0ee;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 18px;
            border: 1px solid #f5c6c2;
        }

        .error p {
            margin: 5px 0;
            font-size: 14px;
        }

        .info {
            background: #fff0e9;
            color: #a8321c;
            padding: 13px;
            border-radius: 7px;
            border: 1px solid #ffded2;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            body {
                padding: 25px 12px;
            }

            .container {
                padding: 22px;
            }

            h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Form Pelaporan Karhutla</h2>

    <p class="subtitle">
        Silakan isi informasi kejadian kebakaran hutan dan lahan.
    </p>

    <div class="info">
        Pelaporan dapat dilakukan tanpa membuat akun.
    </div>

    {{-- Menampilkan pesan kesalahan validasi --}}
    @if ($errors->any())
        <div class="error">
            <strong>Periksa kembali data laporan kamu:</strong>

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Form pengiriman laporan --}}
    <form action="{{ route('laporan.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label for="lokasi">Lokasi Kejadian</label>

        <input
            type="text"
            id="lokasi"
            name="lokasi"
            placeholder="Masukkan lokasi kejadian"
            value="{{ old('lokasi') }}"
            required
        >
        
        <label>Tentukan Titik Lokasi Kebakaran</label>

        <p style="font-size:13px; color:#777; margin-top:6px;">
            Klik pada peta untuk menentukan lokasi kejadian.
        </p>

        <div id="map" style="
            height:350px;
            width:100%;
            margin-top:10px;
            border-radius:8px;
            border:1px solid #ddd;
            z-index:1;
        "></div>
        
<button type="button" id="btn-lokasi" style="
    margin-top:12px;
    padding:11px 16px;
    width:100%;
    background:#17603b;
    color:white;
    border:none;
    border-radius:7px;
    cursor:pointer;
">
    📍 Gunakan Lokasi Saya Saat Ini
</button>

<p id="lokasi-info" style="
    font-size:13px;
    color:#666;
    margin-top:8px;
">
    Tekan tombol untuk mengambil lokasi perangkat Anda.
</p>


        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">
        <label for="desa_kelurahan">Desa/Kelurahan</label>
<input
    type="text"
    id="desa_kelurahan"
    name="desa_kelurahan"
    placeholder="Otomatis terdeteksi dari peta"
    readonly
>

<label for="kecamatan">Kecamatan</label>
<select
    id="kecamatan"
    name="kecamatan"
    required
    style="width:100%; padding:12px; margin-top:8px; border:1px solid #ddd; border-radius:7px; font-size:14px; font-family:Arial,sans-serif; background:white;"
>
    <option value="" disabled @selected(old('kecamatan') === null)>Pilih kecamatan</option>
            <option value="Ajibarang" @selected(old('kecamatan') === 'Ajibarang')>Ajibarang</option>
            <option value="Banyumas" @selected(old('kecamatan') === 'Banyumas')>Banyumas</option>
            <option value="Baturraden" @selected(old('kecamatan') === 'Baturraden')>Baturraden</option>
            <option value="Cilongok" @selected(old('kecamatan') === 'Cilongok')>Cilongok</option>
            <option value="Gumelar" @selected(old('kecamatan') === 'Gumelar')>Gumelar</option>
            <option value="Jatilawang" @selected(old('kecamatan') === 'Jatilawang')>Jatilawang</option>
            <option value="Kalibagor" @selected(old('kecamatan') === 'Kalibagor')>Kalibagor</option>
            <option value="Karanglewas" @selected(old('kecamatan') === 'Karanglewas')>Karanglewas</option>
            <option value="Kebasen" @selected(old('kecamatan') === 'Kebasen')>Kebasen</option>
            <option value="Kedungbanteng" @selected(old('kecamatan') === 'Kedungbanteng')>Kedungbanteng</option>
            <option value="Kembaran" @selected(old('kecamatan') === 'Kembaran')>Kembaran</option>
            <option value="Kemranjen" @selected(old('kecamatan') === 'Kemranjen')>Kemranjen</option>
            <option value="Lumbir" @selected(old('kecamatan') === 'Lumbir')>Lumbir</option>
            <option value="Patikraja" @selected(old('kecamatan') === 'Patikraja')>Patikraja</option>
            <option value="Pekuncen" @selected(old('kecamatan') === 'Pekuncen')>Pekuncen</option>
            <option value="Purwojati" @selected(old('kecamatan') === 'Purwojati')>Purwojati</option>
            <option value="Purwokerto Barat" @selected(old('kecamatan') === 'Purwokerto Barat')>Purwokerto Barat</option>
            <option value="Purwokerto Selatan" @selected(old('kecamatan') === 'Purwokerto Selatan')>Purwokerto Selatan</option>
            <option value="Purwokerto Timur" @selected(old('kecamatan') === 'Purwokerto Timur')>Purwokerto Timur</option>
            <option value="Purwokerto Utara" @selected(old('kecamatan') === 'Purwokerto Utara')>Purwokerto Utara</option>
            <option value="Rawalo" @selected(old('kecamatan') === 'Rawalo')>Rawalo</option>
            <option value="Sokaraja" @selected(old('kecamatan') === 'Sokaraja')>Sokaraja</option>
            <option value="Somagede" @selected(old('kecamatan') === 'Somagede')>Somagede</option>
            <option value="Sumbang" @selected(old('kecamatan') === 'Sumbang')>Sumbang</option>
            <option value="Sumpiuh" @selected(old('kecamatan') === 'Sumpiuh')>Sumpiuh</option>
            <option value="Tambak" @selected(old('kecamatan') === 'Tambak')>Tambak</option>
            <option value="Wangon" @selected(old('kecamatan') === 'Wangon')>Wangon</option>
</select>
<p style="font-size:12px; color:#777; margin-top:6px;">
    Pilih salah satu kecamatan di wilayah Kabupaten Banyumas.
</p>

        <div style="margin-top:10px; font-size:13px; color:#666;">
            Latitude: <span id="lat-text">Belum dipilih</span>
            <br>
            Longitude: <span id="lng-text">Belum dipilih</span>
        </div>


        <label for="waktu_kejadian">Waktu Kejadian</label>

        <input
            type="datetime-local"
            id="waktu_kejadian"
            name="waktu_kejadian"
            value="{{ old('waktu_kejadian') }}"
            required
        >

        <label for="deskripsi">Deskripsi Kejadian</label>

        <textarea
            id="deskripsi"
            name="deskripsi"
            placeholder="Jelaskan kondisi kebakaran..."
            required
        >{{ old('deskripsi') }}</textarea>

        <label for="foto">Foto Kejadian</label>

        <input
            type="file"
            id="foto"
            name="foto"
            accept=".jpg,.jpeg,.png"
        >

        <button type="submit">
            Kirim Laporan
        </button>

    </form>

    <div class="footer">
        SIGAP - Sistem Informasi Gerak Atasi Kebakaran
    </div>

</div>




<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const map = L.map('map').setView([-7.424, 109.231], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;

    // Mengambil data batas wilayah Banyumas
let geojsonWilayah = null;

fetch("{{ asset('geojson/banyumas.geojson') }}")
    .then(response => {
        if (!response.ok) {
            throw new Error('GeoJSON gagal dimuat');
        }
        return response.json();
    })
    .then(data => {
        geojsonWilayah = data;
        console.log('Data wilayah Banyumas berhasil dimuat');
    })
    .catch(error => {
        console.error(error);
        alert('Data batas wilayah Banyumas gagal dimuat.');
    });


// Mengecek apakah titik berada di dalam polygon
function titikDalamPolygon(point, ring) {
    const [x, y] = point;
    let inside = false;

    for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
        const xi = ring[i][0];
        const yi = ring[i][1];
        const xj = ring[j][0];
        const yj = ring[j][1];

        const intersect =
            ((yi > y) !== (yj > y)) &&
            (x < (xj - xi) * (y - yi) / (yj - yi) + xi);

        if (intersect) inside = !inside;
    }

    return inside;
}


// Memeriksa Polygon termasuk lubang di dalamnya
function cekPolygon(point, polygon) {
    if (!titikDalamPolygon(point, polygon[0])) {
        return false;
    }

    for (let i = 1; i < polygon.length; i++) {
        if (titikDalamPolygon(point, polygon[i])) {
            return false;
        }
    }

    return true;
}


// Mendeteksi desa dan kecamatan berdasarkan koordinat
function deteksiWilayah(lat, lng) {
    if (!geojsonWilayah) {
        return null;
    }

    const point = [lng, lat];

    for (const feature of geojsonWilayah.features) {
        const geometry = feature.geometry;
        let ditemukan = false;

        if (geometry.type === 'Polygon') {
            ditemukan = cekPolygon(point, geometry.coordinates);
        } else if (geometry.type === 'MultiPolygon') {
            ditemukan = geometry.coordinates.some(polygon =>
                cekPolygon(point, polygon)
            );
        }

        if (ditemukan) {
            return {
                desa: feature.properties.WADMKD,
                kecamatan: feature.properties.WADMKC
            };
        }
    }

    return null;
}

    


let requestAlamat = 0;

async function tampilkanLokasi(lat, lng) {

    const posisi = [lat, lng];

    // Buat atau pindahkan marker
    if (marker) {
        marker.setLatLng(posisi);
    } else {
        marker = L.marker(posisi, {
            draggable: true
        }).addTo(map);

        // Jika marker digeser manual
        marker.on('dragend', function(e) {
            const titik = e.target.getLatLng();

            tampilkanLokasi(
                titik.lat,
                titik.lng
            );
        });
    }

    // Tampilkan titik lokasi
    map.setView(posisi, 18);

    // Simpan koordinat ke input tersembunyi
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    // Deteksi desa dan kecamatan
const wilayah = deteksiWilayah(lat, lng);

if (wilayah) {
    document.getElementById('desa_kelurahan').value = wilayah.desa;
} else {
    document.getElementById('desa_kelurahan').value = '';
}

    document.getElementById('lat-text').textContent =
        lat.toFixed(7);

    document.getElementById('lng-text').textContent =
        lng.toFixed(7);

    const lokasiInfo = document.getElementById('lokasi-info');
    const inputLokasi = document.getElementById('lokasi');

    // Penanda agar hasil pencarian lama tidak menimpa hasil baru
    const requestSekarang = ++requestAlamat;

    lokasiInfo.textContent = 'Sedang mencari alamat lokasi...';

    try {

        const params = new URLSearchParams({
            format: 'jsonv2',
            lat: lat,
            lon: lng,
            zoom: 18,
            addressdetails: 1,
            'accept-language': 'id'
        });

        const response = await fetch(
            'https://nominatim.openstreetmap.org/reverse?' + params
        );

        if (!response.ok) {
            throw new Error('Gagal mengambil alamat');
        }

        const data = await response.json();

        // Abaikan hasil pencarian dari titik sebelumnya
        if (requestSekarang !== requestAlamat) {
            return;
        }

        const a = data.address || {};

        // Susun alamat berdasarkan data yang tersedia
        const alamat = [
            a.road,
            a.neighbourhood || a.suburb,
            a.village || a.quarter || a.hamlet,
            a.city_district || a.town || a.city,
            a.county,
            a.state
        ].filter((item, index, array) =>
            item && array.indexOf(item) === index
        );

        if (alamat.length > 0) {

            inputLokasi.value = alamat.join(', ');

            lokasiInfo.textContent =
                'Alamat berhasil ditemukan. Silakan periksa kembali.';

        } else if (data.display_name) {

            inputLokasi.value = data.display_name;

            lokasiInfo.textContent =
                'Alamat ditemukan, tetapi detail wilayah terbatas.';

        } else {

            lokasiInfo.textContent =
                'Alamat tidak ditemukan. Silakan isi secara manual.';
        }

    } catch (error) {

        if (requestSekarang !== requestAlamat) {
            return;
        }

        lokasiInfo.textContent =
            'Gagal mencari alamat. Silakan isi lokasi secara manual.';
    }
}



   
// Pilih titik lokasi langsung dari peta
map.on('click', function(e) {
    const lat = e.latlng.lat;
    const lng = e.latlng.lng;

    // Update marker, koordinat, dan alamat otomatis.
    // Kecamatan dipilih manual melalui dropdown.
    tampilkanLokasi(lat, lng);
});


    // Ambil lokasi GPS perangkat
    document.getElementById('btn-lokasi').addEventListener('click', function() {

        const info = document.getElementById('lokasi-info');

        if (!navigator.geolocation) {
            info.textContent = 'Browser tidak mendukung fitur lokasi.';
            return;
        }

        info.textContent = 'Sedang mengambil lokasi perangkat...';

        navigator.geolocation.getCurrentPosition(

            function(position) {

                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                tampilkanLokasi(lat, lng);

                info.textContent =
                    'Lokasi perangkat berhasil ditemukan. Akurasi sekitar ' +
                    Math.round(position.coords.accuracy) + ' meter.';
            },

            function(error) {

                if (error.code === 1) {
                    info.textContent =
                        'Izin lokasi ditolak. Silakan izinkan akses lokasi di browser.';
                } else if (error.code === 2) {
                    info.textContent =
                        'Lokasi perangkat tidak tersedia.';
                } else {
                    info.textContent =
                        'Waktu pengambilan lokasi habis. Silakan coba lagi.';
                }

            },

            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );

    });

});
</script>

</body>
</html>
