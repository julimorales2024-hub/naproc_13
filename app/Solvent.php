<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Watson\Rememberable\Rememberable;

class Solvent extends Model
{
    use SoftDeletes, Rememberable;
    
    protected $table = 'solvents';
    
    public static function getSolventName($code) {
        $solvent = self::where('code', $code)->first();
        return $solvent ? $solvent->id : null;
    }
    
    public static function getSolventShifts($code) {
        $solvent = self::where('code', $code)->first();
        if (!$solvent) {
            return [];
        }
        return [];
    }
    
    public function getTranslatedNameAttribute() {
        return $this->name;
    }
}
