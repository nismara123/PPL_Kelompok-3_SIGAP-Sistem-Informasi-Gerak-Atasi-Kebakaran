
@extends('layouts.app')

@section('title', 'Hasil Penanganan Kebakaran — BPBD SIGAP')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

    {{-- HEADER --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#781B12] flex items-center gap-2">
            <svg class="w-6 h-6 text-[#C91F24]" fill="none"
                 stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Hasil Penanganan Kebakaran
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Pantau hasil penanganan kebakaran yang telah dicatat oleh petugas Damkar.
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase">Total Hasil</p>
                <p class="text-xl font-bold text-gray-900">{{ $hasilPenanganan->count() }}</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M21 15l-5-5L5 21"/>
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase">Ada Dokumentasi</p>
                <p class="text-xl font-bold text-gray-900">{{ $hasilPenanganan->whereNotNull('foto')->count() }}</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase">Tanpa Foto</p>
                <p class="text-xl font-bold text-gray-900">{{ $hasilPenanganan->whereNull('foto')->count() }}</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-red-50 text-[#C91F24] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase">Sudah Dicatat</p>
                <p class="text-xl font-bold text-gray-900">{{ $hasilPenanganan->count() }}</p>
            </div>
        </div>

    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4 mb-5 shadow-sm">

        <div class="flex flex-col lg:flex-row gap-3">

            <div class="relative flex-1">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                     fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/>
                    <path stroke-linecap="round" d="M20 20l-4-4"/>
                </svg>

                <input type="text"
                       id="searchHasil"
                       placeholder="Cari kode laporan, lokasi, atau nama petugas..."
                       class="w-full border border-gray-200 rounded-lg pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-[#C91F24]">
            </div>

            <select id="filterFoto"
                    class="w-full lg:w-52 border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-200">
                <option value="semua">Semua Dokumentasi</option>
                <option value="ada">Ada Foto</option>
                <option value="tidak">Tanpa Foto</option>
            </select>

            <button type="button"
                    onclick="filterHasil()"
                    class="bg-[#781B12] hover:bg-[#5D120D] text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition">
                Filter
            </button>

            <button type="button"
                    onclick="resetFilter()"
                    class="border border-gray-200 hover:bg-gray-50 text-gray-600 text-sm font-semibold px-5 py-2.5 rounded-lg transition">
                Reset
            </button>

        </div>

        <p class="text-xs text-gray-400 mt-3">
            Cari berdasarkan kode laporan, lokasi, nama petugas, atau jenis dokumentasi.
        </p>
    </div>

    {{-- TABEL DATA --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

        <div class="px-5 sm:px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-gray-800">Data Hasil Penanganan</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Daftar hasil penanganan dari seluruh petugas Damkar.
                </p>
            </div>

            <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1.5 rounded-full w-fit">
                Menampilkan <span id="jumlahHasil">{{ $hasilPenanganan->count() }}</span>
                dari {{ $hasilPenanganan->count() }} data
            </span>
        </div>

        <div class="p-3 sm:p-5">

            <div class="overflow-hidden rounded-lg border border-gray-100">
                <table class="w-full table-fixed text-left text-sm">

                    <colgroup>
                        <col style="width: 7%">
                        <col style="width: 25%">
                        <col style="width: 18%">
                        <col style="width: 18%">
                        <col style="width: 14%">
                        <col style="width: 18%">
                    </colgroup>

                    <thead class="bg-gray-50 text-gray-600 text-xs">
                        <tr>
                            <th class="px-2 sm:px-4 py-4 font-bold">No</th>
                            <th class="px-2 sm:px-4 py-4 font-bold">Kode / Lokasi</th>
                            <th class="px-2 sm:px-4 py-4 font-bold">Tanggal</th>
                            <th class="px-2 sm:px-4 py-4 font-bold">Petugas</th>
                            <th class="px-2 sm:px-4 py-4 font-bold">Dokumentasi</th>
                            <th class="px-2 sm:px-4 py-4 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tabelHasil" class="divide-y divide-gray-100">

                        @forelse($hasilPenanganan as $hasil)

                            <tr class="hasil-row hover:bg-gray-50 transition"
                                data-search="{{ strtolower(($hasil->laporan->kode_laporan ?? '') . ' ' . ($hasil->laporan->lokasi ?? '') . ' ' . ($hasil->petugasDamkar->name ?? '')) }}"
                                data-foto="{{ $hasil->foto ? 'ada' : 'tidak' }}">

                                <td class="px-2 sm:px-4 py-4 text-gray-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-2 sm:px-4 py-4">
                                    <p class="font-semibold text-blue-700 break-words">
                                        {{ $hasil->laporan->kode_laporan ?? 'Laporan Kebakaran' }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1 break-words">
                                        {{ $hasil->laporan->lokasi ?? '-' }}
                                    </p>
                                    <span class="inline-block mt-2 text-[10px] font-semibold text-green-700 bg-green-50 px-2 py-1 rounded-full">
                                        Sudah Dicatat
                                    </span>
                                </td>

                                <td class="px-2 sm:px-4 py-4 text-gray-600">
                                    <p class="text-xs sm:text-sm">
                                        {{ $hasil->tanggal_penanganan
                                            ? $hasil->tanggal_penanganan->format('d M Y')
                                            : '-' }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ $hasil->tanggal_penanganan
                                            ? $hasil->tanggal_penanganan->format('H:i') . ' WIB'
                                            : '' }}
                                    </p>
                                </td>

                                <td class="px-2 sm:px-4 py-4 text-gray-700">
                                    <div class="flex items-start gap-2">
                                        <div class="w-7 h-7 rounded-full bg-red-50 text-[#C91F24] flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none"
                                                 stroke="currentColor" stroke-width="1.8"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </div>
                                        <span class="text-xs sm:text-sm break-words">
                                            {{ $hasil->petugasDamkar->name ?? '-' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-2 sm:px-4 py-4">
                                    @if($hasil->foto)
                                        <span class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1.5 rounded-full">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none"
                                                 stroke="currentColor" stroke-width="2"
                                                 viewBox="0 0 24 24">
                                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M21 15l-5-5L5 21"/>
                                            </svg>
                                            Ada Foto
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak Ada</span>
                                    @endif
                                </td>

                                <td class="px-2 sm:px-4 py-4 text-center">
                                    <button type="button"
                                            onclick="bukaDetail('detail-{{ $hasil->id }}')"
                                            class="inline-flex items-center justify-center gap-1 bg-[#C91F24] hover:bg-[#A9151A] text-white text-xs font-semibold px-2 sm:px-3 py-2 rounded-lg transition">
                                        <svg class="w-3.5 h-3.5" fill="none"
                                             stroke="currentColor" stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Detail
                                    </button>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-4 py-14 text-center">
                                    <div class="text-gray-400">
                                        <svg class="w-10 h-10 mx-auto mb-3"
                                             fill="none" stroke="currentColor"
                                             stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p class="font-semibold text-gray-600">
                                            Belum Ada Hasil Penanganan
                                        </p>
                                        <p class="text-xs mt-1">
                                            Data hasil penanganan dari Damkar akan muncul di sini.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                        <tr id="tidakDitemukan" class="hidden">
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-gray-500">
                                Data hasil penanganan tidak ditemukan.
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- POP-UP DETAIL --}}
    @foreach($hasilPenanganan as $hasil)
        <div id="detail-{{ $hasil->id }}"
             class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-950/60 backdrop-blur-sm p-4"
             onclick="tutupDetail(event, 'detail-{{ $hasil->id }}')">

            <div class="bg-white w-full max-w-3xl max-h-[88vh] rounded-2xl shadow-2xl flex flex-col overflow-hidden"
                 onclick="event.stopPropagation()">

                {{-- HEADER POP-UP --}}
                <div class="px-6 py-5 bg-gradient-to-r from-[#650D10] to-[#CF1E22] flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-red-100 mb-1">DETAIL HASIL PENANGANAN</p>
                        <h2 class="text-lg font-bold text-white">
                            {{ $hasil->laporan->kode_laporan ?? 'Laporan Kebakaran' }}
                        </h2>
                    </div>

                    <button type="button"
                            onclick="tutupDetail(null, 'detail-{{ $hasil->id }}')"
                            class="text-white hover:bg-white/20 rounded-lg p-2"
                            aria-label="Tutup">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor"
                             stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- ISI POP-UP --}}
                <div class="p-6 overflow-y-auto">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500 mb-1">Kode Laporan</p>
                            <p class="text-sm font-semibold text-gray-800 break-words">
                                {{ $hasil->laporan->kode_laporan ?? '-' }}
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500 mb-1">Lokasi Kejadian</p>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $hasil->laporan->lokasi ?? '-' }}
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500 mb-1">Tanggal Penanganan</p>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $hasil->tanggal_penanganan
                                    ? $hasil->tanggal_penanganan->format('d M Y H:i')
                                    : '-' }}
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500 mb-1">Petugas Damkar</p>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $hasil->petugasDamkar->name ?? '-' }}
                            </p>
                        </div>

                    </div>

                    <div class="mb-5">
                        <h3 class="font-bold text-gray-800 text-sm mb-2">
                            Hasil Penanganan
                        </h3>
                        <div class="border border-gray-200 rounded-xl p-4">
                            <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $hasil->hasil_penanganan }}</p>
                        </div>
                    </div>

                    <div class="mb-5">
                        <h3 class="font-bold text-gray-800 text-sm mb-2">
                            Catatan Tambahan
                        </h3>
                        <div class="border border-gray-200 rounded-xl p-4">
                            @if($hasil->catatan)
                                <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $hasil->catatan }}</p>
                            @else
                                <p class="text-sm text-gray-400 italic">
                                    Tidak ada catatan tambahan.
                                </p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <h3 class="font-bold text-gray-800 text-sm mb-3">
                            Dokumentasi Foto Penanganan
                        </h3>

                        @if($hasil->foto)
                            <a href="{{ asset('storage/' . $hasil->foto) }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <img src="{{ asset('storage/' . $hasil->foto) }}"
                                     alt="Dokumentasi hasil penanganan"
                                     class="w-full max-h-96 object-contain bg-gray-50 rounded-xl border border-gray-200">
                            </a>
                            <p class="text-xs text-gray-400 mt-2">
                                Klik foto untuk melihat ukuran penuh.
                            </p>
                        @else
                            <div class="border border-dashed border-gray-300 rounded-xl p-8 text-center">
                                <p class="text-sm text-gray-400 italic">
                                    Belum ada dokumentasi foto.
                                </p>
                            </div>
                        @endif
                    </div>

                </div>

                {{-- FOOTER POP-UP --}}
                <div class="px-6 py-4 border-t border-gray-100 flex justify-end">
                    <button type="button"
                            onclick="tutupDetail(null, 'detail-{{ $hasil->id }}')"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-lg transition">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    @endforeach

</div>

{{-- SCRIPT FILTER DAN POP-UP --}}
<script>
    function filterHasil() {
        const keyword = document.getElementById('searchHasil').value.toLowerCase().trim();
        const filterFoto = document.getElementById('filterFoto').value;
        const rows = document.querySelectorAll('.hasil-row');

        let jumlah = 0;

        rows.forEach(function(row) {
            const search = row.dataset.search || '';
            const foto = row.dataset.foto;

            const cocokKeyword = search.includes(keyword);
            const cocokFoto = filterFoto === 'semua' || foto === filterFoto;

            const tampil = cocokKeyword && cocokFoto;

            row.style.display = tampil ? '' : 'none';

            if (tampil) {
                jumlah++;
            }
        });

        document.getElementById('jumlahHasil').textContent = jumlah;

        document.getElementById('tidakDitemukan')
            .classList.toggle('hidden', jumlah !== 0);
    }

    function resetFilter() {
        document.getElementById('searchHasil').value = '';
        document.getElementById('filterFoto').value = 'semua';
        filterHasil();
    }

    document.getElementById('searchHasil').addEventListener('input', filterHasil);
    document.getElementById('filterFoto').addEventListener('change', filterHasil);

    function bukaDetail(id) {
        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function tutupDetail(event, id) {
        if (event && event.target !== event.currentTarget) {
            return;
        }

        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('[id^="detail-"]').forEach(function(modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            });

            document.body.style.overflow = '';
        }
    });
</script>
@endsection
