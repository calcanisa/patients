<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PhysicalMeasurement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PhysicalMeasurementController extends Controller
{
    public function index(Request $request)
    {
        $query = PhysicalMeasurement::query();

        if ($request->has('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        return $query->orderBy('recorded_at', 'desc')->paginate(20);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'height_cm' => 'nullable|numeric',
            'weight_kg' => 'nullable|numeric',
            'blood_pressure_systolic' => 'nullable|numeric',
            'blood_pressure_diastolic' => 'nullable|numeric',
            'heart_rate' => 'nullable|numeric',
            'recorded_at' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $measurement = PhysicalMeasurement::create($validator->validated());

        return response()->json($measurement, 201);
    }

    public function show(PhysicalMeasurement $physicalMeasurement)
    {
        return $physicalMeasurement;
    }

    public function update(Request $request, PhysicalMeasurement $physicalMeasurement)
    {
        $validator = Validator::make($request->all(), [
            'height_cm' => 'nullable|numeric',
            'weight_kg' => 'nullable|numeric',
            'blood_pressure_systolic' => 'nullable|numeric',
            'blood_pressure_diastolic' => 'nullable|numeric',
            'heart_rate' => 'nullable|numeric',
            'recorded_at' => 'sometimes|required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $physicalMeasurement->update($validator->validated());

        return response()->json($physicalMeasurement);
    }

    public function destroy(PhysicalMeasurement $physicalMeasurement)
    {
        $physicalMeasurement->delete();

        return response()->json(['message' => 'Measurement deleted successfully']);
    }
}
