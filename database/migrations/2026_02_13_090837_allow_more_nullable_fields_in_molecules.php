<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE molecules MODIFY smilesDisplacement TEXT NULL');
        DB::statement('ALTER TABLE molecules MODIFY jmeDisplacement TEXT NULL');
        DB::statement('ALTER TABLE molecules MODIFY smiles TEXT NULL');
        DB::statement('ALTER TABLE molecules MODIFY smilesNumeration TEXT NULL');
        DB::statement('ALTER TABLE molecules MODIFY jme TEXT NULL');
        DB::statement('ALTER TABLE molecules MODIFY jmeNumeration TEXT NULL');
        DB::statement('ALTER TABLE molecules MODIFY molecularFormula VARCHAR(255) NULL');
        DB::statement('ALTER TABLE molecules MODIFY molecularWeight DOUBLE NULL');
    }

    public function down() {}
};
