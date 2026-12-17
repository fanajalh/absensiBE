@extends('layouts.admin')

@section('title', 'Kelola Mentor')
@section('page_title', 'Kelola Mentor')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-200/70 shadow-sm h-fit">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Tambah Mentor</h3>
            <form method="POST" action="{{ route('admin.mentors.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Mentor *</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Email *</label>
                    <input type="email" name="email" required class="w-full px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">No. HP</label>
                    <input type="text" name="phone" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Divisi</label>
                    <input type="text" name="division" placeholder="Software Engineering" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold">Simpan Mentor</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                        <th class="py-4 px-5">Mentor</th>
                        <th class="py-4 px-4">Divisi</th>
                        <th class="py-4 px-4 text-center">Siswa Bimbingan</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($mentors as $m)
                        <tr>
                            <td class="py-3.5 px-5">
                                <div class="font-bold text-slate-900">{{ $m->name }}</div>
                                <div class="text-xs text-slate-400">{{ $m->email }} {{ $m->phone ? '· '.$m->phone : '' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $m->division ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-blue-600">{{ $m->students_count }}</td>
                            <td class="py-3.5 px-5 text-right">
                                <form method="POST" action="{{ route('admin.mentors.destroy', $m) }}" onsubmit="return confirm('Hapus mentor ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-400">Belum ada data mentor.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
