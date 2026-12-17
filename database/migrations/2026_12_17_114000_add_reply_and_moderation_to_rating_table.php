<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rating', function (Blueprint $table) {
            if (! Schema::hasColumn('rating', 'admin_reply')) {
                $table->text('admin_reply')->nullable()->after('ulasan');
            }
            if (! Schema::hasColumn('rating', 'replied_by')) {
                $table->foreignId('replied_by')->nullable()->after('admin_reply')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('rating', 'replied_at')) {
                $table->timestamp('replied_at')->nullable()->after('replied_by');
            }
            if (! Schema::hasColumn('rating', 'is_published')) {
                $table->boolean('is_published')->default(true)->after('replied_at');
            }
            if (! Schema::hasColumn('rating', 'ip_address')) {
                $table->string('ip_address', 45)->nullable()->after('is_published');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rating', function (Blueprint $table) {
            if (Schema::hasColumn('rating', 'replied_by')) {
                $table->dropConstrainedForeignId('replied_by');
            }
            foreach (['admin_reply', 'replied_at', 'is_published', 'ip_address'] as $col) {
                if (Schema::hasColumn('rating', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
