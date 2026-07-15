<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LanguageTranslation extends Model
{
    //
    protected $fillable = ['locale','name'];
    public function language() {
        return $this->belongsTo(Language::class);
    }
}
