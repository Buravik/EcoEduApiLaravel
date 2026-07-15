<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryTranslation extends Model
{
    //
    protected $fillable = ['locale',''];
    public function gallery() {
        return $this->belongsTo(Gallery::class);
    }
}
