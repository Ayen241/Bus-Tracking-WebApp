<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Feedback;
use Illuminate\Http\Request;

class ScheduleUserController extends Controller
{
//     public function index()
// {

//     // Pass the feedback data to the Blade view
//     return view('user.pages.schedule');
// }

public function index(Request $request)
{
    // Get all buses from the database
    $buses = Bus::all();

    // Get the selected bus ID from the form submission
    $selectedBusId = $request->input('busSelect');

    // If a bus is selected, filter the schedules
    if ($selectedBusId) {
        $selectedBus = Bus::find($selectedBusId);
        $schedules = [$selectedBus];
    } else {
        // If no bus is selected, show all schedules
        $schedules = $buses;
    }

    return view('user.pages.schedule', ['buses' => $buses, 'schedules' => $schedules]);
}
}