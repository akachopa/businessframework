<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('framework_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('framework_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sector_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->jsonb('template_data');
            $table->string('visibility')->default('public');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index('framework_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('framework_templates');
    }
};
