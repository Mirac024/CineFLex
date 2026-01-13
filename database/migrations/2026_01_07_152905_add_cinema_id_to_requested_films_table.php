<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requested_films', function (Blueprint $table) {
            $table->unsignedBigInteger('cinema_id')->nullable()->after('user_id');

            $table->foreign('cinema_id')->references('id')->on('theaters')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('requested_films', function (Blueprint $table) {
            $table->dropForeign(['cinema_id']);
            $table->dropColumn('cinema_id');
        });
    }
};
