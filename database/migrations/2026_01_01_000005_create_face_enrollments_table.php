<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('face_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->unique()->constrained('participants')->onDelete('cascade');
            $table->string('face_photo_path');
            $table->enum('status', ['registered', 'face_uploaded', 'verified', 'rejected'])->default('face_uploaded');
            $table->string('external_reference_id')->nullable();
            $table->timestamp('last_verification_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('face_enrollments');
    }
};
