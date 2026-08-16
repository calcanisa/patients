<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Encounter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EncounterController extends Controller
{
    public function index(Request $request)
    {
        $query = Encounter::with('doctor');

        if ($request->has('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        return $query->orderBy('visit_date', 'desc')->paginate(20);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'visit_date' => 'required|date',
            'reason' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $encounter = Encounter::create($validator->validated());

        return response()->json($encounter->load('doctor'), 201);
    }

    public function show(Encounter $encounter)
    {
        return $encounter->load(['doctor', 'patient']);
    }

    public function update(Request $request, Encounter $encounter)
    {
        $validator = Validator::make($request->all(), [
            'doctor_id' => 'sometimes|required|exists:doctors,id',
            'visit_date' => 'sometimes|required|date',
            'reason' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $encounter->update($validator->validated());

        return response()->json($encounter->load('doctor'));
    }

    public function destroy(Encounter $encounter)
    {
        $encounter->delete();

        return response()->json(['message' => 'Encounter deleted successfully']);
    }
}
