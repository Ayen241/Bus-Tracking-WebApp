<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function index()
{
    $feedbacks = Feedback::all();

    // Pass the feedback data to the Blade view
    return view('admin.pages.feedback', compact('feedbacks'));
}
}