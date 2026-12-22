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
        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->string('institution');
            $table->string('program')->nullable();
            $table->string('period', 100);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        DB::table('education')->insert([
            [
                'institution' => 'SMK Wikrama Bogor',
                'program' => 'Pengembangan Perangkat Lunak dan Gim (PPLG)',
                'period' => '2023–2026',
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'institution' => 'SMP Negeri 6 Kota Bogor',
                'program' => null,
                'period' => '2020–2023',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};
