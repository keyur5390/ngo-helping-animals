<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'animal_id','doctor_id','entry_type','diagnosis','treatment','medications','tests_ordered','notes','status','vitals'
    ];

    protected $casts = [
        'medications' => 'array',
        'tests_ordered' => 'array',
        'vitals' => 'array',
        'treatment' => 'array'
    ];

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }
}