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
        Schema::create('profile_settings', function (Blueprint $table) {
            $table->id();
            $table->text('about_text')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('instagram_handle', 30)->nullable();
            $table->string('whatsapp_number', 40)->nullable();
            $table->timestamps();
        });

        DB::table('profile_settings')->insert([
            'id' => 1,
            'about_text' => 'Saya merupakan lulusan SMK Wikrama Bogor jurusan Pengembangan Perangkat Lunak dan Gim (PPLG) yang memiliki ketertarikan dalam bidang teknologi dan Food & Beverage (F&B). Memiliki kemampuan dasar dalam pengembangan website serta ketertarikan untuk mempelajari dunia pelayanan dan operasional F&B. Saya adalah pribadi yang teliti, disiplin, adaptif, bertanggung jawab, dan memiliki kemauan belajar yang tinggi. Saya siap mengembangkan kemampuan, memperoleh pengalaman baru, serta memberikan kontribusi positif di lingkungan kerja.',
            'contact_email' => 'fernandaziyad382@gmail.com',
            'instagram_handle' => 'frnziyad_',
            'whatsapp_number' => '+62 831-6311-4474',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_settings');
    }
};
