<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Services\SouthAfricanIdService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PatientController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Patient::class);

        return Patient::paginate(20);
    }

    public function store(Request $request, SouthAfricanIdService $idService)
    {
        $this->authorize('create', Patient::class);

        $validator = Validator::make($request->all(), [
            'national_id' => 'required|string|unique:patients',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'blood_type' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        $idDetails = $idService->parse($data['national_id']);

        $patient = Patient::create([
            ...$data,
            'date_of_birth' => $idDetails['date_of_birth'],
            'gender' => $idDetails['gender'],
        ]);

        return response()->json($patient, 201);
    }

    public function show(Patient $patient)
    {
        $this->authorize('view', $patient);

        return $patient->load('conditions.bodySystem');
    }

    public function update(Request $request, Patient $patient, SouthAfricanIdService $idService)
    {
        $this->authorize('update', $patient);

        $validator = Validator::make($request->all(), [
            'national_id' => 'sometimes|required|string|unique:patients,national_id,' . $patient->id,
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'blood_type' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        if (isset($data['national_id'])) {
            $idDetails = $idService->parse($data['national_id']);

            $data['date_of_birth'] = $idDetails['date_of_birth'];
            $data['gender'] = $idDetails['gender'];
        }

        $patient->update($data);

        return response()->json($patient);
    }

    public function destroy(Patient $patient)
    {
        $this->authorize('delete', $patient);

        $patient->delete();

        return response()->json(['message' => 'Patient deleted successfully']);
    }
}
