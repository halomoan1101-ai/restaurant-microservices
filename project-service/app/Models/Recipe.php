<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [

        'menu_id',

        'bahan',

        'takaran',

        'cara_masak'

    ];
}