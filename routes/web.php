<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\BackendController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VisiteurController;

// Frontend Routes
Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');
Route::get('/team', [FrontendController::class, 'team'])->name('frontend.team');
Route::get('/formations', [FrontendController::class, 'formations'])->name('frontend.formations');
Route::get('/password', [FrontendController::class, 'password'])->name('frontend.password');
Route::get('/services', [FrontendController::class, 'services'])->name('frontend.services');
Route::get('/authentification', [FrontendController::class, 'authentification'])->name('authentification');

Route::get('/contact', [VisiteurController::class, 'contact'])->name('frontend.contact');
Route::post('/contact', [VisiteurController::class, 'store'])->name('contact.store');
Route::get('/search', [FrontendController::class, 'search'])->name('search');


//Participant
Route::get('/authenticationP', [ParticipantController::class, 'authenticationP'])->name('authenticationP');
Route::get('/Participant/{id}', [ParticipantController::class, 'Participant'])->name('Participant');
Route::get('/myformations/{id}', [ParticipantController::class, 'myformations'])->name('myformations');
Route::get('/formation/{formation_id}/{id}', [ParticipantController::class, 'formation'])->name('formation');
Route::get('/chapitre/{formation_id}/{chapitre_id}/{id}', [ParticipantController::class, 'chapitre'])->name('chapitre');

Route::get('/quiz/{quiz_id}/{id}', [ParticipantController::class, 'quiz'])->name('quiz');
Route::post('/submitAnswer/{id}', [ParticipantController::class, 'submitAnswer'])->name('submitAnswer');


Route::get('/resultat/{formation_id}/{id}', [ParticipantController::class, 'resultat'])->name('resultat');
Route::get('/certification/{quiz_id}/download', [ParticipantController::class, 'downloadCertificate'])->name('downloadCertificate');


Route::get('/allformations/{id}', [ParticipantController::class, 'allformations'])->name('allformations');
Route::post('/participant/register', [ParticipantController::class, 'register'])->name('participant.register');
Route::post('/participant/login', [ParticipantController::class, 'login'])->name('participant.login');
Route::post('/participant/logout', [ParticipantController::class, 'logout'])->name('logout');
Route::get('/Pprofile',  [ParticipantController::class, 'Pprofile'])->name('Pprofile');



//Trainer
Route::get('/authenticationF', [TrainerController::class, 'authenticationF'])->name('authenticationF');
Route::get('/Trainer/{id}', [TrainerController::class, 'Trainer'])->name('Trainer');
Route::get('/Tprofile', [TrainerController::class, 'Tprofile'])->name('Tprofile');
Route::get('/manageformations/{id}', [FormationController::class, 'manageformations'])->name('manageformations');
Route::get('/managecertifications/{id}', [FormationController::class, 'managecertifications'])->name('managecertifications');
Route::post('/trainer/register', [TrainerController::class, 'register'])->name('trainer.register');
Route::post('/trainer/login', [TrainerController::class, 'login'])->name('trainer.login');
Route::post('/trainer/logout', [TrainerController::class, 'logout'])->name('logout');

Route::get('/deleteFormation/{id}', [FormationController::class, 'deleteFormation'])->name('deleteFormation');
Route::get('/editFormation/{id}', [FormationController::class, 'editFormation'])->name('editFormation');
Route::post('/updateFormation/{id}', [FormationController::class, 'updateFormation'])->name('updateFormation');

Route::get('/viewcourse/{id}', [FormationController::class, 'viewCourse'])->name('viewcourse');
Route::get('/viewquiz/{id}', [FormationController::class, 'viewQuiz'])->name('viewquiz');

// Route::get('/chapitre/{id}/edit', [FormationController::class, 'edit'])->name('edit');


Route::get('/showaddformation/{formateur_id}/{id}',  [FormationController::class, 'showaddformation'])->name('showaddformation');
Route::post('/addformation/{id}',  [FormationController::class, 'addformation'])->name('addformation');


Route::post('/addcourse', [FormationController::class, 'addcourse'])->name('addcourse');

Route::get('/countQuestions/{id}', [FormationController::class, 'countQuestions'])->name('countQuestions');
Route::post('/addquiz', [FormationController::class, 'addquiz'])->name('addquiz');

Route::get('addquizz/{quiz_id}', [FormationController::class, 'showaddquizz'])->name('showaddquizz');


Route::get('addcourse/{cours_id}', [FormationController::class, 'showaddcourse'])->name('showaddcourse');


// Backend Routes
Route::get('/admin', [AdminController::class, 'showLoginForm'])->name('admin');
Route::post('/login', [AdminController::class, 'login'])->name('login');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('logoutAdmin');
Route::get('/dashboard/{id}', [AdminController::class, 'dashboard'])->name('dashboard');
Route::get('/profile/{id}', [AdminController::class, 'profile'])->name('profile');
Route::get('/listcertificats/{id}', [BackendController::class, 'listcertificats'])->name('listcertificats');



Route::get('/404/{id}', [BackendController::class, 'Eerror'])->name('Eerror');
Route::get('/500/{id}', [BackendController::class, 'Error'])->name('Error');


//LIST OF PARTICIPANT
Route::get('/listparticipants/{id}', [BackendController::class, 'listparticipants'])->name('listparticipants');
Route::delete('/deleteP/{id}', [BackendController::class, 'deleteParticipant'])->name('deleteParticipant');
Route::post('/updateParticipant', [BackendController::class, 'updateParticipant'])->name('updateParticipant');

Route::delete('/deleteV/{id}', [BackendController::class, 'deleteVisitor'])->name('deleteVisitor');


//LIST OF TRAINERS
Route::get('/listtrainers/{id}', [BackendController::class, 'listtrainers'])->name('listtrainers');
Route::delete('/deleteTrainer/{id}', [BackendController::class, 'deleteTrainer'])->name('deleteTrainer');
Route::post('/updateTrainer', [BackendController::class, 'updateTrainer'])->name('updateTrainer');

Route::get('/listformations/{id}', [BackendController::class, 'listformations'])->name('listformations');
Route::get('/viewCourse/{id}', [BackendController::class, 'viewCourse']);
Route::get('/viewQuiz/{id}', [BackendController::class, 'viewQuiz']);

Route::get('/listofformations/{id}', [BackendController::class, 'listofformations'])->name('listofformations');


Route::patch('/formation/status/{id}',  [BackendController::class, 'updateStatus'])->name('formation.updateStatus');


//LIST OF VISITORS
Route::get('/listofvisitors/{id}', [BackendController::class, 'listofvisitors'])->name('listofvisitors');