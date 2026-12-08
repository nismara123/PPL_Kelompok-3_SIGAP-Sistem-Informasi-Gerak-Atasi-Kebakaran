@extends('layouts.app')

@section('title', 'Update Status Penanganan — SIGAP')

@section('content')
@php
    $statCards = [
        ['label' => 'TOTAL LAPORAN', 'val' => $ringkasan['total'] ?? 0, 'bg' => 'bg-slate-100 text-slate-700', 'filter' => 'semua'],
        ['label' => 'MENUJU LOKASI', 'val' => $ringkasan['menuju_lokasi'] ?? 0, 'bg' => 'bg-amber-50 text-amber-600', 'filter' => 'Menuju Lokasi'],
        ['label' => 'PROSES PEMADAMAN', 'val' => $ringkasan['proses_pemadaman'] ?? 0, 'bg' => 'bg-rose-50 text-rose-600', 'filter' => 'Proses Pemadaman'],
        ['label' => 'PENDINGINAN', 'val' => $ringkasan['pendinginan'] ?? 0, 'bg' => 'bg-blue-50 text-blue-600', 'filter' => 'Pendinginan'],
        ['label' => 'SELESAI', 'val' => $ringkasan['selesai'] ?? 0, 'bg' => 'bg-emerald-50 text-emerald-600', 'filter' => 'Selesai'],
    ];

    $badgeStatus = static function (?string $status): string {
        return match ($status) {
            'Menuju Lokasi' => 'bg-amber-100 text-amber-800 border-amber-200',
            'Proses Pemadaman' => 'bg-rose-100 text-rose-700 border-rose-200',
            'Pendinginan' => 'bg-blue-100 text-blue-700 border-blue-200',
            'Selesai' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            default => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    };
@endphp

<main class="p-4 sm:p-7 max-w-[1200px] w-full mx-auto space-y-6">

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#7a1b10] flex items-center gap-2.5">
        <svg class="w-6 h-6 text-[#e03c22]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
        </svg>
        Update Status Penanganan
      </h1>
      <p class="text-sm text-slate-500 mt-1.5">
        Pantau perkembangan penanganan kejadian karhutla di lapangan dan perbarui status progres tim Damkar secara berkala.
      </p>
    </div>
  </div>

  {{-- Notifikasi --}}
  @if(session('success'))
    <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm space-y-1">
      @foreach($errors->all() as $error)
        <p class="m-0">{{ $error }}</p>
      @endforeach
    </div>
  @endif

  {{-- Kartu Ringkasan --}}
  <section class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-4">
    @foreach($statCards as $c)
      <a href="{{ route('status-penanganan.index', $c['filter'] === 'semua' ? [] : ['status_penanganan' => $c['filter']]) }}"
         class="bg-white rounded-2xl border border-slate-200/80 px-4 py-3.5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] hover:shadow-md transition flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl {{ $c['bg'] }} flex items-center justify-center shrink-0 font-extrabold text-sm tabular-nums">
          {{ number_format($c['val']) }}
        </div>
        <div class="min-w-0">
          <div class="text-[10px] font-bold tracking-wider text-slate-400 uppercase truncate">{{ $c['label'] }}</div>
          <div class="text-xs font-semibold text-slate-700 mt-0.5 truncate">{{ $c['val'] }} Laporan</div>
        </div>
      </a>
    @endforeach
  </section>

  {{-- Pencarian & Filter --}}
  <form method="GET" action="{{ route('status-penanganan.index') }}" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)] p-4 flex flex-col sm:flex-row gap-3">
    <div class="relative flex-1">
      <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" /></svg>
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode laporan atau lokasi kejadian..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-[#e03c22]">
    </div>
    <select name="status_penanganan" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-[#e03c22]">
      <option value="semua">-- Semua Status Penanganan --</option>
      <option value="Belum Ditangani" {{ request('status_penanganan') === 'Belum Ditangani' ? 'selected' : '' }}>Belum Ditangani</option>
      @foreach($daftarStatus as $opsiStatus)
        <option value="{{ $opsiStatus }}" {{ request('status_penanganan') === $opsiStatus ? 'selected' : '' }}>{{ $opsiStatus }}</option>
      @endforeach
    </select>
    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#5b1a10] hover:bg-[#46130b] text-white text-sm font-bold transition">Filter</button>
  </form>

  {{-- Tabel Daftar Laporan & Form Update Status --}}
  <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)] overflow-hidden">
    <div class="px-5 py-4 flex items-center justify-between gap-3 border-b border-slate-100">
      <h2 class="text-base font-bold text-slate-900">Daftar Status Penanganan Kejadian</h2>
      <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-medium">
        Menampilkan {{ $laporans->count() }} dari {{ $laporans->total() }} laporan
      </span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50/60 border-b border-slate-100 text-xs font-bold text-slate-800">
            <th class="py-3.5 px-4">Kode Laporan</th>
            <th class="py-3.5 px-4">Lokasi</th>
            <th class="py-3.5 px-4">Status Saat Ini</th>
            <th class="py-3.5 px-4">Form Ubah Status</th>
            <th class="py-3.5 px-4">Riwayat Perubahan Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm align-top">
          @forelse($laporans as $laporan)
            @php
              $riwayatStatus = $laporan->tindakLanjut;
              $statusTerbaru = $riwayatStatus->first();
              $statusSaatIni = $statusTerbaru?->status_penanganan;
            @endphp
            <tr class="hover:bg-slate-50/40">
              {{-- Kolom Kode Laporan --}}
              <td class="py-4 px-4 whitespace-nowrap">
                <a href="{{ route('laporan.show', $laporan->id) }}" class="font-mono text-xs font-bold text-blue-700 hover:underline">
                  {{ $laporan->kode_laporan }}
                </a>
                <div class="text-[11px] text-slate-400 mt-1">
                  {{ \Carbon\Carbon::parse($laporan->waktu_kejadian ?? $laporan->created_at)->format('d M Y, H:i') }} WIB
                </div>
              </td>

              {{-- Kolom Lokasi --}}
              <td class="py-4 px-4 min-w-[200px] max-w-[260px]">
                <div class="font-bold text-slate-900">{{ $laporan->lokasi }}</div>
                <div class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $laporan->deskripsi }}</div>
              </td>

              {{-- Kolom Status Saat Ini --}}
              <td class="py-4 px-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-xs font-semibold {{ $badgeStatus($statusSaatIni) }}">
                  {{ $statusSaatIni ?? 'Belum Ditangani' }}
                </span>
                @if($statusTerbaru)
                  <div class="text-[11px] text-slate-400 mt-1.5">
                    Diperbarui: {{ ($statusTerbaru->waktu_pembaruan ?? $statusTerbaru->created_at)?->format('d M Y, H:i') }} WIB
                  </div>
                @endif
              </td>

              {{-- Kolom Form Ubah Status --}}
              <td class="py-4 px-4 min-w-[240px]">
                <form action="{{ route('status-penanganan.perbarui', $laporan->id) }}" method="POST" class="space-y-2 m-0">
                  @csrf
                  <select name="status_penanganan" required
                          class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-[#e03c22]">
                    <option value="" disabled {{ $statusSaatIni ? '' : 'selected' }}>-- Pilih Status --</option>
                    @foreach($daftarStatus as $opsi)
                      <option value="{{ $opsi }}" {{ $statusSaatIni === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                    @endforeach
                  </select>
                  <input type="text" name="catatan" placeholder="Catatan lapangan (opsional)"
                         class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-[#e03c22]">
                  <button type="submit" class="w-full py-2 px-3 rounded-xl bg-[#e03c22] hover:bg-[#c8321b] text-white text-xs font-bold shadow-sm transition">
                    Simpan Status
                  </button>
                </form>
              </td>

              {{-- Kolom Riwayat Perubahan Status --}}
              <td class="py-4 px-4 min-w-[260px]">
                @if($riwayatStatus->isEmpty())
                  <span class="text-xs text-slate-400 italic">Belum ada riwayat perubahan status.</span>
                @else
                  <div class="space-y-2 max-h-44 overflow-y-auto pr-1">
                    @foreach($riwayatStatus as $riwayat)
                      <div class="p-2 rounded-lg bg-slate-50 border border-slate-100 text-xs">
                        <div class="flex items-center justify-between gap-2">
                          <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold {{ $badgeStatus($riwayat->status_penanganan) }}">
                            {{ $riwayat->status_penanganan }}
                          </span>
                          <span class="text-[10px] text-slate-400 tabular-nums whitespace-nowrap">
                            {{ ($riwayat->waktu_pembaruan ?? $riwayat->created_at)?->format('d M Y, H:i') }} WIB
                          </span>
                        </div>
                        <div class="text-[11px] text-slate-600 mt-1">
                          Oleh: <strong>{{ $riwayat->petugas->name ?? 'Petugas Damkar' }}</strong>
                        </div>
                        @if($riwayat->catatan)
                          <div class="text-[11px] text-slate-500 mt-0.5">{{ $riwayat->catatan }}</div>
                        @endif
                      </div>
                    @endforeach
                  </div>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-12 text-center text-slate-400 text-sm">Tidak ada laporan yang sesuai.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($laporans->hasPages())
      <div class="p-4 border-t border-slate-100">{{ $laporans->links() }}</div>
    @endif
  </section>
</main>
@endsection
