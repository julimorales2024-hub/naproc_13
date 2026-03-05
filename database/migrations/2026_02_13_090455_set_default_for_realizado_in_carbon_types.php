<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE carbonTypes MODIFY realizado TINYINT(1) DEFAULT 0');
    }

    public function down() {}
};
