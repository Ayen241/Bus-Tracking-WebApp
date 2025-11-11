<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;


class ReportDriverController extends Controller
{
    public function index()
    {
        $reports = Report::all();
    
    return view('driver.pages.report', compact('reports'));
    }
}
