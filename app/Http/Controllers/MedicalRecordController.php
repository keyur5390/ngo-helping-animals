<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function index(Animal $animal)
    {
        return $animal->medicalRecords()->orderBy('created_at','desc')->get();
    }

    public function store(Request $request, Animal $animal)
    {
        $data = $request->validate([
            'doctor_id'=>'nullable|exists:users,id',
            'entry_type'=>'nullable|string',
            'diagnosis'=>'nullable|string',
            'treatment'=>'nullable|array',
            'medications'=>'nullable|array',
            'tests_ordered'=>'nullable|array',
            'notes'=>'nullable|string',
            'status'=>'nullable|in:critical,stable,recovering,ready_for_release,deceased',
            'vitals'=>'nullable|array'
        ]);

        $data['animal_id'] = $animal->id;
        $record = MedicalRecord::create($data);

        // Optionally update animal status
        if (!empty($data['status'])) {
            $animal->update(['status' => 'under_treatment']);
            if ($data['status'] === 'ready_for_release') {
                $animal->update(['status' => 'ready_for_release']);
            }
            if ($data['status'] === 'deceased') {
                $animal->update(['status' => 'deceased']);
            }
        }

        return response()->json($record,201);
    }
}