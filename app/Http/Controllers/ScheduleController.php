<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        return view('admin.pages.schedule');
    }

    public function viewschedule()
    {
        $buses = Bus::all(); // Fetch all buses from the database
    
        return view('admin.pages.schedule', compact('buses'));
    }
    

    public function Request(Request $request)
    {
        // Get all buses from the database
        $buses = Bus::all();
    
        // Get the selected bus ID from the form submission
        $selectedBusId = $request->input('busSelect');
    
        // Determine the user's role (You need to replace 'userRole' with the actual logic to get the user's role)
        $userRole = Auth::user(); // Replace with your actual logic to determine user role
    
        // If a bus is selected, filter the schedules
        if ($selectedBusId) {
            $selectedBus = Bus::find($selectedBusId);
            $schedules = [$selectedBus];
        } else {
            // If no bus is selected, show all schedules
            $schedules = $buses;
        }
    
        // Determine the view based on the user's role
        $viewName = ($userRole === 'admin') ? 'admin.pages.schedule' : 'user.pages.schedule';
    
        return view($viewName, ['buses' => $buses, 'schedules' => $schedules]);
    }

    public function editSchedule($id)
{
    $bus = Bus::findOrFail($id);

    return view('admin.pages.edit-schedule', compact('bus'));
}


    public function updateSchedule(Request $request, $id)
    {
        $request->validate([
            'schedule' => 'required|string',
        ]);

        $bus = Bus::findOrFail($id);
        $bus->schedule = $request->input('schedule');
        $bus->save();

        return redirect()->route('admin.pages.schedule')->with('success', 'Bus schedule updated successfully');
    }
}
