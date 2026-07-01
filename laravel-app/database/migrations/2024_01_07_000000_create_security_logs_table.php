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
        Schema::create('security_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('action');
            $table->text('description');
            $table->string('ip_address', 45);
            $table->text('user_agent');
            $table->enum('severity', ['info', 'warning', 'danger', 'critical'])->default('info');
            $table->string('module')->default('general');
            $table->boolean('detected_attack')->default(false);
            $table->timestamps();

            $table->index('user_id');
            $table->index('severity');
            $table->index('detected_attack');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('security_logs');
    }
};
