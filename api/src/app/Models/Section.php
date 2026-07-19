<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Section extends Model
{
    //
    use HasFactory;
    protected $fillable = ['module'];

    public function children() {
        return $this->hasMany(Section::class, 'parent_id');
    }
    public function translations() {
        return $this->hasMany(SectionTranslation::class);
    }
}
