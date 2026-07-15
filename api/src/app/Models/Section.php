<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    //
    protected $fillable = ['module'];

    public function children() {
        return $this->hasMany(Section::class, 'parent_id');
    }
    public function translations() {
        return $this->hasMany(SectionTranslation::class);
    }
}
