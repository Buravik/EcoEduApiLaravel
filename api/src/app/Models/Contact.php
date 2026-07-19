<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Contact extends Model
{
    //
    use HasFactory;
    protected $fillable = ['phone', 'postindex', 'email', 'latitude', 'longitude', 'socials'];
    protected $casts = ['socials' => 'array', 'phone' => 'array'];
    public function translations() {
        return $this->hasMany(ContactTranslation::class);
    }
}
