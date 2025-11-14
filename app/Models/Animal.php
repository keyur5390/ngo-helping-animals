<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = [
        'animal_id','source_call_id','owner_id','name','species','breed',
        'color','gender','age_category','weight','arrival_condition','photos','kennel_id','status','arrival_at'
    ];

    protected $casts = [
        'photos' => 'array',
        'arrival_at' => 'datetime'
    ];

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function kennel()
    {
        return $this->belongsTo(Kennel::class);
    }

    public function sourceCall()
    {
        return $this->belongsTo(Call::class, 'source_call_id');
    }
}