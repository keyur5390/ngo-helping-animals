<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kennel extends Model
{
    use HasFactory;

    protected $fillable = [
        'kennel_code','species_type','capacity','current_occupancy','location','size','features','status'
    ];

    protected $casts = [
        'features' => 'array'
    ];
}