
@extends('layouts.app')

@section('title', 'Catat Hasil Penanganan — SIGAP')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8">

    {{-- KEMBALI --}}
    <a href="{{ route('hasil-penanganan.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold text-[#C91F24] hover:text-[#8F1419] mb-6 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Hasil Penanganan
    </a>

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#650D10] to-[#CF1E22] p-7 sm:p-9 mb-7 shadow-lg">
        <div class="absolute -right-10 -top-16 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute right-32 -bottom-24 w-48 h-48 rounded-full bg-white/10"></div>

        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 bg-white/15 rounded-full px-3 py-1.5 text-xs font-semibold text-white mb-4">
                <span class="w-2 h-2 rounded-full bg-green-300"></span>
                UNIT PEMADAM KEBAKARAN
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold text-white">
                Catat Hasil Penanganan
            </h1>

            <p class="text-sm text-red-100 mt-2 max-w-xl leading-relaxed">
                Lengkapi informasi hasil penanganan kebakaran dan dokumentasikan kegiatan yang telah dilakukan di lapangan.
            </p>
        </div>
    </div>

    {{-- INFORMASI LAPORAN --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden mb-7">

        <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-red-50 text-[#C91F24] flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>

            <div>
                <h2 class="font-bold text-gray-800">
                    Informasi Laporan Kebakaran
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Detail laporan yang sedang Anda tangani.
                </p>
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-5">

            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                <p class="text-xs text-gray-500 mb-2">Kode Laporan</p>
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#C91F24] shrink-0" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M7 7h10M7 12h10M7 17h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                    </svg>
                    <p class="text-sm font-bold text-gray-800 break-all">
                        {{ $koordinasi->laporan->kode_laporan ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                <p class="text-xs text-gray-500 mb-2">Lokasi Kejadian</p>
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#C91F24] shrink-0" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-sm font-bold text-gray-800">
                        {{ $koordinasi->laporan->lokasi ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                <p class="text-xs text-gray-500 mb-2">Waktu Kejadian</p>
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#C91F24] shrink-0" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm font-bold text-gray-800">
                        {{ $koordinasi->laporan->waktu_kejadian
                            ? \Carbon\Carbon::parse($koordinasi->laporan->waktu_kejadian)->format('d M Y H:i')
                            : '-' }}
                    </p>
                </div>
            </div>

        </div>
    </div>

    {{-- FORM --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-red-50 text-[#C91F24] flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
            </div>

            <div>
                <h2 class="font-bold text-gray-800">
                    Formulir Hasil Penanganan
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Isi informasi hasil penanganan sesuai kondisi di lapangan.
                </p>
            </div>
        </div>

        <form action="{{ route('hasil-penanganan.store', $koordinasi->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="p-6 sm:p-7">

                {{-- BAGIAN 1 --}}
                <div class="mb-7">
                    <div class="flex items-center gap-2 mb-5">
                        <span class="w-7 h-7 rounded-lg bg-red-50 text-[#C91F24] text-xs font-bold flex items-center justify-center">01</span>
                        <h3 class="font-bold text-gray-800">
                            Informasi Penanganan
                        </h3>
                    </div>

                    {{-- Tanggal Penanganan --}}
                    <div class="mb-6">
                        <label for="tanggal_penanganan"
                               class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal dan Waktu Penanganan
                            <span class="text-[#C91F24]">*</span>
                        </label>

                        <input type="datetime-local"
                               name="tanggal_penanganan"
                               id="tanggal_penanganan"
                               value="{{ old('tanggal_penanganan') }}"
                               required
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#C91F24] focus:border-[#C91F24] transition">

                        @error('tanggal_penanganan')
                            <p class="text-[#C91F24] text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Hasil Penanganan --}}
                    <div class="mb-6">
                        <label for="hasil_penanganan"
                               class="block text-sm font-semibold text-gray-700 mb-2">
                            Hasil Penanganan
                            <span class="text-[#C91F24]">*</span>
                        </label>

                        <textarea name="hasil_penanganan"
                                  id="hasil_penanganan"
                                  rows="5"
                                  required
                                  placeholder="Jelaskan tindakan yang dilakukan, kondisi api setelah penanganan, hasil pemadaman, dan kondisi lokasi..."
                                  class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#C91F24] focus:border-[#C91F24] transition resize-y">{{ old('hasil_penanganan') }}</textarea>

                        <p class="text-xs text-gray-400 mt-2">
                            Tuliskan hasil penanganan secara jelas dan sesuai kondisi di lapangan.
                        </p>

                        @error('hasil_penanganan')
                            <p class="text-[#C91F24] text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Catatan --}}
                    <div>
                        <label for="catatan"
                               class="block text-sm font-semibold text-gray-700 mb-2">
                            Catatan Tambahan
                            <span class="text-gray-400 font-normal">(Opsional)</span>
                        </label>

                        <textarea name="catatan"
                                  id="catatan"
                                  rows="3"
                                  placeholder="Tambahkan informasi lain jika diperlukan, misalnya kendala atau kondisi khusus di lokasi..."
                                  class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#C91F24] focus:border-[#C91F24] transition resize-y">{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <p class="text-[#C91F24] text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="border-t border-gray-100 my-7"></div>

                {{-- BAGIAN 2 --}}
                <div>
                    <div class="flex items-center gap-2 mb-5">
                        <span class="w-7 h-7 rounded-lg bg-red-50 text-[#C91F24] text-xs font-bold flex items-center justify-center">02</span>
                        <h3 class="font-bold text-gray-800">
                            Dokumentasi Penanganan
                        </h3>
                    </div>

                    <label for="foto"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Foto Dokumentasi
                        <span class="text-gray-400 font-normal">(Opsional)</span>
                    </label>

                    <div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 sm:p-8 text-center bg-gray-50 hover:bg-red-50/40 hover:border-[#C91F24] transition">

                        <div class="w-14 h-14 rounded-2xl bg-red-50 text-[#C91F24] flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                 stroke-width="1.7" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 7.5L12 3m0 0L7.5 7.5M12 3v13.5"/>
                            </svg>
                        </div>

                        <p class="text-sm font-semibold text-gray-700">
                            Unggah Foto Dokumentasi
                        </p>
                        <p class="text-xs text-gray-500 mt-2">
                            Pilih foto kondisi lokasi atau hasil penanganan kebakaran.
                        </p>

                        <input type="file"
                               name="foto"
                               id="foto"
                               accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                               class="hidden">

                        <label for="foto"
                               class="inline-flex items-center justify-center gap-2 mt-5 bg-white border border-red-200 text-[#C91F24] hover:bg-red-50 font-semibold text-sm px-5 py-2.5 rounded-xl cursor-pointer transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                 stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 5v14m-7-7h14"/>
                            </svg>
                            Pilih Foto
                        </label>

                        <p class="text-xs text-gray-400 mt-4">
                            Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                        </p>

                        <p id="namaFile" class="text-sm text-green-700 font-medium mt-3"></p>
                    </div>

                    @error('foto')
                        <p class="text-[#C91F24] text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- FOOTER TOMBOL --}}
            <div class="px-6 sm:px-7 py-5 bg-gray-50 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-stretch sm:items-center gap-3">

                <a href="{{ route('hasil-penanganan.index') }}"
                   class="inline-flex justify-center items-center gap-2 px-5 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M10 19l-7-7 7-7M3 12h18"/>
                    </svg>
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex justify-center items-center gap-2 px-6 py-3 rounded-xl bg-[#C91F24] hover:bg-[#A9151A] text-white text-sm font-bold shadow-sm hover:shadow-md transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Hasil Penanganan
                </button>

            </div>

        </form>
    </div>

    <p class="text-xs text-gray-400 text-center mt-5">
        Pastikan informasi hasil penanganan sudah benar sebelum disimpan.
    </p>

</div>

{{-- NAMA FILE FOTO --}}
<script>
    document.getElementById('foto').addEventListener('change', function () {
        const namaFile = document.getElementById('namaFile');

        if (this.files.length > 0) {
            namaFile.textContent = 'Foto dipilih: ' + this.files[0].name;
        } else {
            namaFile.textContent = '';
        }
    });
</script>
@endsection
