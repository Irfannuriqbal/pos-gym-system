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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nik', 16)->unique(); // Nomor Identitas Kependudukan
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->enum('membership_package', ['basic', 'standard', 'premium']);
            $table->integer('duration_months');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('signature_path')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamps();

            $table->index('nik');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
