@extends('layouts.admin')

@section('title', 'Kelola APK')

@section('content')
    <div class="space-y-5">
        <x-ui.page-hero
            badge="Konten Website"
            title="Kelola APK Android"
            subtitle="Unggah APK hasil build Actions agar bisa diunduh dari website dan aplikasi."
        />

        <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_340px] gap-5 items-start">
            <section class="bg-white rounded-[26px] border border-[#E2E8F0] p-5 sm:p-6">
                <h3 class="text-base font-extrabold text-[#121316]">Terbitkan APK</h3>
                <p class="mt-1 text-xs text-[#64748B]">Pilih file APK dari perangkat, lalu isi versi dan nomor build yang sesuai dengan hasil workflow.</p>

                <form method="POST" action="{{ route('admin.apk.update') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="apkVersion" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Versi *</label>
                            <input id="apkVersion" type="text" name="version" value="{{ old('version', $apkRelease?->version) }}" required maxlength="32" placeholder="Contoh: 1.2.0"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium">
                        </div>
                        <div>
                            <label for="apkBuild" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nomor Build *</label>
                            <input id="apkBuild" type="number" name="build_number" value="{{ old('build_number', $apkRelease?->build_number) }}" required min="1" max="4294967295"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium gs-tabular">
                        </div>
                    </div>

                    <div>
                        <label for="apkNotes" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Catatan Rilis</label>
                        <textarea id="apkNotes" name="release_notes" rows="4" maxlength="5000" placeholder="Ringkasan perubahan di versi ini"
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">{{ old('release_notes', $apkRelease?->release_notes) }}</textarea>
                    </div>

                    <div>
                        <label for="apkFile" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">File APK *</label>
                        <input id="apkFile" type="file" name="apk" accept=".apk,application/vnd.android.package-archive" required>
                        <p class="mt-1.5 text-[11px] text-[#64748B]">Maksimum 500 MB. Mengunggah versi baru akan mengganti file unduhan saat ini.</p>
                    </div>

                    <div class="flex justify-end border-t border-[#E2E8F0] pt-4">
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                            <x-ui.icon name="download" class="w-4 h-4" strokeWidth="2.4" />
                            <span>Terbitkan APK</span>
                        </button>
                    </div>
                </form>
            </section>

            <aside class="bg-[#121316] rounded-[26px] p-5 sm:p-6 text-white">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-[#C8FF3E] text-[#121316] flex items-center justify-center">
                        <x-ui.icon name="laptop" class="w-5 h-5" strokeWidth="2.2" />
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold">Rilis saat ini</h3>
                        <p class="text-[11px] text-[#CBD5E1]">Status unduhan website</p>
                    </div>
                </div>

                @if ($apkRelease)
                    <div class="mt-5 space-y-3 text-xs">
                        <div class="flex justify-between gap-3"><span class="text-[#94A3B8]">Versi</span><strong>v{{ $apkRelease->version }} ({{ $apkRelease->build_number }})</strong></div>
                        <div class="flex justify-between gap-3"><span class="text-[#94A3B8]">Ukuran</span><strong>{{ number_format($apkRelease->file_size / 1048576, 1, ',', '.') }} MB</strong></div>
                        <div class="flex justify-between gap-3"><span class="text-[#94A3B8]">Diterbitkan</span><strong>{{ $apkRelease->released_at?->translatedFormat('d M Y, H:i') ?? '—' }}</strong></div>
                        <div class="pt-2 border-t border-[#2D313B]">
                            <div class="text-[#94A3B8] mb-1">SHA-256</div>
                            <code class="block break-all text-[10px] leading-relaxed text-[#E2E8F0]">{{ $apkRelease->sha256 }}</code>
                        </div>
                        <a href="{{ route('apk.download') }}" class="inline-flex items-center gap-2 mt-1 px-4 py-2 rounded-full bg-[#C8FF3E] text-[#121316] font-extrabold" download>
                            <x-ui.icon name="download" class="w-3.5 h-3.5" />
                            Unduh yang diterbitkan
                        </a>
                    </div>
                @else
                    <p class="mt-5 rounded-2xl border border-[#2D313B] px-4 py-3 text-xs leading-relaxed text-[#CBD5E1]">
                        Belum ada APK. Setelah admin menerbitkan file, tombol unduh pada website dan data cek update aplikasi akan aktif.
                    </p>
                @endif
            </aside>
        </div>
    </div>
@endsection
