<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Procedure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProcedureController extends Controller
{
    public function index(Request $request)
    {
        $query = Procedure::with(['bodySystem', 'condition', 'doctor']);

        if ($request->has('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        return $query->paginate(20);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'body_system_id' => 'required|exists:body_systems,id',
            'condition_id' => 'nullable|exists:conditions,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'procedure_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $procedure = Procedure::create($validator->validated());

        return response()->json($procedure->load(['bodySystem', 'condition', 'doctor']), 201);
    }

    public function show(Procedure $procedure)
    {
        return $procedure->load(['bodySystem', 'condition', 'doctor', 'patient']);
    }

    public function update(Request $request, Procedure $procedure)
    {
        $validator = Validator::make($request->all(), [
            'body_system_id' => 'sometimes|required|exists:body_systems,id',
            'condition_id' => 'nullable|exists:conditions,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'procedure_date' => 'sometimes|required|date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $procedure->update($validator->validated());

        return response()->json($procedure->load(['bodySystem', 'condition', 'doctor']));
    }

    public function destroy(Procedure $procedure)
    {
        $procedure->delete();

        return response()->json(['message' => 'Procedure deleted successfully']);
    }
}
