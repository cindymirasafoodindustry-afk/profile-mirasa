<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('situs', 20);
            $table->string('pengunjung', 64);
            $table->unsignedInteger('jumlah_halaman')->default(0);
            $table->unique(['tanggal', 'situs', 'pengunjung']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
