@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Konten Website</span>
            <h1 class="text-2xl font-black tracking-tight mt-1">Pesan Masuk</h1>
            <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Daftar pesan dan pertanyaan dari pengunjung website</p>
        </div>
        <span class="px-4 py-2 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold gs-tabular">{{ $messages->count() }} Pesan</span>
    </section>

    <div class="bg-white rounded-[26px] overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                    <th class="py-4 px-5">Pengirim</th>
                    <th class="py-4 px-4">Pesan</th>
                    <th class="py-4 px-4 text-center">Status</th>
                    <th class="py-4 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($messages as $msg)
                    <tr>
                        <td class="py-4 px-5">
                            <div class="font-bold text-ink-950">{{ $msg->name }}</div>
                            <div class="text-xs text-ink-500">{{ $msg->email }}</div>
                        </td>
                        <td class="py-4 px-4">
                            <div class="font-semibold text-ink-950 text-xs">{{ $msg->subject ?? 'Tanpa Subjek' }}</div>
                            <div class="text-xs text-ink-500 mt-0.5">{{ $msg->message }}</div>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <x-ui.badge :tone="$msg->is_read ? 'slate' : 'brand'">{{ $msg->is_read ? 'DIBACA' : 'BARU' }}</x-ui.badge>
                        </td>
                        <td class="py-4 px-5 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                @if (! $msg->is_read)
                                    <form method="POST" action="{{ route('admin.messages.read', $msg) }}">
                                        @csrf @method('PATCH')
                                        <button class="px-3 py-1 rounded-full bg-brand-50 text-brand-700 hover:bg-brand-100 text-xs font-bold">Tandai Baca</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Hapus pesan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1 rounded-full bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4"><x-ui.empty-state character="pending_approval" title="Belum ada pesan masuk" subtitle="Pesan dari form kontak website akan tampil di sini." size="w-24 h-24" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $messages->links() }}</div>
@endsection
