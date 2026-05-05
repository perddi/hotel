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
        Schema::table('restaurant_menus', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_menus', 'item_type')) {
                $table->string('item_type')->default('makanan_berat')->after('meal_time');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_menus', function (Blueprint $table) {
            $table->dropColumn('item_type');
            $table->renameColumn('meal_time', 'category');
        });
    }
};
