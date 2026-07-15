<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    //
    //protected $fillable = ['', ''];
    public function translations() {
        return $this->hasMany(PhotoTranslation::class);
    }

    public function author() {
        return $this->belongsTo(Author::class);
    }
}

