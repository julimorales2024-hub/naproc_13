<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('bibliographies', 'doi')) {
            Schema::table('bibliographies', function (Blueprint $table) {
                $table->string('doi')->nullable()->after('page');
            });
        }
    }

    public function down()
    {
        Schema::table('bibliographies', function (Blueprint $table) {
            $table->dropColumn('doi');
        });
    }
};
