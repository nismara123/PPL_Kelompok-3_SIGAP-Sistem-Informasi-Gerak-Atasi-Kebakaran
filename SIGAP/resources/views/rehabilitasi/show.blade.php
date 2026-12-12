@extends('layouts.app')

@section('title', 'Detail Rehabilitasi Lahan - SIGAP')

@section('content')
<main class="p-4 sm:p-7 max-w-[1280px] w-full mx-auto space-y-6">

  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
        <a href="{{ route('rehabilitasi.index') }}" class="hover:text-slate-900 font-medium">Rehabilitasi Lahan</a>
        <span>/</span><span class="text-slate-800 font-semibold">Detail</span>
      </div>
      <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $item->jenis_kegiatan }}</h1>
      <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ $item->lokasi }} · {{ $item->tanggal_pelaksanaan->format('d/m/Y') }}</p>
    </div>
    <a href="{{ route('rehabilitasi.index') }}"
       class="self-start sm:self-center inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>

  @if(session('success'))
    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800 flex items-center gap-2">
      <i class="bi bi-check-circle-fill text-emerald-600"></i><span>{{ session('success') }}</span>
    </div>
  @endif
  @if($errors->any())
    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800">
      <ul class="list-disc pl-5 space-y-0.5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

    <div class="lg:col-span-2 space-y-6">

      {{-- Info kegiatan (PBI-028) --}}
      <section class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/70 text-sm font-bold text-slate-800 flex items-center gap-2">
          <i class="bi bi-info-circle text-[#15803d]"></i> Informasi Kegiatan
        </div>
        <dl class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
          <div><dt class="text-slate-400 font-bold uppercase text-[10px]">Lahan terdampak</dt>
            <dd class="mt-1 text-slate-800 font-semibold">
              @if($item->kerusakanLahan)
                <a class="hover:underline" href="{{ route('kerusakan-lahan.show', $item->kerusakanLahan) }}">{{ $item->kerusakanLahan->lokasi }}</a>
                <span class="text-slate-500 font-normal">· {{ $item->kerusakanLahan->jenis_kerusakan }}</span>
              @else — @endif
            </dd></div>
          <div><dt class="text-slate-400 font-bold uppercase text-[10px]">Kejadian karhutla terkait</dt>
            <dd class="mt-1 text-slate-800 font-semibold">
              @if($item->laporan)
                <a class="hover:underline" href="{{ route('laporan.show', $item->laporan->id) }}">{{ $item->laporan->kode_laporan }}</a>
                <span class="text-slate-500 font-normal">· {{ $item->laporan->lokasi }}</span>
              @else — @endif
            </dd></div>
          <div><dt class="text-slate-400 font-bold uppercase text-[10px]">Dicatat oleh</dt>
            <dd class="mt-1 text-slate-800 font-semibold">{{ $item->user->name ?? '-' }}</dd></div>
          <div><dt class="text-slate-400 font-bold uppercase text-[10px]">Dibuat</dt>
            <dd class="mt-1 text-slate-800 font-semibold">{{ $item->created_at->format('d/m/Y H:i') }}</dd></div>
          <div class="sm:col-span-2"><dt class="text-slate-400 font-bold uppercase text-[10px]">Deskripsi</dt>
            <dd class="mt-1 text-slate-700 leading-relaxed">{{ $item->deskripsi ?: '-' }}</dd></div>
        </dl>
      </section>

      {{-- Foto dokumentasi (PBI-029) --}}
      <section class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/70 text-sm font-bold text-slate-800 flex items-center gap-2">
          <i class="bi bi-images text-[#15803d]"></i> Dokumentasi Lapangan
          <span class="ml-auto text-[11px] font-semibold text-slate-500">{{ $item->foto->count() }} foto</span>
        </div>

        <div class="p-5 space-y-5">
          @if($bisaKelola)
            <form action="{{ route('rehabilitasi.foto.store', $item) }}" method="POST" enctype="multipart/form-data"
                  class="rounded-xl border border-dashed border-slate-300 p-4 space-y-3">
              @csrf
              <input type="file" name="foto[]" multiple required accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="block w-full text-xs">
              <input type="text" name="keterangan" maxlength="255" placeholder="Keterangan foto (opsional)"
                     class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
              <p class="text-[11px] text-slate-500">Format JPG/JPEG/PNG, maksimal 2 MB per foto, maksimal 10 foto per unggahan.</p>
              <button class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#15803d] hover:bg-[#116a32] text-white text-xs font-bold transition">
                <i class="bi bi-upload"></i> Unggah Foto
              </button>
            </form>
          @endif

          @if($item->foto->isEmpty())
            <p class="text-xs text-slate-500 text-center py-6">Belum ada foto dokumentasi.</p>
          @else
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
              @foreach($item->foto as $f)
                <figure class="rounded-xl border border-slate-200 overflow-hidden bg-slate-50">
                  <a href="{{ $f->url }}" target="_blank" rel="noopener">
                    <img src="{{ $f->url }}" alt="{{ $f->nama_asli }}" class="w-full h-36 object-cover">
                  </a>
                  <figcaption class="p-2 text-[11px] text-slate-600">
                    <div class="truncate font-semibold">{{ $f->keterangan ?: $f->nama_asli }}</div>
                    <div class="flex items-center justify-between mt-1 text-slate-400">
                      <span>{{ $f->created_at->format('d/m/Y') }}</span>
                      @if($bisaKelola)
                        <form action="{{ route('rehabilitasi.foto.destroy', [$item, $f]) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                          @csrf @method('DELETE')
                          <button class="text-red-600 hover:underline font-semibold">Hapus</button>
                        </form>
                      @endif
                    </div>
                  </figcaption>
                </figure>
              @endforeach
            </div>
          @endif
        </div>
      </section>
    </div>

    {{-- Progres & evaluasi (PBI-030) --}}
    <div class="space-y-6">
      <section class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/70 text-sm font-bold text-slate-800 flex items-center gap-2">
          <i class="bi bi-graph-up-arrow text-[#15803d]"></i> Progres Pemulihan
        </div>
        <div class="p-5 space-y-4">
          <div>
            <div class="flex items-end justify-between">
              <span class="text-3xl font-extrabold text-slate-900 tabular-nums">{{ $item->persentase_progres }}%</span>
              <span class="px-2.5 py-1 rounded-full border text-[11px] font-bold {{ $item->badge_status }}">{{ $item->status }}</span>
            </div>
            <div class="h-2.5 rounded-full bg-slate-100 overflow-hidden mt-2">
              <div class="h-full bg-[#15803d]" style="width: {{ $item->persentase_progres }}%"></div>
            </div>
          </div>

          @if($bisaKelola)
            <form action="{{ route('rehabilitasi.progres.update', $item) }}" method="POST" class="space-y-3 pt-2 border-t border-slate-100">
              @csrf @method('PUT')
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Persentase progres (0–100)</label>
                <input type="number" name="persentase_progres" min="0" max="100" required
                       value="{{ old('persentase_progres', $item->persentase_progres) }}"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Status pemulihan</label>
                <select name="status" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                  @foreach($statusList as $s)<option value="{{ $s }}" @selected(old('status', $item->status) === $s)>{{ $s }}</option>@endforeach
                </select>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan evaluasi</label>
                <textarea name="catatan_evaluasi" rows="4" maxlength="2000"
                          placeholder="Kondisi lahan, kendala, dan tindak lanjut…"
                          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">{{ old('catatan_evaluasi') }}</textarea>
              </div>
              <button class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 rounded-xl bg-[#15803d] hover:bg-[#116a32] text-white text-xs font-bold transition">
                <i class="bi bi-save"></i> Simpan Progres
              </button>
            </form>
          @endif
        </div>
      </section>

      <section class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/70 text-sm font-bold text-slate-800 flex items-center gap-2">
          <i class="bi bi-clock-history text-[#15803d]"></i> Riwayat Evaluasi
        </div>
        <ol class="p-5 space-y-4 text-xs">
          @forelse($item->evaluasi as $e)
            <li class="border-l-2 border-emerald-200 pl-3">
              <div class="flex items-center justify-between">
                <span class="font-bold text-slate-800 tabular-nums">{{ $e->persentase_progres }}% · {{ $e->status }}</span>
                <span class="text-slate-400">{{ $e->created_at->format('d/m/Y H:i') }}</span>
              </div>
              @if($e->catatan_evaluasi)<p class="text-slate-600 mt-1 leading-relaxed">{{ $e->catatan_evaluasi }}</p>@endif
              <div class="text-slate-400 mt-1">oleh {{ $e->user->name ?? '-' }}</div>
            </li>
          @empty
            <li class="text-slate-500 text-center py-4">Belum ada riwayat evaluasi.</li>
          @endforelse
        </ol>
      </section>
    </div>
  </div>
</main>
@endsection
