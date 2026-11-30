<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\visiteur;
class VisiteurController extends Controller
{
    public function contact()
    {
        return view('frontend.contact');
    }

    public function store(Request $request)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:visiteurs,email',
            'message' => 'required|string|max:1000',
        ]);

        // Create a new Visiteur entry
        Visiteur::create([
            'nom' => $validatedData['nom'],
            'email' => $validatedData['email'],
            'message' => $validatedData['message'],
        ]);

        // Redirect back with a success message
        return back()->with('success', 'Your message has been sent successfully!');
    }
}
