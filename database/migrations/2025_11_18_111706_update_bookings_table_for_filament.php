<?php
// database/migrations/xxxx_xx_xx_xxxxxx_update_bookings_table_for_filament.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Hapus tabel bookings lama jika ada
        Schema::dropIfExists('bookings');
        
        // Buat tabel bookings baru dengan struktur yang lengkap
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_reference')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->string('nama_lengkap');
            $table->string('email');
            $table->string('nomor_telepon');
            $table->text('alamat_lengkap');
            $table->text('catatan_tambahan')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->integer('number_of_people')->default(2);
            $table->text('special_requests')->nullable();
            $table->decimal('total_amount', 10, 2);
            $table->string('payment_method');
            $table->string('status')->default('pending');
            $table->string('payment_status')->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
        
        // Kembalikan tabel bookings lama (opsional)
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email');
            $table->string('telepon');
            $table->string('alamat');
            $table->string('layanan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }
};