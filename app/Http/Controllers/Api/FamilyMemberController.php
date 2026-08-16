<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FamilyMemberController extends Controller
{
    public function index(Request $request)
    {
        $query = FamilyMember::query();

        if ($request->has('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        return $query->paginate(20);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'relationship' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'is_deceased' => 'boolean',
            'medical_notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $familyMember = FamilyMember::create($validator->validated());

        return response()->json($familyMember, 201);
    }

    public function show(FamilyMember $familyMember)
    {
        return $familyMember;
    }

    public function update(Request $request, FamilyMember $familyMember)
    {
        $validator = Validator::make($request->all(), [
            'relationship' => 'sometimes|required|string|max:255',
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'is_deceased' => 'boolean',
            'medical_notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $familyMember->update($validator->validated());

        return response()->json($familyMember);
    }

    public function destroy(FamilyMember $familyMember)
    {
        $familyMember->delete();

        return response()->json(['message' => 'Family member deleted successfully']);
    }
}
