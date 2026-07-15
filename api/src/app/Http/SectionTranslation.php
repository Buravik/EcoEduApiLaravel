<?php

namespace app\Http;

use App\Models\Section;
use Illuminate\Database\Eloquent\Model;

class SectionTranslation extends Model
{
    //
    protected $fillable = ['locale','title','text'];
    public function section() {
        return $this->belongsTo(Section::class);
    }
}
