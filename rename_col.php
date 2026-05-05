<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

Schema::table('restaurant_menus', function(Blueprint $table) {
    if (Schema::hasColumn('restaurant_menus', 'meal_time')) {
        $table->renameColumn('meal_time', 'category');
    }
});
echo "Done";
