<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('framework_document_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('framework_document_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version_no');
            $table->jsonb('document_data')->nullable();
            $table->string('reason')->default('manual');
            $table->foreignId('saved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['framework_document_id', 'version_no'], 'document_version_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('framework_document_versions');
    }
};
