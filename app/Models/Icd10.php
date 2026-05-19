<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Icd10 extends Model

{

   protected $table = 'icd10_codes';
    protected $fillable = [
        'code',
        'description',
        'category',
        'chapter'
    ];
}
