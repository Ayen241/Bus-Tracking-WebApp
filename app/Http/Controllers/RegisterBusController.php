<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterBusController extends Controller
{
    public function index()
    {
        return view('driver.pages.registerbus');
    }
}
