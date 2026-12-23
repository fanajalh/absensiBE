@extends('layouts.admin')

@section('title', 'Management Operasional')
@section('page_title', 'Management Operasional')

@section('content')
    <div class="space-y-5">
        <x-ui.page-hero
            title="Management Operasional"
            subtitle="Kelola akun login tim operasional (Admin dan Mentor pembimbing PKL)"
        >
            <x-slot:actions>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#005EE0] text-white text-xs font-extrabold gs-tabular">
                    {{ $users->total() }} Akun Operasional
                </span>
                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Tambah Akun</span>
                </a>
            </x-slot:actions>
        </x-ui.page-hero>

        <div class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                            <th class="py-4 px-6">Nama &amp; Email</th>
                            <th class="py-4 px-4">Role</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]">
                        @forelse ($users as $u)
                            <tr class="hover:bg-[#F8FAFC] transition">
                                <td class="py-3.5 px-6">
                                    <div class="font-bold text-[#121316]">{{ $u->name }}</div>
                                    <div class="text-xs text-[#475569]">{{ $u->email }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <x-ui.badge :tone="$u->role === 'admin' ? 'dark' : 'success'">
                                        {{ $u->role === 'admin' ? 'Admin' : 'Mentor' }}
                                    </x-ui.badge>
                                </td>
                                <td class="py-3.5 px-6 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.users.edit', $u) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-bold transition">
                                            Edit
                                        </a>
                                        @if ($u->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun operasional ini?')" class="inline-block">
                                                @csrf @method('DELETE')
                                                <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#E11D48] text-white hover:bg-[#BE123C] text-xs font-bold transition cursor-pointer">
                                                    <x-ui.icon name="trash" class="w-3.5 h-3.5" />
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        @else
                                            <x-ui.badge tone="lime">Aktif</x-ui.badge>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><x-ui.empty-state character="profile" title="Belum ada akun operasional" subtitle="Tambahkan Admin atau Mentor pembimbing." size="w-24 h-24" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $users->links() }}</div>
    </div>
@endsection
