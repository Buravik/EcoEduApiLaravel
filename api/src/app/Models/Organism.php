<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Criterion;
class Organism extends Model
{
    //
    protected $fillable = ['category_id', 'photo', 'criterion_id'];
    public function translations() {
        return $this->hasMany(OrganismTranslation::class);
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class); // Укажите правильный класс вашей модели Criterion
    }
}
