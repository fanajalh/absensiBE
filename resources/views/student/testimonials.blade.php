@extends('layouts.student')

@section('title', 'Testimoni PKL')

@section('content')
<div class="space-y-4">
    <x-student.page-header
        title="Kirim Testimoni PKL"
        subtitle="Bagikan pengalaman, kesan, dan pesan Anda selama melaksanakan PKL di Griyasoft."
        :back-url="route('student.profile')"
    />

    <div class="px-4 lg:px-0">
        <div class="bg-white rounded-[24px] p-5 space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 p-1.5 rounded-2xl bg-[#121316] shrink-0">
                    <img src="/images/characters/testimonial.svg" alt="Testimoni" class="w-full h-full object-contain">
                </div>
                <div>
                    <h2 class="text-[15.5px] font-black text-[#121316]">Tulis Testimoni Anda</h2>
                    <p class="text-xs text-[#475569]">Masukan Anda membantu pengembangan program PKL.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('student.testimonials.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Rating</label>
                    <select name="rating" class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-bold text-[#121316]">
                        <option value="5">★★★★★ — Sangat Baik</option>
                        <option value="4">★★★★ — Baik</option>
                        <option value="3">★★★ — Cukup</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Kesan &amp; Pesan *</label>
                    <textarea name="quote" rows="5" required placeholder="Ceritakan pengalaman PKL Anda di Griyasoft..."
                              class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium text-[#121316] focus:outline-none focus:ring-2 focus:ring-[#0A74FF]"></textarea>
                </div>
                <button type="submit" class="w-full h-[50px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[13.5px] font-extrabold cursor-pointer transition">
                    Kirim Testimoni
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
