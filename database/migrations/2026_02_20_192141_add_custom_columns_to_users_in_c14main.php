<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'login')) {
                $table->string('login')->nullable()->after('id');
            }
            if (!Schema::hasColumn('users', 'university')) {
                $table->string('university')->nullable()->after('password');
            }
            if (!Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable()->after('university');
            }
            if (!Schema::hasColumn('users', 'country')) {
                $table->string('country')->nullable()->after('city');
            }
            if (!Schema::hasColumn('users', 'is_admin')) {
                $table->boolean('is_admin')->default(false)->after('country');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['login', 'university', 'city', 'country', 'is_admin']);
        });
    }
};
