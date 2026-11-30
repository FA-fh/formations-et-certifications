<?php

namespace App\Http\Controllers;
use App\Models\formation;
use App\Models\formateur;
use App\Models\cours;
use App\Models\chapitre;
use App\Models\quiz;
use App\Models\question;
use App\Models\option;
use App\Models\certificat;
use App\Models\participant;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use function Laravel\Prompts\password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
class FormationController extends Controller
{



    //View add formation Done
    public function showaddformation($id){
        $format = session('formats');
        return view('frontend.Trainer.addformation', compact('format','id'));
    }
     //add formation done
     public function addformation($id,Request $request)
    {
        $formats = session('formats');
        
        $title = $request->title;
        $description = $request->description;
        $picture = time().'_' . $request->file('picture')->getClientOriginalName();
        $path = $request->file('picture')->storeAs('images', $picture, 'public');
       
        $formateur_id = $formats->id;

        formation::create([
            'title'=> $title,
            'description'=>$description,
            'picture' => '/storage/' . $path,
            'formateur_id'=>$formateur_id
        ]);
        
        $formation_c= formation::where('title', $title)->first();  
        $formation_id = $formation_c->id;
        session(['formation_id' => $formation_id]);
        // Create a corresponding cours
        $cours = cours::create([
            'formation_id' => $formation_id, // Use the correct formation ID
        ]);

        // Create a corresponding quiz
        $quiz = quiz::create([
            'formation_id' => $formation_id, // Use the correct formation ID
        ]);

        return redirect()->route('showaddcourse', ['cours_id' => $cours->id])->with('message', 'Formation added successfully')->with('formation_id', $formation_id);
        // Redirect to a route that displays the question creation form for the newly created exam
}

     
     //add course view done
     public function showaddcourse($cours_id = null)
{
    $format = session('formats');
    if (!$cours_id) {
        return redirect()->back()->withErrors(['message' => 'Course not found']);
    }

    $cours = cours::find($cours_id);

    if (!$cours) {
        return redirect()->back()->withErrors(['message' => 'Course not found']);
    }

    return view('frontend.Trainer.addcourse', compact('cours','format'));
}


    // Add course Done
    public function addcourse(Request $request)
    {
        $request->validate([
            'cours_id' => 'required|integer|exists:cours,id',
            'chapitres.*.chapitre' => 'required|string',
            'chapitres.*.contenu' => 'required|string|min:1',
            'chapitres.*.image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $cours_id = $request->cours_id;

        foreach ($request->chapitres as $index => $chapitreData) {
            if ($request->hasFile("chapitres.$index.image")) {
                $path = $chapitreData['image']->store('images', 'public');
            } else {
                return back()->withErrors(['chapitres.' . $index . '.image' => 'Image upload failed']);
            }

            chapitre::create([
                'chapitre' => $chapitreData['chapitre'],
                'contenu' => $chapitreData['contenu'],
                'image' => '/storage/' . $path,
                'cours_id' => $cours_id,
            ]);
        }

        // Retrieve the formation_id from the cours
        $formation_id = cours::find($cours_id)->formation_id;

        // Retrieve or create a quiz associated with the formation
        $quiz = quiz::firstOrCreate(
            ['formation_id' => $formation_id],
            ['title' => 'Default Quiz Title', 'description' => 'Default Description']
        );

        if ($quiz) {
            $quiz_id = $quiz->id;
            return redirect()->route('showaddquizz', ['quiz_id' => $quiz_id])->with('message', 'Course added successfully');
        } else {
            return back()->withErrors(['message' => 'Quiz not found for the given course']);
        }
    }


    
     //add quiz
    public function showaddquizz($quiz_id = null)
    {
        $format = session('formats');
        if (!$quiz_id) {
            return redirect()->back()->withErrors(['message' => 'Quiz not found']);
        }
    
        $quiz = quiz::find($quiz_id);
    
        if (!$quiz) {
            return redirect()->back()->withErrors(['message' => 'Quiz not found']);
        }
    
        $quiz_id = session('quiz_id');
        return view('frontend.Trainer.addquizz',compact('quiz','format'));
    }




    // Add Quiz Done
    public function addquiz(Request $request){
        $request->validate([
            'intitulé' => 'required|string',
            'score' => 'required|integer|min:1',
            'réponse' => 'required|string',
            'quiz_id' => 'nullable|exists:quiz,id', // corrected column name
            'option1' => 'required|string',
            'option2' => 'required|string',
            'option3' => 'required|string',
            'option4' => 'required|string',
        ]);
    
        $quiz_id = $request->quiz_id ?? quiz::latest()->value('id');
    
        $question = question::create([
            'intitulé' => $request->intitulé,
            'score' => $request->score,
            'réponse' => $request->réponse,
            'quiz_id' => $quiz_id,
        ]);
    
        for ($i = 1; $i <= 4; $i++) {
            option::create([
                'option' => $request->input('option' . $i),
                'question_id' => $question->id,
            ]);
        }
    
        return response()->json(['message' => 'Success', 'question_id' => $question->id], 200);
    }
    



// Count Questions
public function countQuestions($id)
{
    $quiz = quiz::find($id);
    $questionCount = question::where('quiz_id', $id)->count();

    return response()->json(['count' => $questionCount]);
}


public function manageFormations($id){
    $format = session('formats');
     // Check if the formateur data exists in the session
     if (!$format) {
        // Handle the case when there is no formateur in the session, e.g., redirect to login
        return redirect('/authenticationF')->with('error', 'Please log in to view your formations.');
    }

    // Retrieve formations associated with the formateur
    $formations = formation::where('formateur_id', $format->id)->get();

    // Pass the formateur's formations to the view
    return view('frontend.Trainer.manageformations', ['formations' => $formations,'format' => $format, 'id' => $id]);
}

// Manage List of Participants
public function managecertifications($id)
{
    $format = session('formats');
    if (!$format) {
        return redirect('/authenticationF')->with('error', 'Please log in to view your formations.');
    }

    // Fetch formations created by the formateur
    $formations = formation::where('formateur_id', $format->id)->get();
    
    // Initialize an empty array to hold participants data
    $participants = [];

    // Loop through each formation to get participants who have taken certifications
    foreach ($formations as $formation) {
        $certifications = certificat::where('formation_id', $formation->id)->get();
        foreach ($certifications as $certification) {
            $participant = participant::find($certification->participant_id);
            if ($participant) {
                $participants[] = [
                    'formation' => $formation,
                    'participant' => $participant,
                    'certification' => $certification,
                ];
            }
        }
    }

    return view('frontend.Trainer.managecertifications', [
        'formations' => $formations,
        'participants' => $participants,
        'format' => $format,
        'id' => $id,
    ]);
}




// Update formation
public function updateFormation(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string',
        'description' => 'required|string',
        'picture' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $formation = formation::find($id);

    if ($formation) {
        $formation->title = $request->title;
        $formation->description = $request->description;

        if ($request->hasFile('picture')) {
            $picture = time().'_' . $request->file('picture')->getClientOriginalName();
            $path = $request->file('picture')->storeAs('images', $picture, 'public');
            $formation->picture = '/storage/' . $path;
        }

        $formation->save();
        return redirect()->route('manageformations')->with('message', 'Formation updated successfully');
    } else {
        return redirect()->route('manageformations')->withErrors(['message' => 'Formation not found']);
    }
}


// Edit formation view
public function editFormation($id)
{
    $format = session('formats');
    $formation = formation::find($id);

    if ($formation) {
        return view('frontend.Trainer.editformation', compact('formation','format','id'));
    } else {
        return redirect()->route('manageFormations')->withErrors(['message' => 'Formation not found']);
    }
}


// Delete formation
public function deleteFormation($id)
{
    $formation = Formation::find($id);

    if ($formation) {
        // Delete related quizzes records
        Quiz::where('formation_id', $id)->delete();

        // Find the cours associated with the formation
        $cours = Cours::where('formation_id', $id)->first();

        if ($cours) {
            // Delete related chapitres records
            Chapitre::where('cours_id', $cours->id)->delete();
        }

        // Delete related cours records
        Cours::where('formation_id', $id)->delete();

        // Now delete the formation record
        $formation->delete();

        return redirect()->route('manageformations', ['id' => $id])->with('message', 'Formation deleted successfully');
    } else {
        return redirect()->route('manageformations', ['id' => $id])->withErrors(['message' => 'Formation not found']);
    }
}



public function viewCourse($id)
{
    $format = session('formats');
    $formation = formation::with('cours.chapitres')->find($id);

    if (!$formation) {
        return redirect()->route('manageformations', ['id' => $id])->withErrors(['message' => 'Formation not found']);
    }

    return view('frontend.Trainer.viewCourse', compact('formation','format'));
}


public function viewQuiz($id)
{
    $format = session('formats');
    $quiz = quiz::with('questions.options')->where('formation_id', $id)->first();

    if (!$quiz) {
        return redirect()->route('manageformations', ['id' => $id])->withErrors(['message' => 'Quiz not found']);
    }

    $formation = Formation::find($id); // Add this line to get the formation

    return view('frontend.Trainer.viewQuiz', compact('formation','quiz','format'));
}




}