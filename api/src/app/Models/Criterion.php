<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    //
    protected $fillable = ['code'];
    public function translations() {
        return $this->hasMany(CriterionTranslation::class);
    }
}
