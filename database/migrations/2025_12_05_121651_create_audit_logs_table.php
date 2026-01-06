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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('entity');
            $table->dateTime('executed_at')->useCurrent();
            $table->integer('affected_id');
            $table->foreignIdFor(App\Models\User::class, 'executed_by');
            $table->string('action_type');
            $table->jsonb('old_data')->nullable();
            $table->jsonb('new_data');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
