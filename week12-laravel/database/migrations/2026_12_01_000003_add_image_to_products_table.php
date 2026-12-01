<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * WEEK 12 - TASK 01: Add Image Field
 *
 * Kolom `image` menyimpan PATH file (contoh: products/abc123.jpg), bukan isi gambarnya.
 * Di Veloura kolom ini sudah ada sejak tabel products dibuat (Week 9), jadi migration
 * ini memeriksa dulu dengan Schema::hasColumn() agar aman dijalankan di database lama
 * maupun database baru.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('products', 'image')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            $table->string('image')->nullable()->after('stock');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'image')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};
