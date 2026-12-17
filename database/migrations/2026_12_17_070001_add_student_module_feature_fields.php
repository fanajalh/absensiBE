<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('journals', function (Blueprint $table) {
            $table->text('obstacles')->nullable()->after('activity');
            $table->text('progress')->nullable()->after('obstacles');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->foreignId('student_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('project_url')->nullable()->after('due_date');
            $table->string('file_path')->nullable()->after('project_url');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('rating');
        });
    }

    public function down(): void
    {
        Schema::table('journals', function (Blueprint $table) {
            $table->dropColumn(['obstacles', 'progress']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropConstrainedForeignId('student_id');
            $table->dropColumn(['project_url', 'file_path']);
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
    }
};
