<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_payments', function (Blueprint $table) {
            $table->string('period_type', 40)->default('PERIODE BULANAN')->after('title');
            $table->date('due_date')->nullable()->after('period_type');
            $table->string('proof_photo')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('student_payments', function (Blueprint $table) {
            $table->dropColumn(['period_type', 'due_date', 'proof_photo']);
        });
    }
};
