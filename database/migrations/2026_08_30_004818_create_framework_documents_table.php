<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('framework_documents', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('framework_id')->constrained()->restrictOnDelete();
            $table->foreignId('framework_version_id')->constrained()->restrictOnDelete();
            $table->foreignId('source_template_id')->nullable()->constrained('framework_templates')->nullOnDelete();
            $table->string('title');
            $table->text('purpose')->nullable();
            $table->string('period_label')->nullable();
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->string('status')->default('draft');
            $table->jsonb('document_data')->nullable();
            $table->jsonb('calculated_data')->nullable();
            $table->jsonb('tags')->nullable();
            $table->text('notes')->nullable();
            $table->text('key_insights')->nullable();
            $table->text('decisions')->nullable();
            $table->text('next_actions')->nullable();
            $table->foreignId('context_snapshot_id')->nullable()->constrained('business_context_snapshots')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('business_id');
            $table->index('framework_id');
            $table->index('status');
            $table->index('updated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('framework_documents');
    }
};
