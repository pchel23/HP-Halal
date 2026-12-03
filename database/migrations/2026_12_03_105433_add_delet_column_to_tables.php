<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['categories', 'points', 'addons', 'products', 'orders', 'carts', 'reviews'];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'delet')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->tinyInteger('delet')->default(0);
                });
            }
        }
    }

    public function down(): void
    {
        $tables = ['categories', 'points', 'addons', 'products', 'users', 'orders', 'carts', 'reviews'];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'delet')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('delet');
                });
            }
        }
    }
};
