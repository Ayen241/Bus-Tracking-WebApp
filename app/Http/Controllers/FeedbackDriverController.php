<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackDriverController extends Controller
{
    public function index()
{
    $feedbacks = Feedback::all();

    // Pass the feedback data to the Blade view
    return view('driver.pages.feedback', compact('feedbacks'));
}
}