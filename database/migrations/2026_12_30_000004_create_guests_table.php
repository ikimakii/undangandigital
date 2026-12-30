<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('whatsapp', 30)->nullable();
            $table->string('category', 60)->default('Umum');
            $table->string('address_or_institution')->nullable();
            $table->unsignedSmallInteger('allocated_pax')->default(2);
            $table->timestamps();

            $table->index(['event_id', 'category']);
            $table->index(['event_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
