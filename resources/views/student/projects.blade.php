@extends('layouts.student')
@section('title', 'Proyek PKL')
@section('content')
    <section class="space-y-4 px-4 py-6">
        <h1 class="text-2xl font-black">Proyek PKL saya</h1>
        @if ($student->status === 'APPROVED')
            <form method="POST" action="{{ route('student.projects.store') }}" class="grid gap-3 rounded-2xl bg-white p-5">
                @csrf
                <label>Nama proyek<input name="name" required maxlength="255" value="{{ old('name') }}" class="block w-full rounded border p-2"></label>
                <label>Deskripsi<textarea name="description" required maxlength="3000" class="block w-full rounded border p-2">{{ old('description') }}</textarea></label>
                <button class="rounded-full bg-[#121316] px-4 py-2 text-white">Tambah proyek</button>
            </form>
        @endif
        @forelse ($projects as $project)
            <article class="rounded-2xl bg-white p-5">
                <h2 class="font-bold">{{ $project->name }}</h2>
                <p>{{ $project->description }}</p>
                <small>{{ $project->status }}</small>
            </article>
        @empty
            <p>Belum ada proyek.</p>
        @endforelse
    </section>
@endsection
