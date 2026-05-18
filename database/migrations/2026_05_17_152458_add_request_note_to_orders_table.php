<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'request_note')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->text('request_note')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'request_note')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('request_note');
            });
        }
    }
};