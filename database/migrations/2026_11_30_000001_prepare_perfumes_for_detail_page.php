<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perfumes', function (Blueprint $table) {
            $add = fn (string $col, callable $define) => Schema::hasColumn('perfumes', $col) || $define($table);

            $add('gender',        fn ($t) => $t->string('gender')->nullable());
            $add('concentration', fn ($t) => $t->string('concentration')->nullable());
            $add('launch_year',   fn ($t) => $t->unsignedSmallInteger('launch_year')->nullable());
            $add('perfumer',      fn ($t) => $t->string('perfumer')->nullable());
            $add('longevity',     fn ($t) => $t->string('longevity')->nullable());
            $add('sillage',       fn ($t) => $t->string('sillage')->nullable());
        });
    }

    public function down(): void
    {
        $drop = array_filter(
            ['gender', 'concentration', 'launch_year', 'perfumer', 'longevity', 'sillage'],
            fn ($c) => Schema::hasColumn('perfumes', $c)
        );
        if ($drop) {
            Schema::dropColumns('perfumes', $drop);
        }
    }
};
