<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->constrained('participants')->onDelete('cascade');
            $table->date('attendance_date');
            $table->enum('type', ['hadir', 'wfh']);
            $table->time('check_in_time');
            $table->time('check_out_time')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('photo_path');
            $table->string('guest_card_number')->nullable();
            $table->text('daily_activity')->nullable();
            $table->string('activity_attachment_path')->nullable();
            $table->boolean('is_late')->default(false);
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->float('similarity_score')->nullable();
            $table->string('api_request_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['participant_id', 'attendance_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
