
@extends('layouts.app')

@section('content')
@php
    $laporan = $koordinasi->laporan;

    // Mengolah riwayat status agar tidak ditampilkan sebagai JSON mentah.
    $riwayatStatus = [];

    if ($laporan && $laporan->riwayat_status) {
        $riwayatStatus = is_array($laporan->riwayat_status)
            ? $laporan->riwayat_status
            : json_decode($laporan->riwayat_status, true);

        if (!is_array($riwayatStatus)) {
            $riwayatStatus = [];
        }
    }

    // Menentukan warna berdasarkan status permintaan.
    $statusWarna = match ($koordinasi->status) {
        'Diterima' => 'bg-green-100 text-green-700',
        'Ditolak' => 'bg-red-100 text-red-700',
        default => 'bg-amber-100 text-amber-700',
    };

    $statusIcon = match ($koordinasi->status) {
        'Diterima' => '✓',
        'Ditolak' => '✕',
        default => '◷',
    };
@endphp

<div class="min-h-screen bg-slate-50 p-6">
    <div class="max-w-5xl mx-auto">

        {{-- Header --}}
        <div class="mb-6">
            <a href="{{ route('koordinasi-damkar.index') }}"
               class="text-sm text-blue-600 hover:underline">
                &larr; Kembali ke Koordinasi Damkar
            </a>

            <h1 class="text-2xl font-bold text-slate-800 mt-3">
                Detail Permintaan Penanganan
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Informasi kejadian dan konfirmasi penanganan Damkar.
            </p>
        </div>

        {{-- Pesan validasi --}}
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        {{-- Informasi Permintaan BPBD --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
            <div class="flex flex-wrap justify-between items-start gap-3 mb-5">
                <div>
                    <h2 class="font-bold text-lg text-slate-800">
                        Informasi Permintaan BPBD
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Rincian permintaan penanganan yang dikirim oleh Pusdalops.
                    </p>
                </div>

                <span class="px-3 py-1.5 rounded-full text-sm font-semibold {{ $statusWarna }}">
                    {{ $statusIcon }} {{ $koordinasi->status }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-xs text-slate-500 mb-1">Kode Laporan</p>
                    <p class="font-semibold text-slate-800">
                        {{ $laporan->kode_laporan ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Petugas BPBD</p>
                    <p class="font-semibold text-slate-800">
                        {{ $koordinasi->petugasBpbd->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Penerima Koordinasi</p>
                    <p class="font-semibold text-slate-800">
                        {{ $koordinasi->petugasDamkar->name ?? 'Seluruh Petugas Damkar' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Waktu Koordinasi</p>
                    <p class="font-semibold text-slate-800">
                        {{ $koordinasi->waktu_koordinasi
                            ? $koordinasi->waktu_koordinasi->format('d/m/Y H:i')
                            : '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Tingkat Risiko / Prioritas</p>
                    <p class="font-semibold text-slate-800">
                        {{ $koordinasi->prioritas ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-1">Status Permintaan</p>
                    <p class="font-semibold text-slate-800">
                        {{ $koordinasi->status }}
                    </p>
                </div>
            </div>

            {{-- Informasi Kejadian --}}
            <div class="border-t border-slate-100 mt-6 pt-5">
                <h3 class="font-semibold text-slate-800 mb-4">
                    Informasi Kejadian
                </h3>

                @if($laporan)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        @php
                            $fieldLabels = [
                                'kode_laporan' => 'Kode Laporan',
                                'lokasi' => 'Lokasi Kejadian',
                                'waktu_kejadian' => 'Waktu Kejadian',
                                'deskripsi' => 'Deskripsi Kejadian',
                                'status' => 'Status Laporan',
                                'alasan_penolakan' => 'Alasan Penolakan Laporan',
                                'tingkat_risiko' => 'Tingkat Risiko',
                                'prioritas_penanganan' => 'Prioritas Penanganan',
                                'estimasi_luas_terdampak' => 'Estimasi Luas Terdampak',
                                'potensi_bahaya' => 'Potensi Bahaya',
                                'diubah_oleh' => 'Terakhir Diubah Oleh',
                                'updated_at' => 'Terakhir Diperbarui',
                            ];

                            $hiddenFields = [
                                'id',
                                'created_at',
                                'deleted_at',
                                'remember_token',
                                'riwayat_status',
                                'updated_at',
                                'diubah_oleh',
                            ];
                        @endphp

                        @foreach($laporan->getAttributes() as $field => $value)
                            @if(!in_array($field, $hiddenFields) && !is_null($value) && $value !== '')
                                <div class="{{ in_array($field, ['deskripsi', 'alasan_penolakan', 'potensi_bahaya']) ? 'md:col-span-2' : '' }}">
                                    <p class="text-xs text-slate-500 mb-1">
                                        {{ $fieldLabels[$field] ?? ucfirst(str_replace('_', ' ', $field)) }}
                                    </p>

                                    <p class="text-sm text-slate-800 leading-relaxed">
                                        @if(is_scalar($value))
                                            {{ $value }}
                                        @elseif(is_array($value))
                                            {{ implode(', ', $value) }}
                                        @else
                                            -
                                        @endif
                                    </p>
                                </div>
                            @endif
                        @endforeach

                        @if(isset($laporan->diubah_oleh))
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Diubah Oleh</p>
                                <p class="text-sm text-slate-800">
                                    {{ $laporan->diubah_oleh }}
                                </p>
                            </div>
                        @endif

                        @if($laporan->updated_at)
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Terakhir Diperbarui</p>
                                <p class="text-sm text-slate-800">
                                    {{ $laporan->updated_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        @endif

                    </div>

                    {{-- Riwayat Status dalam bentuk timeline --}}
                    @if(count($riwayatStatus) > 0)
                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <h3 class="font-semibold text-slate-800 mb-4">
                                Riwayat Status Laporan
                            </h3>

                            <div class="space-y-4">
                                @foreach($riwayatStatus as $riwayat)
                                    @if(is_array($riwayat))
                                        <div class="flex gap-3">
                                            <div class="flex flex-col items-center">
                                                <div class="w-3 h-3 rounded-full bg-blue-500 mt-1"></div>
                                                @if(!$loop->last)
                                                    <div class="w-px flex-1 bg-slate-200 mt-1"></div>
                                                @endif
                                            </div>

                                            <div class="pb-3 flex-1">
                                                <p class="text-sm font-semibold text-slate-800">
                                                    {{ $riwayat['status_baru'] ?? $riwayat['status'] ?? 'Pembaruan Status' }}
                                                </p>

                                                @if(isset($riwayat['status_sebelumnya']))
                                                    <p class="text-xs text-slate-500 mt-1">
                                                        Status sebelumnya:
                                                        {{ $riwayat['status_sebelumnya'] }}
                                                    </p>
                                                @endif

                                                @if(isset($riwayat['diubah_oleh']))
                                                    <p class="text-xs text-slate-500 mt-1">
                                                        Diubah oleh: {{ $riwayat['diubah_oleh'] }}
                                                    </p>
                                                @endif

                                                @if(isset($riwayat['alasan_penolakan']) && $riwayat['alasan_penolakan'])
                                                    <p class="text-sm text-slate-600 mt-2">
                                                        Keterangan: {{ $riwayat['alasan_penolakan'] }}
                                                    </p>
                                                @endif

                                                @if(isset($riwayat['waktu']))
                                                    <p class="text-xs text-slate-400 mt-1">
                                                        {{ $riwayat['waktu'] }}
                                                    </p>
                                                @elseif(isset($riwayat['timestamp']))
                                                    <p class="text-xs text-slate-400 mt-1">
                                                        {{ \Carbon\Carbon::parse($riwayat['timestamp'])->format('d/m/Y H:i') }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                @else
                    <p class="text-sm text-slate-500">
                        Data laporan tidak ditemukan.
                    </p>
                @endif

                {{-- Catatan dari Pusdalops --}}
                <div class="mt-6 p-4 bg-blue-50 border border-blue-100 rounded-lg">
                    <p class="text-xs font-semibold text-blue-700 mb-2">
                        Catatan Permintaan dari Pusdalops
                    </p>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        {{ $koordinasi->catatan ?: 'Tidak ada catatan tambahan dari Pusdalops.' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Konfirmasi Penanganan --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-bold text-lg text-slate-800 mb-2">
                Konfirmasi Penanganan
            </h2>

            @if(in_array($koordinasi->status, ['Menunggu Konfirmasi', 'Terkirim']))

                <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg mb-5">
                    <p class="font-semibold text-amber-800">
                        Permintaan Menunggu Konfirmasi
                    </p>
                    <p class="text-sm text-amber-700 mt-1">
                        Permintaan ini belum mendapatkan keputusan dari petugas Damkar.
                        Silakan berikan konfirmasi penanganan.
                    </p>
                </div>

                <form action="{{ route('koordinasi-damkar.confirm', $koordinasi->id) }}" method="POST">
                    @csrf

                    <div class="mb-5">
                        <label class="block text-sm font-semibold mb-2">
                            Keputusan Penanganan
                        </label>

                        <select name="status" id="status" required
                            class="w-full border border-slate-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih keputusan</option>
                            <option value="Diterima" {{ old('status') === 'Diterima' ? 'selected' : '' }}>
                                Terima Permintaan
                            </option>
                            <option value="Ditolak" {{ old('status') === 'Ditolak' ? 'selected' : '' }}>
                                Tolak Permintaan
                            </option>
                        </select>
                    </div>

                    <div id="tim-section" class="mb-5 hidden">
                        <label class="block text-sm font-semibold mb-2">
                            Tim yang Ditugaskan
                        </label>

                        <input type="text" name="tim_ditugaskan"
                            value="{{ old('tim_ditugaskan') }}"
                            placeholder="Masukkan nama atau identitas tim Damkar"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2.5">
                    </div>

                    <div id="catatan-section" class="mb-5 hidden">
                        <label class="block text-sm font-semibold mb-2">
                            Alasan Penolakan
                        </label>

                        <textarea name="catatan_konfirmasi" rows="3"
                            placeholder="Tuliskan alasan penolakan..."
                            class="w-full border border-slate-300 rounded-lg px-3 py-2.5">{{ old('catatan_konfirmasi') }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold">
                            Simpan Konfirmasi
                        </button>
                    </div>
                </form>

            @else

                {{-- Tampilan jika permintaan sudah diterima atau ditolak --}}
                <div class="p-5 rounded-lg border
                    {{ $koordinasi->status === 'Diterima'
                        ? 'bg-green-50 border-green-200'
                        : 'bg-red-50 border-red-200' }}">

                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-lg font-bold
                            {{ $koordinasi->status === 'Diterima'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-red-100 text-red-700' }}">
                            {{ $koordinasi->status === 'Diterima' ? '✓' : '✕' }}
                        </div>

                        <div>
                            <p class="font-bold
                                {{ $koordinasi->status === 'Diterima'
                                    ? 'text-green-800'
                                    : 'text-red-800' }}">
                                Permintaan {{ $koordinasi->status }}
                            </p>

                            <p class="text-sm text-slate-600 mt-1">
                                Keputusan penanganan telah diberikan oleh petugas Damkar.
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-4 space-y-3">

                        <div>
                            <p class="text-xs text-slate-500">Petugas Damkar yang Mengonfirmasi</p>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $koordinasi->petugasDamkar->name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">Waktu Konfirmasi</p>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $koordinasi->waktu_konfirmasi
                                    ? $koordinasi->waktu_konfirmasi->format('d/m/Y H:i')
                                    : '-' }}
                            </p>
                        </div>

                        @if($koordinasi->status === 'Diterima')
                            <div>
                                <p class="text-xs text-slate-500">Tim yang Ditugaskan</p>
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ $koordinasi->tim_ditugaskan ?: '-' }}
                                </p>
                            </div>

                            <div class="p-3 bg-green-100 rounded-lg">
                                <p class="text-sm text-green-800">
                                    Permintaan penanganan telah diterima oleh petugas Damkar
                                    dan siap ditindaklanjuti sesuai tim yang ditugaskan.
                                </p>
                            </div>
                        @else
                            <div>
                                <p class="text-xs text-slate-500">Alasan Penolakan</p>
                                <p class="text-sm text-slate-800 leading-relaxed">
                                    {{ $koordinasi->catatan_konfirmasi ?: 'Tidak ada keterangan.' }}
                                </p>
                            </div>

                            <div class="p-3 bg-red-100 rounded-lg">
                                <p class="text-sm text-red-800">
                                    Permintaan penanganan telah ditolak oleh petugas Damkar
                                    berdasarkan alasan yang tercantum di atas.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

            @endif
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const status = document.getElementById('status');

    if (!status) return;

    const timSection = document.getElementById('tim-section');
    const catatanSection = document.getElementById('catatan-section');
    const timInput = document.querySelector('[name="tim_ditugaskan"]');
    const catatanInput = document.querySelector('[name="catatan_konfirmasi"]');

    function updateForm() {
        timSection.classList.add('hidden');
        catatanSection.classList.add('hidden');

        timInput.required = false;
        catatanInput.required = false;

        if (status.value === 'Diterima') {
            timSection.classList.remove('hidden');
            timInput.required = true;
        }

        if (status.value === 'Ditolak') {
            catatanSection.classList.remove('hidden');
            catatanInput.required = true;
        }
    }

    status.addEventListener('change', updateForm);
    updateForm();
});
</script>
@endsection
