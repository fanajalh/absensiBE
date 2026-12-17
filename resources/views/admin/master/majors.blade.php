@extends('layouts.admin')

@section('title', 'Program Keahlian')
@section('page_title', 'Program Keahlian')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-200/70 shadow-sm h-fit">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Tambah Program Keahlian</h3>
            <form method="POST" action="{{ route('admin.majors.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Jurusan *</label>
                    <input type="text" name="name" required placeholder="PENGEMBANGAN PERANGKAT LUNAK DAN GIM" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kode Singkatan</label>
                    <input type="text" name="code" placeholder="PPLG" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold">Simpan Jurusan</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                        <th class="py-4 px-5">Program Keahlian</th>
                        <th class="py-4 px-4">Kode</th>
                        <th class="py-4 px-4 text-center">Jumlah Siswa</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($majors as $mj)
                        <tr>
                            <td class="py-3.5 px-5 font-bold text-slate-900">{{ $mj->name }}</td>
                            <td class="py-3.5 px-4"><span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 text-xs font-bold">{{ $mj->code ?? '-' }}</span></td>
                            <td class="py-3.5 px-4 text-center font-bold text-blue-600">{{ $mj->students_count }}</td>
                            <td class="py-3.5 px-5 text-right">
                                <form method="POST" action="{{ route('admin.majors.destroy', $mj) }}" onsubmit="return confirm('Hapus jurusan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-400">Belum ada data program keahlian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
