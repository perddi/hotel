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
        Schema::table('restaurant_orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->after('guest_id');
            $table->string('order_code', 50)->nullable()->unique()->after('id');
            // guest_id can be nullable now since we prefer user_id
            $table->unsignedBigInteger('guest_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('guest_id')->nullable(false)->change();
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'order_code']);
        });
    }
};
