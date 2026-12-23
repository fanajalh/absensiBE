@extends('layouts.admin')

@section('title', 'Edit Siswa PKL')
@section('page_title', 'Edit Siswa PKL')

@section('content')
    <x-ui.form-page
        title="Edit Data Siswa PKL"
        subtitle="Perbarui identitas, mentor, periode PKL, status aktif/alumni, atau mode tinggal siswa"
        :back-url="route('admin.students.index')"
        back-label="Kembali ke Data Siswa"
    >
        <form method="POST" action="{{ route('admin.students.update', $student) }}" class="space-y-4 text-sm">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $student->user?->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Email (Login App) *</label>
                    <input type="email" name="email" value="{{ old('email', $student->user?->email) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Gender *</label>
                    <select name="gender" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        <option value="LAKI-LAKI" @selected(old('gender', $student->gender) === 'LAKI-LAKI')>LAKI-LAKI</option>
                        <option value="PEREMPUAN" @selected(old('gender', $student->gender) === 'PEREMPUAN')>PEREMPUAN</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Asal Sekolah</label>
                    <select name="school_id" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        <option value="">Pilih sekolah</option>
                        @foreach ($schools as $sc)
                            <option value="{{ $sc->id }}" @selected(old('school_id', $student->school_id) == $sc->id)>{{ $sc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Program Keahlian</label>
                    <select name="major_id" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        <option value="">Pilih jurusan</option>
                        @foreach ($majors as $mj)
                            <option value="{{ $mj->id }}" @selected(old('major_id', $student->major_id) == $mj->id)>{{ $mj->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Mentor</label>
                    <select name="mentor_id" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        <option value="">Pilih mentor</option>
                        @foreach ($mentors as $mt)
                            <option value="{{ $mt->id }}" @selected(old('mentor_id', $student->mentor_id) == $mt->id)>{{ $mt->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Status</label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        @foreach (['APPROVED' => 'APPROVED (Aktif PKL)', 'PENDING' => 'PENDING (Menunggu)', 'COMPLETED' => 'COMPLETED (Alumni)', 'REJECTED' => 'REJECTED (Ditolak)'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('status', $student->status) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $student->start_date?->toDateString()) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $student->end_date?->toDateString()) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-6 pt-2">
                <label class="flex items-center gap-2 text-xs font-bold text-[#121316] cursor-pointer">
                    <input type="checkbox" name="has_laptop" value="1" @checked(old('has_laptop', $student->has_laptop)) class="w-4 h-4 rounded accent-[#0A74FF]"> Bawa Laptop
                </label>
                <label class="flex items-center gap-2 text-xs font-bold text-[#121316] cursor-pointer">
                    <input type="checkbox" name="is_boarding" value="1" @checked(old('is_boarding', $student->is_boarding)) class="w-4 h-4 rounded accent-[#0A74FF]"> Tinggal di Kos (Boarding)
                </label>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.students.index') }}" class="px-5 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold transition">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="check" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </x-ui.form-page>
@endsection
