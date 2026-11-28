<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel posts beserta kolom dan tipe datanya.
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->timestamps();
        });
    }

    // Menghapus tabel posts saat migration dibatalkan.
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
