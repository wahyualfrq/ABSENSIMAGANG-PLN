<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique();
            $table->string('nim');
            $table->string('name');
            $table->string('gender')->nullable();
            $table->foreignId('university_id')->constrained('universities')->onDelete('cascade');
            $table->string('study_program');
            $table->string('phone');
            $table->foreignId('division_id')->constrained('divisions')->onDelete('cascade');
            $table->foreignId('location_id')->constrained('locations')->onDelete('cascade');
            $table->string('mentor_name');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['pending', 'active', 'finished', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
