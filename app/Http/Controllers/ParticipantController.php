<?php

namespace App\Http\Controllers;
use  PDF;
use App\Models\participant;
use App\Models\formation;
use App\Models\cours;
use App\Models\chapitre;
use App\Models\quiz;
use App\Models\question;
use App\Models\certificat;
use App\Models\option;
use App\Models\admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use function Laravel\Prompts\password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
class ParticipantController extends Controller
{

    //AUTH Participant
    public function authenticationP()
    {
        return view('frontend.Participant.authenticationP');
    }

    //Participant registration
    public function register(Request $request)
    {
        // Validate the form data for registration
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'datenaissance' => 'required|date',
            'pays' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:participants',
            'username' => 'required|string|max:255|unique:participants',
            'motdepasse' => 'required|string|min:8',
        ]);

        // Create a new participant
        $participant = participant::create($validatedData);

        // Redirect to the dashboard or any other page
        return redirect()->route('Participant', ['id' => $participant->id]);
    }

    // Handle participant login
    public function login(Request $request)
    {
        // dd($request->all());
        $part_username = $request->username;
        $part_password = $request->motdepasse;
        $part = participant::where('motdepasse', $part_password)->where('username', $part_username)->first();
        $parts = participant::where('motdepasse', $part_password)->first();
        
        if ($part) {
            $usernamedb = $part->username;
            $passworddb = $part->motdepasse;

            if ($part_username == $usernamedb && $part_password == $passworddb) {
                $request->session()->put('parts', $parts);
                $request->session()->regenerate();
                    return redirect()->route('Participant', ['id' => $part->id]);
            }
        } else {
            return back()->withErrors([
                'username' => 'Your username or password are incorrected.',
            ])->onlyInput('username');
        }
        
    }

    

    //Espace Participant
    public function Participant($id)
    {
        $participant = session('parts');

    if ($participant) {
        $participantName = $participant->prenom . ' ' . $participant->nom;
        // Participant is logged in, show the profile
        return view('frontend.Participant.participant', compact('participantName', 'participant','id'));
    } else {
        // Participant is not logged in, redirect to login page
        return redirect()->route('login')->with('error', 'Please log in to view this page.');
    }
    }

    
    // Logout the participant
    public function logout(){
       // Clear the participant session data
       Session::forget('parts');
       // Redirect to the login page
       return redirect()->route('frontend.index')->with('success', 'You have been logged out.');
    }

    // public function logout()
    // {
    //     Auth::logout();
    //     return redirect()->route('authenticationP');
    // }

    //Profile
    public function Pprofile()
    {
        // Retrieve the participant's information from the session
        $participant = session('parts');

        // Check if the participant data exists in the session
        if (!$participant) {
            // Handle the case when there is no participant in the session, e.g., redirect to login
            return redirect('/authenticationP')->with('error', 'Please log in to view your profile.');
        }

        // Pass the participant's information to the view
        return view('frontend.Participant.profile', compact('participant'));
    }
    


    //All Formations
    public function allformations($id)
{
    $participant = session('parts');

    // Retrieve formation IDs for which the participant has obtained a certification
    $certifiedFormationIds = Certificat::where('participant_id', $participant->id)
        ->pluck('formation_id');

    // Retrieve formations excluding the ones the participant is certified for
    $formations = Formation::where('statusF', 1)
        ->whereNotIn('id', $certifiedFormationIds)
        ->with('formateur')
        ->get();

    return view('frontend.Participant.allformations', compact('formations', 'participant','id'));
}
    
    //My Formations
    public function myformations($id)
{
    $participant = session('parts');

    if (!$participant) {
        return redirect()->route('authenticationP')->with('error', 'Please log in to view this page.');
    }

    // Retrieve formations for which the participant has obtained a certification
    $certifiedFormations = Certificat::where('participant_id', $participant->id)
        ->with('formation')
        ->get();

    return view('frontend.Participant.myformations', compact('certifiedFormations', 'participant', 'id'));
}



    public function formation($formation_id, $id)
{
    $participant = session('parts');
    $formation = formation::with('cours.chapitres')->findOrFail($formation_id);
 //xammp ched l3kes redemarreh

    return view('frontend.Participant.formation', compact('formation','participant','id'));
}
public function chapitre($formation_id, $chapitre_id, $id) 
{
    $participant = session('parts');
    // Retrieve the specific chapter based on formation_id and chapitre_id
    $chapter = Chapitre::whereHas('cours', function($query) use ($formation_id) {
        $query->where('formation_id', $formation_id);
    })->where('id', $chapitre_id)->first();

    // Retrieve the next chapter if it exists
    $nextChapter = Chapitre::whereHas('cours', function($query) use ($formation_id) {
        $query->where('formation_id', $formation_id);
    })->where('id', '>', $chapitre_id)->orderBy('id')->first();

    return view('frontend.Participant.chapitre', [
        'chapter' => $chapter,
        'nextChapter' => $nextChapter,
        'participant' => $participant,
        'id' => $id
    ]);
}




public function quiz($quiz_id,$id)
{
    $participant = session('parts');
    // Retrieve the quiz with its questions and options
    $quiz = quiz::with('questions.options')->findOrFail($quiz_id);

    return view('frontend.Participant.quiz', compact('quiz', 'quiz_id','participant','id'));
}


public function submitAnswer($id,Request $request)
{
    $participant = session('parts');

    // Check if participant is set
    if (!$participant) {
        // Handle the case when participant is not set
        return redirect()->back()->with('error', 'Participant not found.');
    }

    $quiz_id = $request->input('quiz_id');
    $participant_id = $participant->id; // Assuming $participant has an 'id' property

    $total_score = 0;

    // Loop through each question in the quiz
    $questions = Question::where('quiz_id', $quiz_id)->get();   

    $total_questions = $questions->sum('score');
    foreach ($questions as $question) {   
        $selected_option_id = $request->input('options')[$question->id]; 

        // Validate that the selected option is not null
        if ($selected_option_id !== null) {
            // Retrieve the correct option for the question
            $correct_option_id = $question->réponse;  

            // Calculate the score for each question the select option 
            $question_score = ($selected_option_id == $correct_option_id) ? $question->score : 0;
            // Add the question score to the total score
            $total_score += $question_score;
        }
    }
    //$questions->count(); // question ->count() kaye3tek nombre de questions  ah att
    $scorePercentage = ($total_score / ($total_questions) ) * 100;  
    // Enregistrer le certificat avec le score
    Certificat::create([
        'nom' => $participant->nom,
        'prenom' => $participant->prenom,
        'note' => (int)$scorePercentage,//$total_score,
        'formation_id' => $questions->first()->quiz->formation_id,
        'participant_id' => $participant_id,
    ]);
     
    $certificat = Certificat::where('participant_id', $participant_id)->latest()->first();
    Session::put('idformation',$certificat->formation_id);
    //$formation=DB::table("formations")->where('id',$certificat->formation_id)->get();
    $formats = session('formats');

   // $idformateur = formation::where('id',$certificat->formation_id)->get()->formateur_id;//machi haka?
    //  Session::put("formateurid",$formats->id);
    
     return view('frontend.Participant.resultat', [
        'certificat' => $certificat,
        'quiz_id' => $quiz_id,  // Ensure $quiz_id is passed to the view
        'participant' => $participant,
        'id' => $id
    ]);
}
// Method to handle the resultat view
public function resultat($formation_id)
{
    $participant = session('parts');

    if (!$participant) {
        return redirect()->back()->with('error', 'Participant not found.');
    }

    $certificat = certificat::where('formation_id', $formation_id)
                    ->where('participant_id', $participant->id)
                    ->first();

    if (!$certificat) {
        return redirect()->back()->with('error', 'No certificate found for this formation.');
    }

    return view('frontend.Participant.resultat', compact('certificat'));
}




// public function certification() {
//     // Récupération du participant depuis la session  // ma3endekch flassession id certificat? fin participant la 
//     $participant = session('parts');

//     // Vérification de l'existence du participant
//     $mydata=$this->generateData($participant->id);
//     // Préparation des données pour le PDF
//     $formateur=$mydata['formateur'];
//     $formation=$mydata['formation'];
//     $data = [
//         'participant_name' => $participant->prenom . ' ' . $participant->nom,
//         'title'=>$formation->title,

//     ];
//     $pdf = PDF::loadView('frontend.Participant.certification', $data);

//     return $pdf->download('certificate.pdf');
// }


// public function generateData($participant_id){//hna je pense participants avec s 7int table
//     // deja 3andek les données dyal user ina user? ya3ni participant fin khashom ykouno?
//     $formation_id=Session::get("idsession");
//     $formateur_id=Session::get('idformateur');
//     $certificat = certificat::where('formation_id', $formation_id)//momkin tkoun problem mn pdf cmd li dkhlt hint kay3tiw erreur page diyal not found oui momkin ana gadi nquitter chi 2h o nerje3 on choufou had mochkil wakha merciii wlah mrehba
//     //il a jberti 7el c bon sinon anan nerje3 chi 2 heures
//     //ah safi inchallah ana mn daba ghadi nb9a ntesterok inchallah
//     ->where('participant_id', $participant_id)
//     ->first();
//     $participant = DB::table('participants')->where("id",$participant_id)->get();
//     if($participant){
//        // $formation=DB::table('formations')->where("id",$formation_id)->get();
//         $formation = formation::with('cours.chapitres')->findOrFail($formation_id);
//         $idformateur=Session::get("idformateur");
//         $formateur=DB::table('formateurs')->where("id",$idformateur)->get();//daba hna formation fiha id diyal formateur y3ni l3aks hna la?
//         $ta=array('participant'=>$participant,'formateur'=>$formateur,'formation'=>$formation,);
 
//         return $ta;
//     }
// }

// public function downloadCertificate($quiz_id)
// {
//     $participant = session('parts');
//     $quiz = Quiz::with('formation.formateur')->findOrFail($quiz_id);
    
//     $data = [
//         'participant_name' => $participant->prenom . ' ' . $participant->nom,
//         'trainer_name' => $quiz->formation->formateur->nom . ' ' . $quiz->formation->formateur->prenom,
//         'formation_name' => $quiz->formation->name,
//         'date' => date('Y-m-d'),
//     ];

//     $pdf = PDF::loadView('frontend.Participant.certification', $data);
//     return $pdf->download('certificate.pdf');
// }
public function downloadCertificate($quiz_id)
{
    $participant = session('parts');
    ini_set('max_execution_time', 300);
    if (!$participant) {
        return redirect()->back()->with('error', 'Participant not found in session.');
    }

    $quiz = Quiz::with('formation.formateur')->findOrFail($quiz_id);

    $data = [
        'participant_name' => $participant->nom . ' ' . $participant->prenom,
        'formateur_name' => $quiz->formation->formateur->nom . ' ' . $quiz->formation->formateur->prenom,
        'title' => $quiz->formation->title,
        'date' => date('Y-m-d'),
    ];

    $pdf = PDF::loadView('frontend.Participant.certification', $data);
    $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    return $pdf->download('certificate.pdf');
}



}
