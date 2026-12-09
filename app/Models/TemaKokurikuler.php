<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemaKokurikuler extends Model
{
    protected $guarded = [];
    protected $casts = ['is_aktif' => 'boolean'];
}
