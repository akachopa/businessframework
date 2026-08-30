<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('framework_document_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_document_id')->constrained('framework_documents')->cascadeOnDelete();
            $table->foreignId('target_document_id')->constrained('framework_documents')->cascadeOnDelete();
            $table->string('link_type');
            $table->jsonb('mapping_data')->nullable();
            $table->string('mapping_version')->nullable();
            $table->timestamp('imported_at')->nullable();
            $table->timestamps();

            $table->index(['source_document_id', 'target_document_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('framework_document_links');
    }
};
