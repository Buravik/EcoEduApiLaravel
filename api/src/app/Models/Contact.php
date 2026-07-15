<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    //
    protected $fillable = ['phone', 'postindex', 'email', 'latitude', 'longitude', 'socials'];
    protected $casts = ['socials' => 'array', 'phone' => 'array'];
    public function translations() {
        return $this->hasMany(ContactTranslation::class);
    }
}
