<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->text('alamat_lengkap')->after('special_requests');
            $table->string('nama_lengkap')->after('alamat_lengkap');
            $table->string('email')->after('nama_lengkap');
            $table->string('nomor_telepon')->after('email');
            $table->string('payment_method')->after('nomor_telepon');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'alamat_lengkap',
                'nama_lengkap',
                'email', 
                'nomor_telepon',
                'payment_method'
            ]);
        });
    }
};