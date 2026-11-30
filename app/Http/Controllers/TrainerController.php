<?php

namespace App\Http\Controllers;
use App\Models\formateur;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use function Laravel\Prompts\password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
class TrainerController extends Controller
{
    //AUTH Formateur
    public function authenticationF()
    {
        return view('frontend.Trainer.authenticationF');
    }
    
    //Trainer registration
    public function register(Request $request)
    {
        // Validate the form data for registration
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialité' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:formateurs',
            'email' => 'required|string|email|max:255|unique:formateurs',
            'motdepasse' => 'required|string|min:8',
        ]);


        // Create a new Trainer
        $formateur = formateur::create($validatedData);
        
        // Redirect to espace Trainer
        return redirect()->route('Trainer', ['id' => $formateur->id]);
    }

    // Handle Trainer login
    public function login(Request $request)
    {
        // dd($request->all());
        $format_username = $request->username;
        $format_password = $request->motdepasse;
        $format = formateur::where('motdepasse', $format_password)->where('username', $format_username)->first();
        $formats = formateur::where('motdepasse', $format_password)->first();
        
        if ($format) {
            $usernamedb = $format->username;
            $passworddb = $format->motdepasse;

            if ($format_username == $usernamedb && $format_password == $passworddb) {
                $request->session()->put('formats', $formats);
                $request->session()->regenerate();
                    return redirect()->route('Trainer', ['id' => $format->id]);
            }
        } else {
            return back()->withErrors([
                'username' => 'Your username or password are incorrected.',
            ])->onlyInput('username');
        }
        // Attempt to log in the participant
        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['motdepasse']])) {
            // Authentication successful
            return redirect()->route('Trainer','id');
        } else {
            // Authentication failed
            return redirect()->route('authenticationF')->with('error', 'Invalid credentials');
        }
    }

    // Logout the participant
    // public function logout()
    // {
    //     Auth::logout();
    //     return redirect()->route('authenticationF');
    // }

    public function logout(){
        // Clear the participant session data
        Session::forget('formats');
        // Redirect to the login page
        return redirect()->route('frontend.index')->with('success', 'You have been logged out.');
     }


    // Profile of Trainer
    public function Tprofile()
    {
        // Retrieve the participant's information from the session
        $format = session('formats');

        // Check if the participant data exists in the session
        if (!$formateur) {
            // Handle the case when there is no participant in the session, e.g., redirect to login
            return redirect('/authenticationF')->with('error', 'Please log in to view your profile.');
        }

        // Pass the participant's information to the view
        return view('frontend.Trainer.profile', compact('format'));
    }

    //Espace Trainer
    public function Trainer($id)
{
    $format = session('formats');

    if ($format) {
        $trainerName = $format->prenom . ' ' . $format->nom;
        // Trainer is logged in, show the profile
        return view('frontend.Trainer.trainer', compact('trainerName', 'format','id'));
    } else {
        // Trainer is not logged in, redirect to login page
        return redirect()->route('authenticationF')->with('error', 'Please log in to view this page.');
    }
}

   


}
