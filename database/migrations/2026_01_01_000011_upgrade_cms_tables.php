<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('site_settings', 'label')) {
                $table->string('label')->nullable()->after('key');
            }
            if (! Schema::hasColumn('site_settings', 'type')) {
                $table->string('type', 30)->default('text')->after('label');
            }
            $table->longText('value')->nullable()->change();
        });

        if (! Schema::hasTable('pages')) {
            Schema::create('pages', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('eyebrow_text')->nullable();
                $table->string('page_title');
                $table->text('subtitle')->nullable();
                $table->string('hero_image')->nullable();
                $table->string('section_1_title')->nullable();
                $table->longText('section_1_body')->nullable();
                $table->string('section_1_image')->nullable();
                $table->string('section_2_title')->nullable();
                $table->longText('section_2_body')->nullable();
                $table->json('extra_blocks')->nullable();
                $table->string('meta_title')->nullable();
                $table->string('meta_description', 500)->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('team_members')) {
            Schema::create('team_members', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('designation');
                $table->string('city')->nullable();
                $table->text('bio')->nullable();
                $table->string('photo')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        Schema::table('enquiries', function (Blueprint $table) {
            if (! Schema::hasColumn('enquiries', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('status');
            }
        });

        // Convert faqs.category to string so 'talent_models' works cleanly across MySQL, MariaDB, and SQLite
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE faqs MODIFY COLUMN category VARCHAR(50) NOT NULL DEFAULT 'talent_models'");
        } else {
            Schema::table('faqs', function (Blueprint $table) {
                $table->string('category', 50)->default('talent_models')->change();
            });
        }

        DB::table('faqs')->where('category', 'talent')->update(['category' => 'talent_models']);
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('pages');

        Schema::table('enquiries', function (Blueprint $table) {
            if (Schema::hasColumn('enquiries', 'admin_notes')) {
                $table->dropColumn('admin_notes');
            }
        });

        Schema::table('site_settings', function (Blueprint $table) {
            $cols = array_filter(['label', 'type'], fn ($col) => Schema::hasColumn('site_settings', $col));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
