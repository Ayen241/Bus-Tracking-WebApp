<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScheduleDriverController extends Controller
{
    public function index()
    {
    
        // Pass the feedback data to the Blade view
        return view('driver.pages.schedule');
    }
}
