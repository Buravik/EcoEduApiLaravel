<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReserveTranslation extends Model
{
    //
    protected $fillable = ['reserve_id','locale','name', 'text'];
    public function reserve() {
        return $this->belongsTo(Reserve::class);
    }
}
