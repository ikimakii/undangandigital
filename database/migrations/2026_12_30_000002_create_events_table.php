<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('invitation_template_id')->constrained('invitation_templates')->restrictOnDelete();
            $table->string('event_type', 40)->index();
            $table->string('event_name');
            $table->string('organizer_name');
            $table->string('invitation_title');
            $table->string('slug')->unique();
            $table->dateTime('event_date')->index();
            $table->dateTime('event_end_date')->nullable();
            $table->string('location_name');
            $table->text('location_address');
            $table->string('google_maps_url', 1000)->nullable();
            $table->text('google_maps_embed')->nullable();
            $table->text('description')->nullable();
            $table->string('main_image')->nullable();
            $table->string('dress_code')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_phone', 40)->nullable();
            $table->text('opening_greeting')->nullable();
            $table->boolean('enable_palembang_adat')->default(false);
            $table->text('palembang_greeting')->nullable();
            $table->text('palembang_pantun')->nullable();
            $table->text('closing_greeting')->nullable();
            $table->json('rundown')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
