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
        Schema::table('current_locations', function (Blueprint $table) {
            $table->foreignId('nearest_ap_id')->nullable()->constrained('access_points')->nullOnDelete();
            $table->integer('nearest_rssi')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('current_locations', function (Blueprint $table) {
            $table->dropForeign(['nearest_ap_id']);
            $table->dropColumn(['nearest_ap_id', 'nearest_rssi']);
        });
    }
};
