<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoTranslation extends Model
{
    //
    protected $fillable = ['locale','caption'];
    public function photo() {
        return $this->belongsTo(Photo::class);
    }
}
