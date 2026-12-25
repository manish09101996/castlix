<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category', 80);
                $table->string('featured_image')->nullable();
                $table->text('excerpt');
                $table->longText('content');
                $table->string('author_name', 120)->default('CASTLIX Editorial');
                $table->date('published_at')->nullable();
                $table->string('meta_title', 180)->nullable();
                $table->string('meta_description', 500)->nullable();
                $table->enum('status', ['draft', 'published'])->default('published');
                $table->timestamps();

                $table->index(['status', 'published_at']);
                $table->index(['category', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
