<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MapDriverController extends Controller
{
    public function index()
    {
    
        // Pass the feedback data to the Blade view
        return view('driver.pages.map');
    }
}
