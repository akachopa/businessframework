<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('industry_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('legal_name')->nullable();
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->string('business_type')->nullable();
            $table->string('business_stage')->nullable();
            $table->unsignedSmallInteger('founded_year')->nullable();
            $table->string('employee_range')->nullable();
            $table->string('primary_location')->nullable();
            $table->string('website')->nullable();
            $table->string('logo_path')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['owner_id', 'slug']);
            $table->index('owner_id');
            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
