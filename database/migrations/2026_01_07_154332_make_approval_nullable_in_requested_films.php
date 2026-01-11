<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requested_films', function (Blueprint $table) {
            $table->tinyInteger('approval')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('requested_films', function (Blueprint $table) {
            $table->tinyInteger('approval')->nullable(false)->change();
        });
    }
};
