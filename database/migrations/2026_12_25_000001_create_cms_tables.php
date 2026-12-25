<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        Schema::create('initiatives', function (Blueprint $table) {
            $table->id();
            $table->string('category', 50)->default('education');
            $table->string('category_label', 80);
            $table->string('location', 120);
            $table->string('title', 200);
            $table->string('impact', 200);
            $table->string('image', 255);
            $table->string('fit', 20)->default('center');
            $table->text('summary');
            $table->longText('details');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('dispatches', function (Blueprint $table) {
            $table->id();
            $table->string('category', 80)->default('Public Service');
            $table->string('date_label', 120);
            $table->string('read_time', 40)->default('3 min read');
            $table->string('title', 220);
            $table->string('image', 255);
            $table->string('fit', 20)->default('center');
            $table->text('excerpt');
            $table->longText('body');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('awards', function (Blueprint $table) {
            $table->id();
            $table->string('category', 80);
            $table->string('year_label', 40);
            $table->string('title', 220);
            $table->string('issuer', 200);
            $table->string('image', 255);
            $table->text('citation');
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('category', 50)->default('executive');
            $table->string('category_label', 80);
            $table->string('location', 120);
            $table->string('title', 200);
            $table->text('caption');
            $table->string('image', 255);
            $table->string('fit', 20)->default('top');
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 255);
            $table->string('organization', 150)->nullable();
            $table->string('category', 80)->default('General Inquiry');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('awards');
        Schema::dropIfExists('dispatches');
        Schema::dropIfExists('initiatives');
        Schema::dropIfExists('site_settings');
    }
};
