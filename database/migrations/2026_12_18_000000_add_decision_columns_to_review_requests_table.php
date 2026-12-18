<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * FR5: columns that record the administrator's decision.
 *
 * Each column is only added if it does not exist yet, so this is safe even if the
 * FR2 migration (which creates review_requests) already includes some of them.
 * Rename this file's timestamp if needed so it runs AFTER the FR2 create-table migration.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('review_requests')) {
            throw new RuntimeException(
                'The review_requests table does not exist yet. Merge the FR2 migration first, then run php artisan migrate again.'
            );
        }

        Schema::table('review_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('review_requests', 'admin_id')) {
                $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('review_requests', 'decision_remarks')) {
                $table->text('decision_remarks')->nullable();
            }
            if (! Schema::hasColumn('review_requests', 'decided_at')) {
                $table->timestamp('decided_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('review_requests')) {
            return;
        }

        Schema::table('review_requests', function (Blueprint $table) {
            if (Schema::hasColumn('review_requests', 'admin_id')) {
                $table->dropConstrainedForeignId('admin_id');
            }
            if (Schema::hasColumn('review_requests', 'decision_remarks')) {
                $table->dropColumn('decision_remarks');
            }
            if (Schema::hasColumn('review_requests', 'decided_at')) {
                $table->dropColumn('decided_at');
            }
        });
    }
};
