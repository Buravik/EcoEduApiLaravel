<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    public function photo() {
        return $this->hasMany(Section::class, 'author_id');
    }
}
