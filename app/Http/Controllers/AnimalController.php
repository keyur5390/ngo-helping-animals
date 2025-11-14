<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AnimalController extends Controller
{
    public function index()
    {
        return Animal::with('kennel')->orderBy('arrival_at','desc')->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'source_call_id'=>'nullable|exists:calls,id',
            'owner_id'=>'nullable|integer',
            'name'=>'nullable|string',
            'species'=>'required|string',
            'breed'=>'nullable|string',
            'color'=>'nullable|string',
            'gender'=>'nullable|string',
            'age_category'=>'nullable|string',
            'weight'=>'nullable|string',
            'arrival_condition'=>'nullable|string',
            'photos'=>'nullable|array',
            'kennel_id'=>'nullable|exists:kennels,id'
        ]);

        // generate unique animal id
        $data['animal_id'] = 'AN-' . strtoupper(Str::random(8));
        $data['arrival_at'] = now();

        $animal = Animal::create($data);
        return response()->json($animal,201);
    }

    public function show(Animal $animal)
    {
        return $animal->load('medicalRecords','kennel','sourceCall');
    }

    public function update(Request $request, Animal $animal)
    {
        $animal->update($request->all());
        return response()->json($animal);
    }

    public function destroy(Animal $animal)
    {
        $animal->delete();
        return response()->noContent();
    }
}