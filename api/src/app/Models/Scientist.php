<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scientist extends Model
{
    //
    protected $fillable = ['photo', 'is_active'];
    public function translations() {
        return $this->hasMany(ScientistTranslation::class);
    }
}
