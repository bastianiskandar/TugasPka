<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('careers', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Nama Pekerjaan
        $table->text('description');
        // Vektor bobot karir (disimpan sebagai JSON atau kolom terpisah)
        // Contoh: tech_score, art_score, social_score, data_score, biz_score
        $table->json('vector_scores'); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
