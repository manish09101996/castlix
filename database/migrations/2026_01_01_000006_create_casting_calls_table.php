<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('casting_calls', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category'); // Film, Web Series, TVC/Ad, Print Shoot, Music Video
            $table->foreignId('city_id')->constrained()->onDelete('restrict');
            $table->string('age_range');
            $table->string('gender_requirement');
            $table->longText('description');
            $table->text('requirements');
            $table->date('audition_deadline');
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->string('banner_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('casting_calls');
    }
};
