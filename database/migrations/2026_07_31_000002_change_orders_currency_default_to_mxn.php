<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * La migración original de `orders` ya se ejecutó con default 'USD', así que
     * editarla solo afecta instalaciones nuevas. Esta migración actualiza las
     * bases de datos existentes.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('currency')->default('MXN')->change();
        });

        DB::table('orders')->where('currency', 'USD')->update(['currency' => 'MXN']);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('currency')->default('USD')->change();
        });
    }
};
