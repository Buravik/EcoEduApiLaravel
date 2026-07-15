<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CriterionTranslation extends Model
{
    //
    protected $fillable = ['locale','name'];
    public function criterion() {
        return $this->belongsTo(Criterion::class);
    }
}
