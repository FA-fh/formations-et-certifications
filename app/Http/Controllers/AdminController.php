<?php

namespace App\Http\Controllers;

use App\Models\admin;
use App\Models\participant;
use App\Models\formateur;
use App\Models\formation;
use App\Models\certificat;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use function Laravel\Prompts\password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
class AdminController extends Controller
{

    public function showLoginForm()
    {
        return view('backend.user_pages.login');
    }

    public function login(Request $request)
    {
        // dd($request->all());
        $admin_username = $request->username;
        $admin_password = $request->motdepasse;
        $admin = admin::where('motdepasse', $admin_password)->where('username', $admin_username)->first();
        $admins = admin::where('motdepasse', $admin_password)->first();
        
        if ($admin) {
            $usernamedb = $admin->username;
            $passworddb = $admin->motdepasse;

            if ($admin_username == $usernamedb && $admin_password == $passworddb) {
                $request->session()->put('admins', $admins);
                $request->session()->regenerate();
                    return redirect()->route('dashboard', ['id' => $admin->id]);
            }
        } else {
            return back()->withErrors([
                'username' => 'Your username or password are incorrected.',
            ])->onlyInput('username');
        }

        // Attempt to log in the admin
        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['motdepasse']])) {
            // Authentication successful
            return redirect()->route('dashboard', ['id' => $admin->id]);
        } else {
            // Authentication failed
            return redirect()->route('admin')->with('error', 'Invalid credentials');
        }
    }

    //Espace Admin 
    public function dashboard($id)
{
    $admin = session('admins');
    if ($admin) {
        // Statistique
        $participantCount = participant::count();
        $formateurCount = formateur::count();
        $formationCount = formation::count();
        $certificatCount = certificat::count();

        // Total
        $totalUsers = $participantCount + $formateurCount;
        $totalFormations = $formationCount;
        $totalCertificats = $certificatCount;

        // Percentage
        $participantPercentage = ($participantCount / $totalUsers) * 100;
        $formateurPercentage = ($formateurCount / $totalUsers) * 100;
        $formationPercentage = ($formationCount / $totalFormations) * 100;
        $certificatPercentage = ($certificatCount / $totalCertificats) * 100; // Adjusted here

        $adminName = $admin->prenom . ' ' . $admin->nom;

        // Fetch formations with their certificats
        $formations = Formation::with('certificats')->get();

        // Pass the data to the view
        return view('backend.index', compact(
            'adminName',
            'admin',
            'participantCount',
            'formateurCount',
            'formationCount',
            'certificatCount',
            'participantPercentage',
            'formateurPercentage',
            'formationPercentage',
            'certificatPercentage',
            'id',
            'formations',
            'totalCertificats' // Add this variable to the compact function
        ));
    } else {
        // admin is not logged in, redirect to login page
        return redirect()->route('admin')->with('error', 'Please log in to view this page.');
    }
}




    

    // Logout
    public function logout(){
        // Clear the participant session data
        Session::forget('admins');
        // Redirect to the login page
        return redirect()->route('login')->with('success', 'You have been logged out.');
     }

    


    public function viewCourse($id)
    {
        $course = course::with('chapitres')->findOrFail($id);
        return response()->json(['chapitres' => $course->chapitres]);
    }

    public function viewQuiz($id)
{
    $quiz = quiz::with('questions')->findOrFail($id);
    return response()->json(['questions' => $quiz->questions]);
}

public function profile($id)
    {
        // Get the currently authenticated admin
        $admin = admin::find($id);

        // Check if the admin is null
        if ($admin === null) {
            return redirect()->route('login')->with('error', 'You must be logged in to view this page.');
        }

        // Pass the admin data to the view
        return view('backend.profile.profile', compact('admin'));
    }

   
}
