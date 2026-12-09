<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KegiatanKokurikuler extends Model
{
    protected $guarded = [];
    public function tema() { return $this->belongsTo(TemaKokurikuler::class, 'tema_kokurikuler_id'); }
}
