<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('framework_relationships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_framework_id')->constrained('frameworks')->cascadeOnDelete();
            $table->foreignId('target_framework_id')->constrained('frameworks')->cascadeOnDelete();
            $table->string('relationship_type');
            $table->jsonb('mapping_rule')->nullable();
            $table->text('explanation')->nullable();
            $table->unsignedInteger('priority')->default(0);
            $table->timestamps();

            $table->unique(['source_framework_id', 'target_framework_id', 'relationship_type'], 'framework_relationship_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('framework_relationships');
    }
};
