<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class SectionTranslation extends Model
{
    use HasFactory;
    protected $fillable = ['locale','title'];
    public function  section()
    {
        return $this->belongsTo(Section::class);
    }
}
