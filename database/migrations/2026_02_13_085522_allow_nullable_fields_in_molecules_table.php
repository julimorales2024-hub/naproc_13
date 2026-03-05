<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE molecules MODIFY semiSystematicName VARCHAR(255) NULL');
        DB::statement('ALTER TABLE molecules MODIFY family VARCHAR(255) NULL');
        DB::statement('ALTER TABLE molecules MODIFY subFamily VARCHAR(255) NULL');
        DB::statement('ALTER TABLE molecules MODIFY subSubFamily VARCHAR(255) NULL');
        DB::statement('ALTER TABLE molecules MODIFY solvent VARCHAR(255) NULL');
        DB::statement('ALTER TABLE molecules MODIFY publicCom TEXT NULL');
        DB::statement('ALTER TABLE molecules MODIFY privateCom TEXT NULL');
    }

    public function down() {}
};
