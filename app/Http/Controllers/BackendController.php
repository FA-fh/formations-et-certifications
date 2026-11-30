<?php

namespace App\Http\Controllers;

use App\Models\participant;
use App\Models\formateur;
use App\Models\visiteur;
use App\Models\formation;
use App\Models\certificat;
use Illuminate\Http\Request;

class BackendController extends Controller
{
    
   function listcertificats($id){
       $admin = session('admins');
       $certificats = certificat::all();
       return view('backend.certifications.list_of_certificats', compact('certificats', 'admin','id'));
   }


   //PART OF FORMATIONS 
   //FORMATION LIST Done
   public function listformations($id)
   {
       $admin = session('admins');
       // Retrieve formations with statusF of 0, along with related formateur, cours, and their chapitres
       $formations = formation::where('statusF', 0)->with(['formateur', 'cours.chapitres', 'quiz'])->get();
       return view('backend.formations.list_of_formations', compact('formations', 'admin','id'));
   }

   public function listofformations($id)
   {
       $admin = session('admins');
       // Retrieve formations with statusF of 0, along with related formateur, cours, and their chapitres
       $formations = formation::where('statusF', 1)->with(['formateur', 'cours.chapitres', 'quiz'])->get();
       return view('backend.formations.listformations', compact('formations', 'admin','id'));
   }
   
   //PART OF TRAINERS DONE
   //List of Trainers
   function listtrainers($id){
      $admin = session('admins');
      // Retrieve all formateurs
      $formateurs = formateur::all();
      return view('backend.trainers.list_of_trainers', compact('formateurs', 'admin', 'id'));
   }

   function deleteTrainer($id){
      // Find the Trainer
      $formateur = formateur::findOrFail($id);

      // Delete the Trainer
      $formateur->delete();

      // Redirect back with success message
      return redirect()->back()->with('success', 'Trainer deleted successfully.');
   }


   public function updateTrainer(Request $request) {
      $formateur = formateur::findOrFail($request->editId);
      $formateur->nom = $request->editNom;
      $formateur->prenom = $request->editPrenom;
      $formateur->specialité = $request->editSpecialité;
      $formateur->email = $request->editEmail;
      $formateur->username = $request->editUsername;
  
      $formateur->save();
  
      return response()->json(['success' => true]);
  }



  public function updateStatus(Request $request, $id)
  {
      $formation = Formation::findOrFail($id);
      $formation->statusF = $request->input('statusF');
      $formation->save();

      return redirect()->back()->with('success', 'Formation status updated successfully.');
  }


  
  //List of Visitors
  function listofvisitors($id){
    $admin = session('admins');
    // Retrieve all visitors
    $visiteurs = visiteur::all();
    
    return view('backend.visitors.list_of_visitors', compact('visiteurs', 'admin', 'id'));
 }


   //PART OF PARTICIPANT DONE
   //List of Participants
   function listparticipants($id){
    $admin = session('admins');
      // Retrieve all participants
      $participants = participant::all();
      
      return view('backend.participants.list_of_participants', compact('participants', 'admin', 'id'));
   }
   

  function deleteParticipant($id){
      // Find the participant
      $participant = participant::findOrFail($id);

      // Delete the participant
      $participant->delete();

      // Redirect back with success message
      return redirect()->back()->with('success', 'Participant deleted successfully.');
   }

   function deleteVisitor($id){
    // Find the visiteur
    $visiteur = visiteur::findOrFail($id);

    // Delete the visiteur
    $visiteur->delete();

    // Redirect back with success message
    return redirect()->back()->with('success', 'Visiteur deleted successfully.');
 }



 function Eerror($id){
   $admin = session('admins');
    return view('backend.error.404', compact('admin', 'id'));
 }

 function Error($id){
   $admin = session('admins');
    return view('backend.error.500', compact('admin', 'id'));
 }


}
