<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Etudiant;
use App\Http\Controllers\ProfileSelectionController;
use App\Http\Controllers\Professeur;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::post('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['fr', 'en', 'ar'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/presentation', function () {
    return view('presentation');
})->name('presentation');

Route::get('/filieres', function () {
    return view('filieres');
})->name('filieres');

Route::get('/admissions', function () {
    return view('admissions');
})->name('admissions');

Route::get('/evenements', function () {
    return view('evenements');
})->name('evenements');

Route::get('/actualites', function () {
    return view('actualites');
})->name('actualites');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/select-profile', [ProfileSelectionController::class, 'selectProfile'])->name('select.profile');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Bonus premium : recherche globale (consommée par `resources/js/app.js`)
    Route::get('/search', [SearchController::class, 'search'])->name('search');

    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', Admin\UserController::class)->except(['show']);
        Route::resource('filieres', Admin\FiliereController::class);
        Route::resource('modules', Admin\ModuleController::class);
        Route::resource('groupes', Admin\GroupeController::class);
        Route::patch('groupes/{groupe}/etudiants', [Admin\GroupeController::class, 'syncEtudiants'])->name('groupes.sync-etudiants');
        Route::resource('salles', Admin\SalleController::class);
        Route::get('emploi-du-temps', [Admin\EmploiDuTempsController::class, 'index'])->name('emploi-du-temps.index');
        Route::post('emploi-du-temps', [Admin\EmploiDuTempsController::class, 'store'])->name('emploi-du-temps.store');
        Route::put('emploi-du-temps/{emploiDuTemps}', [Admin\EmploiDuTempsController::class, 'update'])->name('emploi-du-temps.update');
        Route::delete('emploi-du-temps/{emploiDuTemps}', [Admin\EmploiDuTempsController::class, 'destroy'])->name('emploi-du-temps.destroy');
        Route::get('demandes', [Admin\DemandeController::class, 'index'])->name('demandes.index');
        Route::patch('demandes/{demande}/approve', [Admin\DemandeController::class, 'approve'])->name('demandes.approve');
        Route::patch('demandes/{demande}/reject', [Admin\DemandeController::class, 'reject'])->name('demandes.reject');
        Route::resource('reservations', Admin\ReservationController::class)->except(['show']);
        Route::resource('cahier-textes', Admin\CahierTexteController::class)->only(['index', 'show']);
        Route::resource('notes', Admin\NoteController::class)->except(['show', 'create', 'store', 'destroy']);
        Route::get('absences', [Admin\AbsenceController::class, 'index'])->name('absences.index');
        Route::patch('absences/{absence}/status', [Admin\AbsenceController::class, 'updateStatus'])->name('absences.update-status');
        Route::get('audit-logs', [Admin\AuditLogController::class, 'index'])->name('audit-logs.index');
    });

    Route::prefix('professeur')->middleware('role:professeur')->name('professeur.')->group(function () {
        Route::get('/dashboard', [Professeur\DashboardController::class, 'index'])->name('dashboard');
        Route::get('notes', [Professeur\NoteController::class, 'index'])->name('notes.index');
        Route::get('notes/{module}/edit', [Professeur\NoteController::class, 'edit'])->name('notes.edit');
        Route::post('notes', [Professeur\NoteController::class, 'store'])->name('notes.store');
        Route::put('notes/{note}', [Professeur\NoteController::class, 'update'])->name('notes.update');
        Route::get('absences', [Professeur\AbsenceController::class, 'index'])->name('absences.index');
        Route::post('absences', [Professeur\AbsenceController::class, 'store'])->name('absences.store');
        Route::patch('absences/{absence}/validate', [Professeur\AbsenceController::class, 'validate'])->name('absences.validate');
        Route::patch('absences/{absence}/reject',   [Professeur\AbsenceController::class, 'reject'])->name('absences.reject');
        Route::resource('cahier-textes', Professeur\CahierTexteController::class);
        Route::get('classroom', [Professeur\ClassroomPostController::class, 'index'])->name('classroom.index');
        Route::post('classroom', [Professeur\ClassroomPostController::class, 'store'])->name('classroom.store');
        Route::get('classroom/attachments/{attachment}/download', [Professeur\ClassroomPostController::class, 'downloadAttachment'])->name('classroom.download');
        Route::get('classroom/{classroomPost}', [Professeur\ClassroomPostController::class, 'show'])->name('classroom.show');
        Route::resource('demandes', Professeur\DemandeController::class)->except(['edit', 'update']);
        Route::get('demandes/{demande}/download', [Professeur\DemandeController::class, 'downloadDocument'])->name('demandes.download');
        Route::post('assistant/message', [Professeur\AssistantController::class, 'message'])->name('assistant.message');
        Route::get('reservations', [Professeur\ReservationController::class, 'index'])->name('reservations.index');
        Route::post('reservations', [Professeur\ReservationController::class, 'store'])->name('reservations.store');
        Route::get('emploi-du-temps', [Professeur\EmploiDuTempsController::class, 'index'])->name('emploi-du-temps.index');
    });

    Route::prefix('etudiant')->middleware('role:etudiant')->name('etudiant.')->group(function () {
        Route::get('/dashboard', [Etudiant\DashboardController::class, 'index'])->name('dashboard');
        Route::get('notes', [Etudiant\NoteController::class, 'index'])->name('notes.index');
        Route::get('absences', [Etudiant\AbsenceController::class, 'index'])->name('absences.index');
        Route::post('absences', [Etudiant\AbsenceController::class, 'store'])->name('absences.store');
        Route::get('classroom', [Etudiant\ClassroomController::class, 'index'])->name('classroom.index');
        Route::get('classroom/attachments/{attachment}/download', [Etudiant\ClassroomController::class, 'downloadAttachment'])->name('classroom.download');
        Route::get('classroom/{classroomPost}', [Etudiant\ClassroomController::class, 'show'])->name('classroom.show');
        Route::post('classroom/{classroomPost}/comment', [Etudiant\ClassroomController::class, 'comment'])->name('classroom.comment');
        Route::get('emploi-du-temps', [Etudiant\EmploiDuTempsController::class, 'index'])->name('emploi-du-temps.index');
        Route::resource('demandes', Etudiant\DemandeController::class)->except(['edit', 'update']);
        Route::get('demandes/{demande}/download', [Etudiant\DemandeController::class, 'downloadDocument'])->name('demandes.download');
        Route::get('historique', [Etudiant\HistoriqueController::class, 'index'])->name('historique.index');
        Route::get('notifications', function () { return view('etudiant.notifications.index'); })->name('notifications.index');
        Route::post('chatbot/message', [Etudiant\ChatbotController::class, 'sendMessage'])->name('chatbot.message');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
