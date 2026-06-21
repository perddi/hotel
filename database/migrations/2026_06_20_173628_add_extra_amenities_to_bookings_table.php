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
        Schema::table('bookings', function (Blueprint $table) {
            $table->integer('extra_beds')->default(0)->after('guests_count');
            $table->integer('extra_pillows')->default(0)->after('extra_beds');
            $table->integer('extra_bolsters')->default(0)->after('extra_pillows');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['extra_beds', 'extra_pillows', 'extra_bolsters']);
        });
    }
};
