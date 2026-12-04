<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            if (! Schema::hasColumn('reviews', 'status')) {
                $table->string('status', 20)->default('approved')->after('comment');
            }
            if (! Schema::hasColumn('reviews', 'moderation_note')) {
                $table->string('moderation_note')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $cols = array_filter(['status', 'moderation_note'], fn ($c) => Schema::hasColumn('reviews', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};