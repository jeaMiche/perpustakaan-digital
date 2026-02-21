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
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('username', 50);
            $table->string('password', 255);
            $table->string('nama_lengkap', '100');
            $table->string('nis', '100');
            $table->string('kelas', '100');
            $table->text('alamat', '100');
            $table->enum('role', ['admin', 'siswa']);
            $table->enum('status', ['aktif', 'nonaktif']);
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
