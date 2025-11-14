<?php

namespace App\Http\Controllers;

use App\Models\Call;
use Illuminate\Http\Request;

class CallController extends Controller
{
    public function index()
    {
        return Call::orderBy('created_at','desc')->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'caller_name'=>'nullable|string',
            'caller_phone'=>'nullable|string',
            'location_lat'=>'nullable|numeric',
            'location_lng'=>'nullable|numeric',
            'animal_type'=>'nullable|string',
            'description'=>'nullable|string',
            'urgency'=>'nullable|in:low,medium,high,critical',
            'media'=>'nullable|array'
        ]);

        $call = Call::create($data);
        return response()->json($call,201);
    }

    public function show(Call $call)
    {
        return $call;
    }

    public function update(Request $request, Call $call)
    {
        $call->update($request->all());
        return response()->json($call);
    }

    public function destroy(Call $call)
    {
        $call->delete();
        return response()->noContent();
    }
}