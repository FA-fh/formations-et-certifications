<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\formation;
use App\Models\formateur;
class FrontendController extends Controller
{
    public function index()
    {
        $formateurs = Formateur::all();
        $formations = Formation::with('formateur')->where('statusF', 1)->get();

        return view('frontend.index', compact('formations','formateurs'));
    }
    

    public function formations()
    {
        $formateurs = Formateur::all();
        $formations = Formation::with('formateur')->where('statusF', 1)->get();
        return view('frontend.formations', compact('formations','formateurs'));
    }

    public function team()
    {
        $formateurs = Formateur::all();
        return view('frontend.team', compact('formateurs'));
    }

    

    public function password()
    {
        return view('frontend.password');
    }

    public function services()
    {
        return view('frontend.services');
    }

    public function authentification()
    {
        return view('frontend.authentification');
    }

    
}

