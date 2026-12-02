<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // dijalankan saat "php artisan migrate": membuat tabel tikets
    public function up(): void
    {
        Schema::create('tikets', function (Blueprint $table) {
            $table->id();
            $table->string('event');
            $table->string('nama');
            $table->string('tipe');
            $table->integer('harga');
            $table->integer('kuota');
            $table->text('benefit')->nullable();
            $table->timestamps();
        });
    }

    // dijalankan saat "php artisan migrate:rollback": menghapus tabel
    public function down(): void
    {
        Schema::dropIfExists('tikets');
    }
};
