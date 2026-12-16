<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audition_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('casting_call_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('applicant_name');
            $table->unsignedInteger('age');
            $table->string('city');
            $table->string('phone', 30);
            $table->string('email');
            $table->string('portfolio_link')->nullable();
            $table->string('audition_video_url')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'shortlisted', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audition_applications');
    }
};
