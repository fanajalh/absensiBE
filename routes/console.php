<?php

use App\Models\Student;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('students:auto-graduate', function () {
    $count = Student::autoGraduateExpired();
    $this->info("{$count} siswa yang melewati tanggal selesai PKL dipindahkan ke Alumni.");
})->purpose('Pindahkan siswa APPROVED yang end_date sudah lewat ke status COMPLETED (Alumni)');

Schedule::command('students:auto-graduate')->dailyAt('00:05');
