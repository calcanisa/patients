<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MedicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Medication::with(['condition', 'doctor']);

        if ($request->has('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        return $query->paginate(20);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'condition_id' => 'nullable|exists:conditions,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'name' => 'required|string|max:255',
            'dosage' => 'nullable|string|max:255',
            'frequency' => 'nullable|string|max:255',
            'status' => 'required|in:current,past',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $medication = Medication::create($validator->validated());

        return response()->json($medication->load(['condition', 'doctor']), 201);
    }

    public function show(Medication $medication)
    {
        return $medication->load(['condition', 'doctor', 'patient']);
    }

    public function update(Request $request, Medication $medication)
    {
        $validator = Validator::make($request->all(), [
            'condition_id' => 'nullable|exists:conditions,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'name' => 'sometimes|required|string|max:255',
            'dosage' => 'nullable|string|max:255',
            'frequency' => 'nullable|string|max:255',
            'status' => 'sometimes|required|in:current,past',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $medication->update($validator->validated());

        return response()->json($medication->load(['condition', 'doctor']));
    }

    public function destroy(Medication $medication)
    {
        $medication->delete();

        return response()->json(['message' => 'Medication deleted successfully']);
    }
}
