<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasukPack extends Model
{
    protected $table = 'pasuk_packs';

    protected $fillable = ['pasuk_ref', 'clean_on', 'teacher_name', 'attempts', 'clean', 'parasha', 'stumble'];

    protected $casts = ['clean_on' => 'date', 'clean' => 'boolean'];
}
