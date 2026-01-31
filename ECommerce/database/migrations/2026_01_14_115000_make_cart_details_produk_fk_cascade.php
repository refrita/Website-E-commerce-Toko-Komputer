<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cart_details', function (Blueprint $table) {
            // Attempt to drop existing foreign key (ignore if it doesn't exist)
            try {
                $table->dropForeign(['produk_id']);
            } catch (\Exception $e) {
                // ignore: foreign may not exist or already dropped
            }

            // Recreate FK with cascade
            $table->foreign('produk_id')->references('id')->on('produks')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('cart_details', function (Blueprint $table) {
            try {
                $table->dropForeign(['produk_id']);
            } catch (\Exception $e) {
                // ignore
            }
            $table->foreign('produk_id')->references('id')->on('produks');
        });
    }
};