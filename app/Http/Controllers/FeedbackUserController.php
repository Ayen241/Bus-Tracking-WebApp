<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackUserController extends Controller
{ 
    public function index()
{
    $feedbacks = Feedback::all();

    // Pass the feedback data to the Blade view
    return view('user.pages.feedback', compact('feedbacks'));
}


public function store(Request $request)
{

    //dd(request());

    $request->validate([
        'content' => 'required|min:5',
    ]);

    // Get the authenticated user
    $user = Auth::user();


    //get the response
    $feedbacks = Auth::user();

    // Check if the user is authenticated
    if ($user) {
        // Save feedback to the 'responses' table
        Feedback::create([
            'sender' => $user->name,
            'message' => $request->input('content'),
        ]);

        return redirect()->route('user.pages.feedback')->with('success', 'Feedback submitted successfully!');
    } else 
    {
        return redirect()->route('user.pages.feedback')->with('error', 'User not authenticated.');
    }
}
}