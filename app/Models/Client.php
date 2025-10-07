<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'date_of_birth',
        'ndis_number',
        'status',
    ];
}
