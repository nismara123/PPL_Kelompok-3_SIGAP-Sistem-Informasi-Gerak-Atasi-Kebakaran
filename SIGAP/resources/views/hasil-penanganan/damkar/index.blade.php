
@extends('layouts.app')

@section('title', 'Hasil Penanganan Damkar — SIGAP')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-red-800 to-red-600 p-7 sm:p-9 mb-7 shadow-lg">
        <div class="absolute -right-10 -top-16 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute right-32 -bottom-24 w-48 h-48 rounded-full bg-white/10"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="text-white">
                <div class="inline-flex items-center gap-2 bg-white/15 rounded-full px-3 py-1.5 text-xs font-semibold mb-4">
                    <span class="w-2 h-2 rounded-full bg-green-300"></span>
                    PETUGAS DAMKAR
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                    Hasil Penanganan Kebakaran
                </h1>

                <p class="text-sm text-red-100 mt-2 max-w-xl leading-relaxed">
                    Kelola tugas dan dokumentasikan hasil penanganan kebakaran yang telah Anda lakukan di lapangan.
                </p>
            </div>

            <button type="button"
                    onclick="bukaRiwayat()"
                    class="inline-flex items-center justify-center gap-2 bg-white text-red-700 hover:bg-red-50 font-bold text-sm px-5 py-3 rounded-xl shadow-md transition duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Lihat Riwayat
                <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">
                    {{ $hasilPenanganan->count() }}
                </span>
            </button>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-700">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M5 13l4 4L19 7"/>
            </svg>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-red-700">
            <p class="font-semibold text-sm mb-2">Terjadi kesalahan:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">

        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-red-50 text-red-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Tugas Penanganan</p>
                <p class="text-2xl font-bold text-gray-800">{{ $koordinasi->count() }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Tugas yang diterima</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-green-50 text-green-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Hasil Tercatat</p>
                <p class="text-2xl font-bold text-gray-800">{{ $hasilPenanganan->count() }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Penanganan terdokumentasi</p>
            </div>
        </div>

    </div>

    {{-- DAFTAR TUGAS --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    Daftar Tugas Penanganan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Koordinasi yang telah diterima dari BPBD Pusdalops.
                </p>
            </div>

            <span class="inline-flex items-center gap-2 text-xs font-semibold text-red-700 bg-red-50 px-3 py-2 rounded-full w-fit">
                <span class="w-2 h-2 rounded-full bg-red-600"></span>
                {{ $koordinasi->count() }} Tugas Aktif
            </span>
        </div>

        <div class="p-5 sm:p-6">

            @forelse($koordinasi as $item)
                <div class="group border border-gray-200 rounded-xl p-5 sm:p-6 mb-4 last:mb-0 hover:border-red-200 hover:shadow-md transition duration-200">

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-red-50 text-red-700 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                     stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 3c2.5 3.2 5 5.6 5 9.2a5 5 0 11-10 0c0-1.6.7-3.2 1.8-4.7.3 1.4 1.2 2.2 2.2 2.5-.4-2.3.1-4.8 1-7z"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-bold text-gray-800">
                                        {{ $item->laporan->kode_laporan ?? 'Laporan Kebakaran' }}
                                    </h3>

                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-green-50 text-green-700">
                                        Diterima
                                    </span>
                                </div>

                                <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-2">

                                    <p class="text-sm text-gray-500 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor"
                                             stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        {{ $item->laporan->lokasi ?? '-' }}
                                    </p>

                                    <p class="text-sm text-gray-500 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor"
                                             stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $item->laporan->waktu_kejadian
                                            ? \Carbon\Carbon::parse($item->laporan->waktu_kejadian)->format('d M Y, H:i')
                                            : '-' }}
                                    </p>

                                    <p class="text-sm text-gray-500 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor"
                                             stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 8c-2.21 0-4 1.12-4 2.5S9.79 13 12 13s4 1.12 4 2.5S14.21 18 12 18m0-10v10m0-14v2m0 14v2"/>
                                        </svg>
                                        Prioritas: {{ $item->prioritas ?? '-' }}
                                    </p>

                                </div>
                            </div>
                        </div>

                        <div class="lg:pl-4">
                            <a href="{{ route('hasil-penanganan.create', $item->id) }}"
                               class="w-full lg:w-auto inline-flex items-center justify-center gap-2 bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-5 py-3 rounded-xl shadow-sm hover:shadow-md transition duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                     stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 5v14m-7-7h14"/>
                                </svg>
                                Catat Hasil Penanganan
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="text-center py-14">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor"
                             stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-700">Belum Ada Tugas Penanganan</h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Tugas dari BPBD yang sudah Anda terima akan muncul di sini.
                    </p>
                </div>
            @endforelse

        </div>
    </div>
</div>


{{-- POP-UP RIWAYAT HASIL PENANGANAN --}}
<div id="modalRiwayat"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-950/60 backdrop-blur-sm p-4"
     onclick="tutupRiwayat(event)">

    <div class="bg-white w-full max-w-4xl max-h-[88vh] rounded-2xl shadow-2xl flex flex-col overflow-hidden"
         onclick="event.stopPropagation()">

        {{-- Header Modal --}}
        <div class="flex items-center justify-between p-5 sm:p-6 border-b border-gray-100 bg-gray-50">
            <div>
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-lg bg-red-100 text-red-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                             stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-800">
                        Riwayat Hasil Penanganan
                    </h2>
                </div>
                <p class="text-sm text-gray-500 mt-2">
                    Total {{ $hasilPenanganan->count() }} hasil penanganan telah dicatat.
                </p>
            </div>

            <button type="button"
                    onclick="tutupRiwayat()"
                    class="w-9 h-9 flex items-center justify-center rounded-xl text-gray-500 hover:bg-red-100 hover:text-red-700 transition"
                    aria-label="Tutup pop-up">
                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Isi Modal --}}
        <div class="p-5 sm:p-6 overflow-y-auto bg-gray-50/50">

            @forelse($hasilPenanganan as $hasil)
                <div class="bg-white border border-gray-200 rounded-xl p-5 mb-4 last:mb-0 shadow-sm">

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3">
                        <div>
                            <span class="text-xs font-semibold text-red-700 bg-red-50 px-2.5 py-1 rounded-full">
                                {{ $hasil->laporan->kode_laporan ?? 'Laporan Kebakaran' }}
                            </span>
                            <p class="text-sm text-gray-500 mt-3">
                                Lokasi: {{ $hasil->laporan->lokasi ?? '-' }}
                            </p>
                        </div>

                        <span class="text-xs text-gray-500 bg-gray-100 px-3 py-2 rounded-lg">
                            {{ \Carbon\Carbon::parse($hasil->tanggal_penanganan)->format('d M Y, H:i') }}
                        </span>
                    </div>

                    <div class="mt-4">
                        <p class="text-sm font-semibold text-gray-700 mb-1">
                            Hasil Penanganan
                        </p>
                        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">
                            {{ $hasil->hasil_penanganan }}
                        </p>
                    </div>

                    @if($hasil->catatan)
                        <div class="mt-4 p-3 rounded-lg bg-gray-50 border border-gray-100">
                            <p class="text-sm font-semibold text-gray-700 mb-1">
                                Catatan Tambahan
                            </p>
                            <p class="text-sm text-gray-600 whitespace-pre-line">
                                {{ $hasil->catatan }}
                            </p>
                        </div>
                    @endif

                    @if($hasil->foto)
                        <div class="mt-4">
                            <p class="text-sm font-semibold text-gray-700 mb-2">
                                Dokumentasi Foto
                            </p>
                            <img src="{{ asset('storage/' . $hasil->foto) }}"
                                 alt="Dokumentasi hasil penanganan"
                                 class="w-full max-w-sm rounded-xl border border-gray-200 shadow-sm">
                        </div>
                    @endif

                </div>
            @empty
                <div class="text-center py-14">
                    <div class="w-14 h-14 mx-auto rounded-full bg-gray-100 flex items-center justify-center text-gray-400 mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor"
                             stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 7h8m-8 4h8m-8 4h5m-9 5h14a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-700">
                        Belum Ada Riwayat
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Hasil penanganan yang sudah dicatat akan muncul di sini.
                    </p>
                </div>
            @endforelse

        </div>

        {{-- Footer Modal --}}
        <div class="p-4 sm:px-6 border-t border-gray-100 flex justify-end bg-white">
            <button type="button"
                    onclick="tutupRiwayat()"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                Tutup
            </button>
        </div>

    </div>
</div>

{{-- SCRIPT POP-UP --}}
<script>
    function bukaRiwayat() {
        const modal = document.getElementById('modalRiwayat');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function tutupRiwayat(event) {
        if (event && event.target !== event.currentTarget) {
            return;
        }

        const modal = document.getElementById('modalRiwayat');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupRiwayat();
        }
    });
</script>
@endsection
