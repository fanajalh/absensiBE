@extends('layouts.student')

@section('title', 'Testimoni PKL')

@section('content')
<div class="space-y-4">
    <x-student.page-header
        title="Testimoni PKL"
        subtitle="Bagikan pengalaman, kesan, dan pesan Anda selama melaksanakan PKL di Griyasoft."
        :back-url="route('student.profile')"
    />

    <div class="px-4 lg:px-0 space-y-4">
        <div class="bg-white rounded-[24px] p-5 space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 p-1.5 rounded-2xl bg-[#121316] shrink-0">
                        <img src="/images/characters/testimonial.svg" alt="Testimoni" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h2 id="testiFormTitle" class="text-[15.5px] font-black text-[#121316]">Tulis Testimoni Anda</h2>
                        <p class="text-xs text-[#475569]">Masukan Anda membantu pengembangan program PKL.</p>
                    </div>
                </div>
                <button type="button" id="cancelTestiEditBtn" onclick="resetTestimonialForm()"
                        class="hidden px-3 py-1.5 rounded-full bg-[#F1F5F9] text-[#121316] text-xs font-bold cursor-pointer">
                    Batal Edit
                </button>
            </div>

            <form id="testiForm" method="POST" action="{{ route('student.testimonials.store') }}" class="space-y-3 text-xs">
                @csrf
                <input type="hidden" name="_method" id="testiMethod" value="POST">
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Rating</label>
                    <select id="testiRating" name="rating" class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-bold text-[#121316]">
                        <option value="5">★★★★★ — Sangat Baik</option>
                        <option value="4">★★★★ — Baik</option>
                        <option value="3">★★★ — Cukup</option>
                        <option value="2">★★ — Kurang</option>
                        <option value="1">★ — Sangat Kurang</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Kesan &amp; Pesan *</label>
                    <textarea id="testiQuote" name="quote" rows="4" required placeholder="Ceritakan pengalaman PKL Anda di Griyasoft..."
                              class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium text-[#121316] focus:outline-none focus:ring-2 focus:ring-[#0A74FF]"></textarea>
                </div>
                <button id="testiSubmitBtn" type="submit" class="w-full h-[50px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[13.5px] font-extrabold cursor-pointer transition">
                    Kirim Testimoni
                </button>
            </form>
        </div>

        {{-- Riwayat Testimoni Siswa --}}
        <div class="space-y-3">
            <div class="px-1 text-[11px] font-extrabold uppercase tracking-wider text-[#64748B]">Riwayat Testimoni Anda</div>
            @forelse ($testimonials as $item)
                <div class="bg-white rounded-[24px] p-4 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 text-xs font-extrabold text-[#D97706]">
                            <span>{{ str_repeat('★', max(1, min(5, (int) ($item->rating ?? 5)))) }}</span>
                            <span class="text-[#64748B] font-semibold">· {{ $item->created_at?->translatedFormat('d M Y') }}</span>
                        </div>
                        <button type="button"
                                onclick="editTestimonial({{ $item->id }}, {{ (int) ($item->rating ?? 5) }}, @js($item->quote))"
                                class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#0A74FF] hover:bg-[#0558CC] text-white text-[11px] font-extrabold cursor-pointer transition">
                            <x-ui.icon name="edit" class="w-3 h-3" strokeWidth="2.4" />
                            <span>Edit</span>
                        </button>
                    </div>
                    <p class="text-[13px] text-[#334155] leading-relaxed">"{{ $item->quote }}"</p>
                </div>
            @empty
                <div class="bg-white rounded-[24px] p-6 text-center text-xs font-semibold text-[#64748B]">
                    Belum ada riwayat testimoni yang Anda kirim.
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    const testiStoreUrl = @js(route('student.testimonials.store'));
    const testiUpdateTpl = @js(route('student.testimonials.update', ['testimonial' => '__ID__']));

    function editTestimonial(id, rating, quote) {
        document.getElementById('testiForm').action = testiUpdateTpl.replace('__ID__', id);
        document.getElementById('testiMethod').value = 'PUT';
        const ratingSelect = document.getElementById('testiRating');
        ratingSelect.value = String(rating);
        ratingSelect.dispatchEvent(new Event('change', { bubbles: true }));
        document.getElementById('testiQuote').value = quote;
        document.getElementById('testiFormTitle').textContent = 'Edit Testimoni Anda';
        document.getElementById('testiSubmitBtn').textContent = 'Simpan Perubahan';
        document.getElementById('cancelTestiEditBtn').classList.remove('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetTestimonialForm() {
        document.getElementById('testiForm').action = testiStoreUrl;
        document.getElementById('testiMethod').value = 'POST';
        const ratingSelect = document.getElementById('testiRating');
        ratingSelect.value = '5';
        ratingSelect.dispatchEvent(new Event('change', { bubbles: true }));
        document.getElementById('testiQuote').value = '';
        document.getElementById('testiFormTitle').textContent = 'Tulis Testimoni Anda';
        document.getElementById('testiSubmitBtn').textContent = 'Kirim Testimoni';
        document.getElementById('cancelTestiEditBtn').classList.add('hidden');
    }
</script>
@endsection
