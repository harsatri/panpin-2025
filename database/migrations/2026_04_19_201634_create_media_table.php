<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();

            // Polymorphic relationship
            $table->morphs('mediable');  // mediable_id & mediable_type

            // File identification
            $table->string('collection')->default('default');  // service_gallery, transaction_progress, invoice_pdf, finance_export, brand_logo
            $table->string('filename')->unique();  // UUID-based unique filename
            $table->string('original_name');  // User's original filename
            $table->string('mime_type');  // image/jpeg, application/pdf, etc.
            $table->unsignedBigInteger('size');  // File size in bytes

            // Storage metadata
            $table->string('disk')->default('private');  // public or private
            $table->string('path');  // Relative path in storage
            $table->string('visibility')->default('private');  // public or private per file
            $table->string('checksum')->nullable()->unique();  // MD5/SHA256 for integrity

            // Audit trail
            $table->unsignedBigInteger('uploaded_by')->nullable();  // User who uploaded
            $table->timestamp('uploaded_at')->useCurrent();  // Upload timestamp

            // Soft delete for audit
            $table->softDeletes();
            $table->timestamps();

            // Indexes for performance
            $table->index(['mediable_id', 'mediable_type']);
            $table->index('collection');
            $table->index('uploaded_by');
            $table->index('created_at');

            // Foreign key for uploaded_by
            $table->foreign('uploaded_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
