@extends('layouts.app')

@section('title', 'Catat Rehabilitasi Lahan - SIGAP')

@section('content')
<main class="p-4 sm:p-7 max-w-[1100px] w-full mx-auto space-y-6">

  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
        <a href="{{ route('rehabilitasi.index') }}" class="hover:text-slate-900 font-medium">Rehabilitasi Lahan</a>
        <span>/</span><span class="text-slate-800 font-semibold">Catat Kegiatan</span>
      </div>
      <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Catat Rencana &amp; Kegiatan Rehabilitasi</h1>
      <p class="text-xs sm:text-sm text-slate-500 mt-1">Rencanakan pemulihan lahan pascakebakaran dan hubungkan dengan data kejadian.</p>
    </div>
    <a href="{{ route('rehabilitasi.index') }}"
       class="self-start sm:self-center inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>

  @if($errors->any())
    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800">
      <div class="font-bold mb-1">Periksa kembali isian Anda:</div>
      <ul class="list-disc pl-5 space-y-0.5">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center gap-2 text-sm font-bold text-slate-800">
      <i class="bi bi-tree text-[#15803d]"></i> Formulir Kegiatan Rehabilitasi
    </div>

    <form action="{{ route('rehabilitasi.store') }}" method="POST" class="p-5 sm:p-6 space-y-5">
      @csrf

      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Lahan Terdampak</label>
          <select name="kerusakan_lahan_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-xs">
            <option value="">— Pilih lahan terdampak —</option>
            @foreach($lahanList as $l)
              <option value="{{ $l->id }}" @selected(old('kerusakan_lahan_id', request('lahan')) == $l->id)>
                {{ $l->lokasi }} · {{ $l->jenis_kerusakan }} ({{ $l->wilayah->kecamatan ?? '-' }})
              </option>
            @endforeach
          </select>
          @error('kerusakan_lahan_id')<p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Data Kejadian Karhutla</label>
          <select name="laporan_karhutla_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-xs">
            <option value="">— Pilih kejadian karhutla —</option>
            @foreach($laporanList as $r)
              <option value="{{ $r->id }}" @selected(old('laporan_karhutla_id') == $r->id)>
                {{ $r->kode_laporan }} · {{ \Illuminate\Support\Str::limit($r->lokasi, 50) }}
              </option>
            @endforeach
          </select>
          @error('laporan_karhutla_id')<p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
      </div>
      <p class="text-[11px] text-slate-500 -mt-2">Pilih salah satu atau keduanya. Minimal satu wajib diisi.</p>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Kegiatan Rehabilitasi <span class="text-red-500">*</span></label>
          <select name="jenis_kegiatan" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-xs">
            <option value="">— Pilih jenis kegiatan —</option>
            @foreach($jenisList as $j)
              <option value="{{ $j }}" @selected(old('jenis_kegiatan') === $j)>{{ $j }}</option>
            @endforeach
          </select>
          @error('jenis_kegiatan')<p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Pelaksanaan <span class="text-red-500">*</span></label>
          <input type="date" name="tanggal_pelaksanaan" required value="{{ old('tanggal_pelaksanaan') }}"
                 class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-xs">
          @error('tanggal_pelaksanaan')<p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Kegiatan <span class="text-red-500">*</span></label>
        <input type="text" name="lokasi" required maxlength="255" value="{{ old('lokasi') }}"
               placeholder="Contoh: Blok C, Desa Karanglewas"
               class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-xs">
        @error('lokasi')<p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi / Rencana Kegiatan</label>
        <textarea name="deskripsi" rows="4" maxlength="2000"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-xs">{{ old('deskripsi') }}</textarea>
        @error('deskripsi')<p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>@enderror
      </div>

      <div class="flex flex-wrap gap-2 pt-1">
        <button type="submit"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#15803d] hover:bg-[#116a32] text-white text-xs font-bold transition">
          <i class="bi bi-check2-circle"></i> Simpan Kegiatan
        </button>
        <a href="{{ route('rehabilitasi.index') }}"
           class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">Batal</a>
      </div>
    </form>
  </div>
</main>
@endsection
