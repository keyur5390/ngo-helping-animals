<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Call extends Model
{
    use HasFactory;

    protected $fillable = [
        'caller_name','caller_phone','location_lat','location_lng',
        'animal_type','description','urgency','status','media'
    ];

    protected $casts = [
        'media' => 'array'
    ];
}