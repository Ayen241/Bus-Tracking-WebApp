<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $userType = Auth()->user()->usertype;

            if ($userType == 'admin') {
                return view('admin.adminhome');
            } elseif ($userType == 'user') {
                return view('user.userhome');
            } elseif ($userType == 'driver') {
                return view('driver.driverhome');
            }
        }
    }

    public function post()
    {
        return view('admin.post');
    }
}
