<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
        ]);

        // Prevent double-booking
        $exists = Appointment::where('service_id', $validated['service_id'])
            ->where('date', $validated['date'])
            ->where('time', $validated['time'])
            ->where('status', '!=', 'rejected')
            ->exists();

        if ($exists) {
            return back()->with('error', 'This time is already booked!');
        }

        Appointment::create([
            'user_id' => auth()->id() ?? 1,
            'service_id' => $validated['service_id'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Appointment booked! Waiting for confirmation.');
    }
}
