<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class ReportController extends Controller
{
    public function index()
    {
        $report = Report::all();
    
    return view('admin.pages.report', compact('report'));
    }
}
