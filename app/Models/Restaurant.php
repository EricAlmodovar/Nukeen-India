<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = ['name', 'cuisine_type', 'description', 'address', 'phone', 'email', 'opening_hours'];
}
