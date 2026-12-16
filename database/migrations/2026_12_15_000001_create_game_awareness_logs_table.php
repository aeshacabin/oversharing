<?php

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
        Schema::create('game_awareness_logs', function (Blueprint $table) {
            $table->id();
            $table->string('session_token', 64)->nullable()->index();
            $table->string('category', 30);
            $table->string('name', 150);
            $table->string('jurusan', 150)->nullable();
            $table->string('program_studi', 150)->nullable();
            $table->unsignedSmallInteger('stage1_score')->default(0);
            $table->unsignedSmallInteger('stage2_score')->default(0);
            $table->unsignedSmallInteger('stage3_score')->default(0);
            $table->unsignedSmallInteger('stage4_score')->default(0);
            $table->unsignedSmallInteger('total_score')->default(0);
            $table->decimal('average_score', 5, 2)->default(0);
            $table->unsignedTinyInteger('completed_stages')->default(0);
            $table->boolean('is_aware')->default(false);
            $table->string('awareness_category', 60)->default('Belum Selesai');
            $table->string('awareness_level', 80)->nullable();
            $table->json('stage_details')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_awareness_logs');
    }
};
