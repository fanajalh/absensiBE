@extends('layouts.student')

@section('title', 'Proyek PKL')

@section('content')
<div class="space-y-4">
    <section class="bg-[#0A74FF] rounded-b-[32px] lg:rounded-[30px] px-4 sm:px-5 pt-5 pb-6 text-white">
        <div class="flex items-center justify-between mb-3.5">
            <h1 class="text-[22px] font-black tracking-tight">Proyek PKL</h1>
            <button type="button" onclick="document.getElementById('projectFormCard').scrollIntoView({behavior:'smooth'})"
                    class="px-3.5 py-1.5 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold cursor-pointer">
                + Proyek
            </button>
        </div>

        <div class="p-[15px] rounded-[24px] bg-[#C8FF3E] text-[#121316] flex items-center gap-3">
            <div class="w-[54px] h-[54px] p-1 rounded-[16px] bg-white shrink-0 flex items-center justify-center">
                <img src="/images/characters/projects.svg" alt="Proyek" class="w-full h-full object-contain">
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[17.5px] font-black leading-tight tracking-tight">{{ $projects->count() }} Tugas & Karya</div>
                <div class="text-[12px] font-semibold text-[#121316]/80 mt-0.5">
                    Semua pengumpulan proyek tercatat
                </div>
            </div>
        </div>
    </section>

    <div class="px-4 lg:px-0 grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        <div class="lg:col-span-7 space-y-3 order-2 lg:order-1">
            @forelse ($projects as $project)
                <div class="bg-white rounded-[24px] p-4 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#EAF2FF] text-[#0A74FF] text-[10px] font-extrabold uppercase">
                                {{ $project->category ?: 'Proyek' }}
                            </span>
                            <h3 class="text-[15px] font-extrabold text-[#121316] mt-1.5">{{ $project->name }}</h3>
                        </div>
                        @if ($project->created_at)
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold shrink-0 bg-[#F3F6FB] text-[#475569]">
                                {{ $project->created_at->format('d M Y') }}
                            </span>
                        @endif
                    </div>
                    @if ($project->description)
                        <p class="text-[12.5px] text-[#475569]">{{ $project->description }}</p>
                    @endif
                    @if ($project->project_url || $project->file_url)
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($project->project_url)
                                <a href="{{ $project->project_url }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#121316] text-[#C8FF3E] text-[11px] font-extrabold">
                                    <span>Buka Link Proyek</span>
                                    <span>&rarr;</span>
                                </a>
                            @endif
                            @if ($project->file_url)
                                <a href="{{ $project->file_url }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#EAF2FF] text-[#0A74FF] text-[11px] font-extrabold">
                                    <span>Lihat Lampiran</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-[24px] p-8 text-center space-y-2">
                    <img src="/images/characters/projects.svg" alt="Kosong" class="w-28 h-28 mx-auto object-contain">
                    <div class="text-sm font-extrabold text-[#121316]">Belum Ada Proyek</div>
                    <p class="text-xs text-[#475569]">Tambahkan proyek PKL pertama Anda.</p>
                </div>
            @endforelse
        </div>

        <div id="projectFormCard" class="lg:col-span-5 bg-white rounded-[24px] p-5 order-1 lg:order-2">
            <h2 class="text-[16px] font-black text-[#121316]">Tambah Proyek Baru</h2>
            <p class="text-xs text-[#475569] mt-0.5 mb-4">Catat karya yang Anda bangun selama PKL.</p>

            <form method="POST" action="{{ route('student.projects.store') }}" enctype="multipart/form-data" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Nama Proyek *</label>
                    <input type="text" name="name" required placeholder="Contoh: Website E-Commerce"
                           class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-semibold focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Kategori</label>
                    <input type="text" name="category" placeholder="Web / Mobile / UI-UX"
                           class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-semibold focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Link Proyek (Opsional)</label>
                    <input type="url" name="project_url" placeholder="https://github.com/..."
                           class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">File / Lampiran Proyek (Opsional)</label>
                    <input type="file" name="file"
                           class="w-full text-xs file:mr-3 file:py-2 file:px-3.5 file:rounded-full file:border-0 file:bg-[#EAF2FF] file:text-[#0A74FF] file:font-bold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Deskripsi *</label>
                    <textarea name="description" rows="2" required class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-[#0A74FF]"></textarea>
                </div>
                <button type="submit" class="w-full h-[50px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[13.5px] font-extrabold cursor-pointer transition">
                    Simpan Proyek
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
