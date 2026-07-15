<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    //
    protected $fillable = ['code', 'native_name','sort_order'];
    public function translations() {
        return $this->hasMany(LanguageTranslation::class);
    }
}
