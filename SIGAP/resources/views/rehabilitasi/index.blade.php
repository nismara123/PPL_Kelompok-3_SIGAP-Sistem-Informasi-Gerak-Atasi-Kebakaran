@extends('layouts.app')

@section('title', 'Rehabilitasi Lahan - SIGAP')

@section('content')
<main class="p-4 sm:p-7 max-w-[1380px] w-full mx-auto space-y-6">

  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Rehabilitasi Lahan Pascakebakaran</h1>
      <p class="text-xs sm:text-sm text-slate-500 mt-1">Rencana, dokumentasi, dan progres pemulihan lahan terdampak karhutla.</p>
    </div>
    @if($bisaKelola)
      <a href="{{ route('rehabilitasi.create') }}"
         class="self-start sm:self-center inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#15803d] hover:bg-[#116a32] text-white text-xs font-bold transition">
        <i class="bi bi-plus-circle"></i> Catat Kegiatan
      </a>
    @endif
  </div>

  @if(session('success'))
    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800 flex items-center gap-2">
      <i class="bi bi-check-circle-fill text-emerald-600"></i><span>{{ session('success') }}</span>
    </div>
  @endif

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    @foreach([['Total kegiatan', $stat['total'], 'bi-clipboard2-data', 'bg-slate-100 text-slate-600'],
              ['Sedang berlangsung', $stat['berlangsung'], 'bi-arrow-repeat', 'bg-amber-50 text-amber-600'],
              ['Selesai', $stat['selesai'], 'bi-check2-circle', 'bg-emerald-50 text-emerald-600']] as [$label, $val, $icon, $cls])
      <div class="bg-white rounded-2xl border border-slate-200/80 p-5 flex items-center gap-4">
        <div class="w-11 h-11 rounded-xl {{ $cls }} flex items-center justify-center text-xl shrink-0"><i class="bi {{ $icon }}"></i></div>
        <div>
          <div class="text-2xl font-extrabold text-slate-900 tabular-nums leading-none">{{ $val }}</div>
          <div class="text-xs text-slate-500 mt-1.5">{{ $label }}</div>
        </div>
      </div>
    @endforeach
  </div>

  <form method="GET" class="flex flex-col sm:flex-row gap-2">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari lokasi atau jenis kegiatan…"
           class="flex-1 rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-xs">
    <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-xs">
      <option value="">Semua status</option>
      @foreach($statusList as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>@endforeach
    </select>
    <button class="px-5 py-2.5 rounded-xl bg-slate-800 text-white text-xs font-bold">Terapkan</button>
  </form>

  <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/70">
            <th class="py-3.5 px-5">NO</th>
            <th class="py-3.5 px-4">KEGIATAN</th>
            <th class="py-3.5 px-4">LOKASI</th>
            <th class="py-3.5 px-4">TANGGAL</th>
            <th class="py-3.5 px-4">PROGRES</th>
            <th class="py-3.5 px-4">STATUS</th>
            <th class="py-3.5 px-5 text-right">AKSI</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          @forelse($data as $item)
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-4 px-5 align-top text-slate-500 tabular-nums">{{ $data->firstItem() + $loop->index }}</td>
              <td class="py-4 px-4 align-top">
                <div class="font-bold text-slate-800">{{ $item->jenis_kegiatan }}</div>
                @if($item->laporan)<div class="text-slate-500 mt-0.5"><i class="bi bi-fire"></i> {{ $item->laporan->kode_laporan }}</div>@endif
              </td>
              <td class="py-4 px-4 align-top text-slate-700">{{ $item->lokasi }}</td>
              <td class="py-4 px-4 align-top text-slate-600 whitespace-nowrap tabular-nums">{{ $item->tanggal_pelaksanaan->format('d/m/Y') }}</td>
              <td class="py-4 px-4 align-top w-40">
                <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-[#15803d]" style="width: {{ $item->persentase_progres }}%"></div></div>
                <div class="text-[11px] text-slate-500 mt-1 tabular-nums">{{ $item->persentase_progres }}%</div>
              </td>
              <td class="py-4 px-4 align-top">
                <span class="px-2.5 py-1 rounded-full border text-[11px] font-bold {{ $item->badge_status }}">{{ $item->status }}</span>
              </td>
              <td class="py-4 px-5 align-top text-right">
                <a href="{{ route('rehabilitasi.show', $item) }}"
                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 font-semibold transition">
                  <i class="bi bi-eye"></i> Detail
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="py-14 px-5 text-center">
                <i class="bi bi-tree text-4xl text-slate-300 block mb-2"></i>
                <div class="text-sm font-semibold text-slate-600">Belum ada kegiatan rehabilitasi.</div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($data->hasPages())<div class="px-5 py-4 border-t border-slate-100">{{ $data->links() }}</div>@endif
  </div>
</main>
@endsection
