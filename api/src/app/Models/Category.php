<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    protected $fillable = ['section_id', 'photo'];
    public function translations() {
        return $this->hasMany(CategoryTranslation::class);
    }
}
