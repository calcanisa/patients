<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Condition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ConditionController extends Controller
{
    public function index(Request $request)
    {
        $query = Condition::with('bodySystem');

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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'onset_date' => 'nullable|date',
            'status' => 'required|in:active,resolved,chronic',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $condition = Condition::create($validator->validated());

        return response()->json($condition->load('bodySystem'), 201);
    }

    public function show(Condition $condition)
    {
        return $condition->load('bodySystem', 'patient');
    }

    public function update(Request $request, Condition $condition)
    {
        $validator = Validator::make($request->all(), [
            'body_system_id' => 'sometimes|required|exists:body_systems,id',
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'onset_date' => 'nullable|date',
            'status' => 'sometimes|required|in:active,resolved,chronic',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $condition->update($validator->validated());

        return response()->json($condition->load('bodySystem'));
    }

    public function destroy(Condition $condition)
    {
        $condition->delete();

        return response()->json(['message' => 'Condition deleted successfully']);
    }
}
