<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dispatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'call_id','ambulance_id','driver_name','status','dispatched_at','arrived_at'
    ];

    public function call()
    {
        return $this->belongsTo(\App\Models\Call::class);
    }
}