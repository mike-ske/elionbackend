<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('uploads', function (Blueprint $table): void {
            if (!Schema::hasColumn('uploads', 'category')) {
                $table->string('category')->nullable()->after('type');
            }
            if (!Schema::hasColumn('uploads', 'path')) {
                $table->string('path')->nullable()->after('public_id');
            }
            if (!Schema::hasColumn('uploads', 'mime_type')) {
                $table->string('mime_type')->nullable()->after('url');
            }
            if (!Schema::hasColumn('uploads', 'size')) {
                $table->unsignedBigInteger('size')->nullable()->after('mime_type');
            }
            if (!Schema::hasColumn('uploads', 'reviewed_by')) {
                $table->unsignedBigInteger('reviewed_by')->nullable()->after('status');
            }
            if (!Schema::hasColumn('uploads', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
            if (!Schema::hasColumn('uploads', 'review_notes')) {
                $table->text('review_notes')->nullable()->after('reviewed_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('uploads', function (Blueprint $table): void {
            foreach (['review_notes', 'reviewed_at', 'reviewed_by', 'size', 'mime_type', 'path', 'category'] as $column) {
                if (Schema::hasColumn('uploads', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

