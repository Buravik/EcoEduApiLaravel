<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $casts = [
        'date' => 'date',
    ];
    public function language() {
        return $this->belongsTo(Language::class);
    }
}
