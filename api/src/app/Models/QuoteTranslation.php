<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteTranslation extends Model
{
    //
    protected $fillable = ['locale','quote'];
    public function quote() {
        return $this->belongsTo(Quote::class);
    }
}
