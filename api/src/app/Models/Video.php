<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    //
    protected $fillable = ['section_id', 'title', 'thumbnail', 'url'];
    public function section() {
        return $this->belongsTo(Section::class);
    }

    public function language() {
        return $this->belongsTo(Language::class);
    }
}
