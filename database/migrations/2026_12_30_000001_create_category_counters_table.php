<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('category_counters')) {
            Schema::create('category_counters', function (Blueprint $table) {
                $table->id();
                $table->string('category', 30)->unique();
                $table->string('prefix', 5);
                $table->unsignedBigInteger('last_number')->default(0);
                $table->timestamps();
            });
        }

        $now = now();
        DB::table('category_counters')->insertOrIgnore([
            [
                'category' => 'mahasiswa',
                'prefix' => 'M',
                'last_number' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category' => 'dosen',
                'prefix' => 'D',
                'last_number' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category' => 'staf',
                'prefix' => 'S',
                'last_number' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_counters');
    }
};
