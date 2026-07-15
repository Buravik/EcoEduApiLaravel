<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScientistTranslation extends Model
{
    //
    protected $fillable = ['locale','name','degree','about'];
    public function scientist() {
        return $this->belongsTo(Scientist::class);
    }
}
