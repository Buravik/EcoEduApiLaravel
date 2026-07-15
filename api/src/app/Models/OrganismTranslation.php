<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganismTranslation extends Model
{
    //
    protected $fillable = ['organism_id','locale','name'];
    public function organism() {
        return $this->belongsTo(Organism::class);
    }
}
