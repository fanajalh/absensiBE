@extends('layouts.admin')

@section('title', 'Jam Kerja & GPS')
@section('page_title', 'Jam Kerja & Lokasi Kantor GPS')

@section('content')
    <div class="bg-white rounded-2xl p-6 border border-slate-200/70 shadow-sm">
        <h2 class="text-2xl font-extrabold text-blue-600">Konfigurasi Jam Kerja & Geofencing GPS</h2>
        <p class="text-sm text-slate-500 mt-0.5">Pengaturan ini otomatis dibaca oleh aplikasi Flutter melalui endpoint <code class="px-1.5 py-0.5 bg-slate-100 rounded text-xs">/api/v1/attendance/config</code></p>

        <form method="POST" action="{{ route('admin.work-schedules.update') }}" class="mt-6 space-y-5 max-w-3xl">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Nama Lokasi Kantor</label>
                    <input type="text" name="name" value="{{ old('name', $schedule->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Radius Absensi (Meter)</label>
                    <input type="number" name="radius_meters" value="{{ old('radius_meters', $schedule->radius_meters) }}" min="10" max="5000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Alamat Kantor</label>
                    <input type="text" name="office_address" value="{{ old('office_address', $schedule->office_address) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Latitude Kantor</label>
                    <input type="text" name="latitude" value="{{ old('latitude', $schedule->latitude) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Longitude Kantor</label>
                    <input type="text" name="longitude" value="{{ old('longitude', $schedule->longitude) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-mono">
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Mulai Absen Masuk</label>
                    <input type="time" name="check_in_start" value="{{ old('check_in_start', substr((string)$schedule->check_in_start, 0, 5)) }}" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Batas Tepat Waktu</label>
                    <input type="time" name="late_after" value="{{ old('late_after', substr((string)$schedule->late_after, 0, 5)) }}" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Akhir Absen Masuk</label>
                    <input type="time" name="check_in_end" value="{{ old('check_in_end', substr((string)$schedule->check_in_end, 0, 5)) }}" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Mulai Absen Pulang</label>
                    <input type="time" name="check_out_start" value="{{ old('check_out_start', substr((string)$schedule->check_out_start, 0, 5)) }}" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
@endsection
