@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
    <div>
        <h1 class="text-2xl font-extrabold text-ink-950 gs-display">Pesan Masuk</h1>
        <p class="text-xs text-ink-500 mt-0.5">Daftar pesan dan pertanyaan dari pengunjung website</p>
    </div>

    <div class="bg-white rounded-bento border border-slate-200/80 overflow-x-auto">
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
                    <tr><td colspan="4" class="py-10 text-center text-ink-500 text-xs">Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $messages->links() }}</div>
@endsection
