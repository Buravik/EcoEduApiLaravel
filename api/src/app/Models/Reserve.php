<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserve extends Model
{
    //
    protected $fillable = ['photo', 'founded_year'];
    public function translations() {
        return $this->hasMany(ReserveTranslation::class);
    }
}
