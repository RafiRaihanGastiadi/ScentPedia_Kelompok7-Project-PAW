<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            if (!Schema::hasColumn('brands', 'slug')) {
                $table->string('slug')->nullable()->after('name');
            }
            if (!Schema::hasColumn('brands', 'country')) {
                $table->string('country')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('brands', 'established_year')) {
                $table->integer('established_year')->nullable()->after('country');
            }
            if (!Schema::hasColumn('brands', 'brand_character')) {
                $table->string('brand_character')->nullable()->after('established_year');
            }
            if (!Schema::hasColumn('brands', 'short_description')) {
                $table->text('short_description')->nullable()->after('brand_character');
            }
            if (!Schema::hasColumn('brands', 'uniqueness_description')) {
                $table->text('uniqueness_description')->nullable()->after('short_description');
            }
            if (!Schema::hasColumn('brands', 'logo_path')) {
                $table->string('logo_path')->nullable()->after('uniqueness_description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $columns = ['slug', 'country', 'established_year', 'brand_character', 'short_description', 'uniqueness_description', 'logo_path'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('brands', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};