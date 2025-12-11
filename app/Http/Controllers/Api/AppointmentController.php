<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function index()
    {
        return response()->json(Appointment::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_name' => 'required|string',
            'doctor_name' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'reason' => 'nullable|string',
            'status' => ['required', Rule::in(['pendiente', 'realizada', 'cancelada'])],
        ]);

        $appointment = Appointment::create($validated);

        return response()->json($appointment, 201);
    }

    public function show($id)
    {
        $appointment = Appointment::find($id);
        if (!$appointment) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }
        return response()->json($appointment, 200);
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::find($id);
        if (!$appointment) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        $validated = $request->validate([
            'patient_name' => 'sometimes|required|string',
            'doctor_name' => 'sometimes|required|string',
            'date' => 'sometimes|required|date',
            'time' => 'sometimes|required',
            'reason' => 'nullable|string',
            'status' => ['sometimes','required', Rule::in(['pendiente', 'realizada', 'cancelada'])],
        ]);

        $appointment->update($validated);

        return response()->json($appointment, 200);
    }

    public function destroy($id)
    {
        $appointment = Appointment::find($id);
        if (!$appointment) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        $appointment->delete();
        return response()->json(['message' => 'Cita eliminada'], 200);
    }
}