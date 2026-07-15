<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = ['scientist_id'];
    public function scientist() {
        return $this->belongsTo(Scientist::class);
    }

    public function translations() {
        return $this->hasMany(QuoteTranslation::class);
    }
}
