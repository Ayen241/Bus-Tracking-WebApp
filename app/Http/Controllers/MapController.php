<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Feedback;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index()
{

    // Pass the feedback data to the Blade view
    return view('user.pages.map');
}


    public function track()
    {
        $buses = Bus::all();

        return view('user.pages.map', ['buses' => $buses]);
    }
}