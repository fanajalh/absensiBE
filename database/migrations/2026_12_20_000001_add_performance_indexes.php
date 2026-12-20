<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->index('status', 'students_status_idx');
            $table->index(['mentor_id', 'status'], 'students_mentor_status_idx');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->index(['date', 'status'], 'attendances_date_status_idx');
            $table->index(['student_id', 'status'], 'attendances_student_status_idx');
        });

        Schema::table('journals', function (Blueprint $table) {
            $table->index(['student_id', 'date'], 'journals_student_date_idx');
            $table->index('status', 'journals_status_idx');
        });

        Schema::table('student_payments', function (Blueprint $table) {
            $table->index(['student_id', 'status'], 'student_payments_student_status_idx');
            $table->index('status', 'student_payments_status_idx');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->index('status', 'projects_status_idx');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->index(['is_published', 'published_at'], 'articles_published_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['is_active', 'category'], 'products_active_cat_idx');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->index('is_featured', 'testimonials_featured_idx');
        });

        Schema::table('cashbooks', function (Blueprint $table) {
            $table->index(['type', 'date'], 'cashbooks_type_date_idx');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropIndex('students_status_idx');
            $table->dropIndex('students_mentor_status_idx');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex('attendances_date_status_idx');
            $table->dropIndex('attendances_student_status_idx');
        });

        Schema::table('journals', function (Blueprint $table) {
            $table->dropIndex('journals_student_date_idx');
            $table->dropIndex('journals_status_idx');
        });

        Schema::table('student_payments', function (Blueprint $table) {
            $table->dropIndex('student_payments_student_status_idx');
            $table->dropIndex('student_payments_status_idx');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex('projects_status_idx');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex('articles_published_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_active_cat_idx');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropIndex('testimonials_featured_idx');
        });

        Schema::table('cashbooks', function (Blueprint $table) {
            $table->dropIndex('cashbooks_type_date_idx');
        });
    }
};
