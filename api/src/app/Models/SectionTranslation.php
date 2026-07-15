<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SectionTranslation extends Model
{
    protected $fillable = ['locale','title'];
    public function  section()
    {
        return $this->belongsTo(Section::class);
    }
}
