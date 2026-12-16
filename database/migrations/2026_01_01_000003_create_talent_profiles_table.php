<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('talent_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('full_name');
            $table->string('slug')->unique();
            $table->enum('gender', ['male', 'female', 'other']);
            $table->enum('category', ['male_actor', 'female_actor', 'male_model', 'female_model', 'child_artist']);
            $table->unsignedInteger('age');
            $table->foreignId('city_id')->constrained()->onDelete('restrict');
            $table->string('height', 50)->nullable();
            $table->json('languages')->nullable();
            $table->json('skills')->nullable();
            $table->text('bio')->nullable();
            $table->string('showreel_url')->nullable();
            $table->string('cover_photo')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->timestamps();

            $table->index(['category', 'is_published']);
            $table->index(['age', 'city_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('talent_profiles');
    }
};
