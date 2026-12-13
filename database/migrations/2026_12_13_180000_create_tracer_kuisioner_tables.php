<?php

use Database\Seeders\TracerKuisionerSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tracer_categories', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->nullable();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('ikon')->nullable();
            $table->string('warna_header', 30)->default('primary-lt');
            $table->unsignedInteger('urutan')->default(1);
            $table->boolean('is_active')->default(true);
            $table->boolean('show_alumni_profile')->default(false);
            $table->json('conditional_status')->nullable();
            $table->timestamps();
        });

        Schema::create('tracer_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('tracer_categories')->onDelete('cascade');
            $table->string('field_key');
            $table->string('label');
            $table->string('placeholder')->nullable();
            $table->string('help_text')->nullable();
            $table->string('tipe_field', 40);
            $table->json('opsi')->nullable();
            $table->unsignedTinyInteger('lebar_kolom')->default(12);
            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('urutan')->default(1);
            $table->json('conditional_status')->nullable();
            $table->timestamps();
        });

        if (!Schema::hasColumn('tracer_alumnis', 'custom_answers')) {
            Schema::table('tracer_alumnis', function (Blueprint $table) {
                $table->json('custom_answers')->nullable()->after('f16_alasan_tidak_sesuai');
            });
        }

        // Seed default categories & questions automatically upon migration
        (new TracerKuisionerSeeder())->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('tracer_alumnis', 'custom_answers')) {
            Schema::table('tracer_alumnis', function (Blueprint $table) {
                $table->dropColumn('custom_answers');
            });
        }

        Schema::dropIfExists('tracer_questions');
        Schema::dropIfExists('tracer_categories');
    }
};
