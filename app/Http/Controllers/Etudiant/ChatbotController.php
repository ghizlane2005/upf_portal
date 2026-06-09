<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Note;
use App\Models\Absence;
use App\Models\Demande;
use App\Models\EmploiDuTemps;
use App\Models\CahierTexte;

class ChatbotController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $user = Auth::user();
        $userMessage = $request->input('message');

        // Fetch user data for context
        $filiere = $user->filiere ? $user->filiere->name : 'Non définie';
        $notes = Note::with('module')->where('user_id', $user->id)->get();
        $absences = Absence::with('module')->where('user_id', $user->id)->get();
        $demandes = Demande::where('user_id', $user->id)->get();
        $groupeId = $user->groupe_id;
        $emploiDuTemps = $groupeId ? EmploiDuTemps::with('module', 'salle', 'professeur')->where('groupe_id', $groupeId)->get() : collect();
        $cahierTextes = CahierTexte::with('module')->where('date', '>=', now()->subDays(30))->orderBy('date')->get();

        $notesContext = "Notes de l'étudiant:\n";
        foreach ($notes as $note) {
            $moduleName = $note->module ? $note->module->name : 'Module inconnu';
            $moduleCredits = $note->module ? $note->module->credits : 0;
            $notesContext .= "- Module: {$moduleName} (Crédits: {$moduleCredits}) | CC1: {$note->cc1}, CC2: {$note->cc2}, Examen: {$note->examen}\n";
        }

        $systemPrompt = "Vous êtes l'assistant IA officiel de l'Université de Polynésie (UPF).
Votre rôle est d'aider cet étudiant ({$user->name}) dans son parcours universitaire.
L'étudiant est dans la filière : {$filiere}.
Voici ses résultats académiques actuels :
{$notesContext}

Directives :
1. Soyez concis, encourageant et professionnel.
2. Si l'étudiant demande des conseils d'orientation ou de spécialité, basez-vous sur ses meilleures notes (ex: s'il a de bonnes notes en 'Base de données', conseillez des spécialités liées aux données).
3. Ne répondez qu'en Français.
4. Si on vous pose une question hors de la scolarité ou de la plateforme, recadrez poliment la conversation sur ses études.
5. Utilisez des sauts de ligne pour rendre la lecture agréable.";

        try {
            // Chatbot local basé sur des règles (sans API externe)
            $reply = $this->getLocalResponse($userMessage, $user, $notes, $absences, $demandes, $emploiDuTemps, $cahierTextes, $filiere);
            return response()->json(['reply' => $reply]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur du chatbot : ' . $e->getMessage()
            ], 500);
        }
    }

    private function getLocalResponse($message, $user, $notes, $absences, $demandes, $emploiDuTemps, $cahierTextes, $filiere)
    {
        $msg = strtolower(trim($message));

        // ── NAVIGATION INTENTIONS ──────────────────────────────────────────
        // Absence page
        if ($this->matches($msg, ['absence', 'absent', 'justificatif', 'justifier'])) {
            $reply = $this->generateAbsencesResponse($absences);
            $reply .= "\n\n🔗 **[Voir mes absences →](" . route('etudiant.absences.index') . ")**";
            return $reply;
        }

        // Notes page
        if ($this->matches($msg, ['note', 'résultat', 'moyenne', 'résultats', 'bulletin', 'relevé'])) {
            $reply = $this->generateNotesResponse($notes, $filiere);
            $reply .= "\n\n🔗 **[Voir mes notes →](" . route('etudiant.notes.index') . ")**";
            return $reply;
        }

        // Emploi du temps / planning
        if ($this->matches($msg, ['emploi du temps', 'emploi', 'planning', 'horaire', 'cours de demain', 'cours aujourd'])) {
            $reply = $this->generatePlanningResponse($emploiDuTemps);
            $reply .= "\n\n🔗 **[Voir l'emploi du temps →](" . route('etudiant.emploi-du-temps.index') . ")**";
            return $reply;
        }

        // Classroom / cours
        if ($this->matches($msg, ['classroom', 'ressource', 'cours', 'document', 'pdf', 'td', 'tp', 'cm', 'annonce'])) {
            $reply = "📚 **Espace Cours (Classroom)**\n\nVous trouverez toutes les ressources de vos cours (PDF, TD, TP, annonces) dans votre espace Classroom.\n\nVos modules disponibles :\n";
            foreach ($notes as $n) {
                if ($n->module) $reply .= "• " . $n->module->name . "\n";
            }
            $reply .= "\n🔗 **[Accéder au Classroom →](" . route('etudiant.classroom.index') . ")**";
            return $reply;
        }

        // Demandes
        if ($this->matches($msg, ['demande', 'requête', 'requette', 'certificat', 'attestation', 'document administratif'])) {
            $reply = $this->generateDemandesResponse($demandes);
            $reply .= "\n\n🔗 **[Mes demandes →](" . route('etudiant.demandes.index') . ")**";
            return $reply;
        }

        // Devoirs / examens
        if ($this->matches($msg, ['devoir', 'exam', 'contrôle', 'control', 'échéance', 'echeance', 'rendu', 'ds', 'examen'])) {
            $reply = $this->generateUpcomingResponse($cahierTextes);
            $reply .= "\n\n🔗 **[Voir le Classroom →](" . route('etudiant.classroom.index') . ")**";
            return $reply;
        }

        // ── PLANNING DE RÉVISION ──────────────────────────────────────────
        if ($this->matches($msg, ['révision', 'revision', 'planning de révision', 'préparer', 'preparer', 'organiser révision', 'comment réviser', 'plan de travail'])) {
            return $this->generateRevisionPlan($notes, $cahierTextes);
        }

        // ── ORIENTATION ──────────────────────────────────────────────────
        if ($this->matches($msg, ['orientation', 'conseil', 'spécialité', 'specialite', 'que choisir', 'avenir', 'métier', 'carrière'])) {
            $reply = $this->generateOrientationResponse($notes, $filiere, $msg);
            return $reply;
        }

        // ── BONJOUR ───────────────────────────────────────────────────────
        if ($this->matches($msg, ['bonjour', 'salut', 'hello', 'salam', 'coucou', 'bonsoir'])) {
            return "Bonjour **{$user->name}** ! 👋\n\nJe suis votre assistant IA UPF. Je peux vous aider avec :\n\n📊 **Notes** → tapez *mes notes*\n📅 **Emploi du temps** → tapez *mon planning*\n📚 **Classroom / Cours** → tapez *mes cours*\n❌ **Absences** → tapez *mes absences*\n📝 **Demandes** → tapez *mes demandes*\n🗓️ **Planning de révision** → tapez *révision*\n🎯 **Orientation** → tapez *conseils orientation*\n\nQue souhaitez-vous savoir ?";
        }

        if ($this->matches($msg, ['merci', 'parfait', 'super', 'génial', 'ok', 'bien'])) {
            return "De rien ! 😊 N'hésitez pas si vous avez d'autres questions.\n\n💡 Astuce : tapez **révision** pour que je vous génère un planning personnalisé selon vos notes !";
        }

        if ($this->matches($msg, ['filière', 'filiere', 'programme', 'niveau'])) {
            return "🎓 Vous êtes dans la filière : **{$filiere}**\n\n🔗 **[Voir mes informations →](" . route('profile.edit') . ")**";
        }

        if ($this->matches($msg, ['aide', 'help', 'que peux-tu', 'que sais-tu', 'commande'])) {
            return "Voici ce que je sais faire :\n\n📊 *mes notes* → Afficher vos notes + lien\n❌ *mes absences* → Voir absences + justificatifs\n📅 *mon planning* → Emploi du temps\n📚 *mes cours* → Classroom + ressources\n📝 *mes demandes* → Suivi demandes admin\n🗓️ *révision* → Planning de révision personnalisé\n🎯 *orientation* → Conseils selon vos résultats\n📖 *devoirs* → Échéances à venir\n\nQue voulez-vous faire ?";
        }

        // ── DEFAULT ───────────────────────────────────────────────────────
        return "Je n'ai pas bien compris. Voici quelques commandes rapides :\n\n• **mes notes** • **mes absences** • **mon planning**\n• **mes cours** • **révision** • **orientation**\n\nOu tapez **aide** pour la liste complète.";
    }

    /**
     * Helper: match any keyword in message
     */
    private function matches(string $msg, array $keywords): bool
    {
        foreach ($keywords as $kw) {
            if (str_contains($msg, $kw)) return true;
        }
        return false;
    }

    /**
     * Generate personalized revision plan based on notes + upcoming events
     */
    private function generateRevisionPlan($notes, $cahierTextes): string
    {
        $today = now();

        // Score each module: lower grade = higher priority
        $modules = [];
        foreach ($notes as $note) {
            if (!$note->module) continue;
            $avg = $note->cc1 !== null && $note->cc2 !== null && $note->examen !== null
                ? (($note->cc1 + $note->cc2) / 2 * 0.4) + ($note->examen * 0.6)
                : ($note->cc1 ?? $note->cc2 ?? $note->examen ?? 10);
            $modules[] = [
                'name'  => $note->module->name,
                'avg'   => round($avg, 1),
                'credits' => $note->module->credits ?? 2,
            ];
        }

        if (empty($modules)) {
            return "📅 **Planning de révision**\n\nJe n'ai pas encore accès à vos notes pour générer un planning personnalisé.\n\nVoici un planning général :\n\n• **Lundi** : Révision cours 1 (2h) + exercices\n• **Mardi** : Révision cours 2 (2h) + exercices\n• **Mercredi** : Rattrapage + TD\n• **Jeudi** : Révision cours 3 + fiches\n• **Vendredi** : Révision générale\n• **Samedi** : Annales + corrections\n• **Dimanche** : Repos mérité 😊\n\n💡 Utilisez la méthode **Pomodoro** : 25 min de travail, 5 min de pause.";
        }

        // Sort by priority: low grade first, high credits first
        usort($modules, fn($a, $b) => $a['avg'] <=> $b['avg']);

        $plan = "🗓️ **Planning de révision personnalisé**\n\nBasé sur vos résultats, voici vos priorités :\n\n";

        // Priority list
        $priority = 1;
        foreach ($modules as $m) {
            $emoji = $m['avg'] < 10 ? '🔴' : ($m['avg'] < 13 ? '🟡' : '🟢');
            $urgency = $m['avg'] < 10 ? '⚠️ PRIORITÉ HAUTE' : ($m['avg'] < 13 ? 'À renforcer' : 'Maintenir');
            $heures  = $m['avg'] < 10 ? 4 : ($m['avg'] < 13 ? 3 : 1);
            $plan .= "{$priority}. {$emoji} **{$m['name']}** — {$m['avg']}/20 ({$urgency})\n";
            $plan .= "   → {$heures}h/semaine recommandées\n\n";
            $priority++;
        }

        // Weekly schedule based on count
        $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $plan .= "📅 **Programme de la semaine :**\n\n";
        foreach ($days as $i => $day) {
            if (isset($modules[$i % count($modules)])) {
                $m = $modules[$i % count($modules)];
                $h = $m['avg'] < 10 ? '2h-3h' : '1h-2h';
                $activity = $i % 2 === 0 ? 'Cours + exercices' : 'TD + annales';
                $plan .= "• **{$day}** : {$m['name']} ({$h} — {$activity})\n";
            }
        }
        $plan .= "• **Dimanche** : Repos et révision légère 😴\n\n";

        // Tips
        $plan .= "💡 **Conseils :**\n";
        $plan .= "• Méthode Pomodoro : 25 min travail / 5 min pause\n";
        $plan .= "• Faites des fiches de révision par module\n";
        $plan .= "• Révisez avant de dormir pour mémoriser\n";
        $plan .= "• Consultez le Classroom pour les ressources\n\n";
        $plan .= "🔗 **[Voir mon Classroom →](" . route('etudiant.classroom.index') . ")** | **[Mes notes →](" . route('etudiant.notes.index') . ")**";

        return $plan;
    }

    private function generateNotesResponse($notes, $filiere)
    {
        if ($notes->isEmpty()) {
            return "Vous n'avez pas encore de notes enregistrées dans le système.";
        }

        $response = "Voici vos notes actuelles (Filière : {$filiere}) :\n\n";
        $totalCC1 = 0;
        $totalCC2 = 0;
        $totalExam = 0;
        $count = 0;

        foreach ($notes as $note) {
            $moduleName = $note->module ? $note->module->name : 'Module inconnu';
            $moyenne = (($note->cc1 + $note->cc2) / 2 * 0.4) + ($note->examen * 0.6);
            
            $response .= "- {$moduleName} :\n";
            $response .= "  CC1: {$note->cc1}/20 | CC2: {$note->cc2}/20 | Examen: {$note->examen}/20\n";
            $response .= "  Moyenne: " . number_format($moyenne, 2) . "/20\n\n";
            
            $totalCC1 += $note->cc1;
            $totalCC2 += $note->cc2;
            $totalExam += $note->examen;
            $count++;
        }

        $globalAvg = (($totalCC1 + $totalCC2) / 2 / $count * 0.4) + ($totalExam / $count * 0.6);
        $response .= "Moyenne générale: " . number_format($globalAvg, 2) . "/20";

        return $response;
    }

    private function generateOrientationResponse($notes, $filiere, $message)
    {
        if ($notes->isEmpty()) {
            return "Pour vous donner des conseils d'orientation, j'ai besoin de vos notes. Vos résultats académiques ne sont pas encore disponibles.";
        }

        // Détecter les préférences de l'étudiant dans le message
        $preferences = $this->extractPreferences($message);
        
        $bestModules = [];
        foreach ($notes as $note) {
            $moyenne = (($note->cc1 + $note->cc2) / 2 * 0.4) + ($note->examen * 0.6);
            $moduleName = $note->module ? $note->module->name : 'Module inconnu';
            $bestModules[] = ['name' => $moduleName, 'avg' => $moyenne];
        }

        // Trier par moyenne
        usort($bestModules, function($a, $b) {
            return $b['avg'] <=> $a['avg'];
        });

        $response = "🎯 **Conseils d'orientation**\n\n";
        
        if (!empty($preferences)) {
            $response .= "Basé sur vos intérêts en **{$preferences}** et vos résultats :\n\n";
        } else {
            $response .= "Basé sur vos résultats académiques :\n\n";
        }

        $topModules = array_slice($bestModules, 0, 3);
        $hasGoodGrades = false;

        foreach ($topModules as $module) {
            if ($module['avg'] >= 12) {
                $hasGoodGrades = true;
                $response .= "- **{$module['name']}** (" . number_format($module['avg'], 2) . "/20)\n";
                $response .= "  " . $this->getSpecialtyRecommendation($module['name'], $preferences) . "\n\n";
            }
        }

        if (!$hasGoodGrades) {
            $response .= "Continuez à travailler dur ! Améliorez vos notes pour débloquer des recommandations personnalisées.\n\n";
            $response .= "Conseils généraux :\n";
            $response .= "- Concentrez-vous sur les modules fondamentaux\n";
            $response .= "- Demandez de l'aide aux professeurs\n";
            $response .= "- Formez des groupes d'étude";
        }

        // Ajouter des conseils basés sur les préférences si exprimées
        if (!empty($preferences)) {
            $response .= "\n💡 **Basé sur vos intérêts en {$preferences}** :\n";
            $response .= $this->getInterestBasedAdvice($preferences);
        }

        return $response;
    }

    private function extractPreferences($message)
    {
        $preferences = [];
        $interests = [
            'data' => ['data', 'donnée', 'données', 'statistique', 'analyse'],
            'web' => ['web', 'site', 'internet', 'frontend', 'backend'],
            'mobile' => ['mobile', 'application', 'app', 'android', 'ios'],
            'security' => ['sécurité', 'sécurité', 'cyber', 'hack', 'réseau'],
            'ai' => ['ia', 'intelligence artificielle', 'machine learning', 'ml', 'ai'],
            'design' => ['design', 'ui', 'ux', 'interface', 'créatif'],
            'dev' => ['développ', 'programm', 'code', 'logiciel']
        ];

        foreach ($interests as $key => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($message, $keyword)) {
                    $preferences[] = $key;
                    break;
                }
            }
        }

        return !empty($preferences) ? implode(', ', $preferences) : '';
    }

    private function getSpecialtyRecommendation($moduleName, $preferences)
    {
        $moduleLower = strtolower($moduleName);
        
        // Si l'étudiant a exprimé des préférences, les prioriser
        if (!empty($preferences)) {
            if (str_contains($preferences, 'data') && (str_contains($moduleLower, 'base') || str_contains($moduleLower, 'donnée'))) {
                return "🌟 Parfait pour vous ! Spécialités recommandées : Data Science, Big Data, Business Intelligence";
            }
            if (str_contains($preferences, 'web') && str_contains($moduleLower, 'web')) {
                return "🌟 Excellent choix ! Spécialités recommandées : Full Stack Web, Frontend Engineering, UX/UI";
            }
            if (str_contains($preferences, 'security') && str_contains($moduleLower, 'réseau')) {
                return "🌟 Idéal ! Spécialités recommandées : Cybersécurité, Pentesting, Security Engineering";
            }
            if (str_contains($preferences, 'ai') && (str_contains($moduleLower, 'base') || str_contains($moduleLower, 'algo'))) {
                return "🌟 Top ! Spécialités recommandées : IA, Machine Learning, Deep Learning";
            }
        }

        // Recommandations par défaut basées sur le module
        if (str_contains($moduleLower, 'base') || str_contains($moduleLower, 'donnée')) {
            return "Spécialités recommandées : Data Science, Big Data, Intelligence Artificielle";
        } elseif (str_contains($moduleLower, 'développ') || str_contains($moduleLower, 'programm')) {
            return "Spécialités recommandées : Génie Logiciel, DevOps, Architecture Logicielle";
        } elseif (str_contains($moduleLower, 'réseau') || str_contains($moduleLower, 'sécurité')) {
            return "Spécialités recommandées : Cybersécurité, Administration Réseau, Cloud Computing";
        } elseif (str_contains($moduleLower, 'web') || str_contains($moduleLower, 'interface')) {
            return "Spécialités recommandées : Développement Web, UX/UI Design, Frontend Engineering";
        } elseif (str_contains($moduleLower, 'mobile')) {
            return "Spécialités recommandées : Mobile Development, Cross-Platform, App Engineering";
        } else {
            return "Continuez dans cette voie, vous avez un bon potentiel !";
        }
    }

    private function getInterestBasedAdvice($preferences)
    {
        $advice = '';
        
        if (str_contains($preferences, 'data')) {
            $advice .= "- Apprenez Python, R, SQL\n";
            $advice .= "- Maîtrisez les outils de visualisation (Tableau, Power BI)\n";
            $advice .= "- Travaillez sur des projets réels de data science\n";
        }
        if (str_contains($preferences, 'web')) {
            $advice .= "- Maîtrisez HTML, CSS, JavaScript\n";
            $advice .= "- Apprenez React, Vue.js ou Angular\n";
            $advice .= "- Créez un portfolio de projets web\n";
        }
        if (str_contains($preferences, 'mobile')) {
            $advice .= "- Apprenez Swift (iOS) ou Kotlin (Android)\n";
            $advice .= "- Explorez Flutter ou React Native\n";
            $advice .= "- Publiez vos apps sur les stores\n";
        }
        if (str_contains($preferences, 'security')) {
            $advice .= "- Apprenez les bases du réseau et des protocoles\n";
            $advice .= "- Pratiquez sur des plateformes comme HackTheBox\n";
            $advice .= "- Obtenez des certifications (CEH, OSCP)\n";
        }
        if (str_contains($preferences, 'ai')) {
            $advice .= "- Maîtrisez Python et les bibliothèques ML (TensorFlow, PyTorch)\n";
            $advice .= "- Apprenez les mathématiques derrière le ML\n";
            $advice .= "- Travaillez sur des projets d'IA réels\n";
        }
        if (str_contains($preferences, 'design')) {
            $advice .= "- Apprenez Figma, Adobe XD, Sketch\n";
            $advice .= "- Étudiez les principes UX/UI\n";
            $advice .= "- Créez un portfolio de designs\n";
        }
        if (str_contains($preferences, 'dev')) {
            $advice .= "- Maîtrisez plusieurs langages de programmation\n";
            $advice .= "- Apprenez les patterns de conception\n";
            $advice .= "- Contribuez à des projets open source\n";
        }

        return $advice ?: "- Explorez différents domaines pour trouver votre passion\n- Participez à des hackathons et projets\n- Rejoignez des communautés tech";
    }

    private function generateModulesResponse($notes)
    {
        if ($notes->isEmpty()) {
            return "Vous n'avez pas encore de modules enregistrés.";
        }

        $response = "Vos modules :\n";
        foreach ($notes as $note) {
            $moduleName = $note->module ? $note->module->name : 'Module inconnu';
            $credits = $note->module ? $note->module->credits : 0;
            $response .= "- {$moduleName} ({$credits} crédits)\n";
        }

        return $response;
    }

    private function generateAbsencesResponse($absences)
    {
        if ($absences->isEmpty()) {
            return "Vous n'avez aucune absence enregistrée. Continuez comme ça ! 🎉";
        }

        $totalAbsences = $absences->count();
        $justifiedCount = $absences->where('status', 'justifiée')->count();
        $unjustifiedCount = $totalAbsences - $justifiedCount;

        $response = "📋 **Vos absences** (Total: {$totalAbsences})\n\n";
        $response .= "Justifiées: {$justifiedCount} | Non justifiées: {$unjustifiedCount}\n\n";

        foreach ($absences as $absence) {
            $moduleName = $absence->module ? $absence->module->name : 'Module inconnu';
            $date = $absence->date->format('d/m/Y');
            $status = $absence->status ?? 'Non définie';
            $motif = $absence->motif ?? 'Non spécifié';
            
            $response .= "- {$moduleName} ({$date})\n";
            $response .= "  Statut: {$status}\n";
            if ($motif && $motif !== 'Non spécifié') {
                $response .= "  Motif: {$motif}\n";
            }
            $response .= "\n";
        }

        if ($unjustifiedCount > 0) {
            $response .= "⚠️ Attention: Vous avez {$unjustifiedCount} absence(s) non justifiée(s). Pensez à fournir les justificatifs.";
        }

        return $response;
    }

    private function generateDemandesResponse($demandes)
    {
        if ($demandes->isEmpty()) {
            return "Vous n'avez aucune demande en cours. Vous pouvez créer une demande depuis votre tableau de bord.";
        }

        $response = "📝 **Vos demandes** (Total: {$demandes->count()})\n\n";

        foreach ($demandes as $demande) {
            $type = $demande->type ?? 'Non spécifié';
            $subject = $demande->subject ?? 'Sans sujet';
            $status = $demande->status ?? 'En attente';
            $statusIcon = match($status) {
                'approuvée' => '✅',
                'refusée' => '❌',
                'en attente' => '⏳',
                default => '📌'
            };
            
            $response .= "{$statusIcon} **{$type}** : {$subject}\n";
            $response .= "   Statut: {$status}\n";
            
            if ($demande->admin_notes) {
                $response .= "   Note admin: {$demande->admin_notes}\n";
            }
            $response .= "\n";
        }

        return $response;
    }

    private function generatePlanningResponse($emploiDuTemps)
    {
        if ($emploiDuTemps->isEmpty()) {
            return "Aucun emploi du temps disponible pour votre groupe. Contactez l'administration pour plus d'informations.";
        }

        $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        $planning = [];

        foreach ($emploiDuTemps as $edt) {
            $dayName = $days[$edt->day_of_week - 1] ?? 'Jour inconnu';
            $moduleName = $edt->module ? $edt->module->name : 'Module inconnu';
            $salleName = $edt->salle ? $edt->salle->name : 'Salle inconnue';
            $profName = $edt->professeur ? $edt->professeur->name : 'Prof inconnu';
            $startTime = $edt->start_time->format('H:i');
            $endTime = $edt->end_time->format('H:i');
            $type = $edt->type ?? 'Cours';

            if (!isset($planning[$dayName])) {
                $planning[$dayName] = [];
            }
            $planning[$dayName][] = [
                'time' => "{$startTime}-{$endTime}",
                'module' => $moduleName,
                'salle' => $salleName,
                'prof' => $profName,
                'type' => $type
            ];
        }

        $response = "📅 **Votre emploi du temps**\n\n";
        
        foreach ($days as $day) {
            if (isset($planning[$day]) && !empty($planning[$day])) {
                $response .= "**{$day}**\n";
                foreach ($planning[$day] as $course) {
                    $response .= "  {$course['time']} - {$course['module']} ({$course['type']})\n";
                    $response .= "    Salle: {$course['salle']} | Prof: {$course['prof']}\n";
                }
                $response .= "\n";
            }
        }

        $response .= "💡 **Conseils d'organisation** :\n";
        $response .= "- Préparez vos cours la veille\n";
        $response .= "- Notez les dates de devoirs dans un agenda\n";
        $response .= "- Réservez du temps pour les révisions entre les cours\n";
        $response .= "- Prévoyez des pauses pour éviter la surcharge";

        return $response;
    }

    private function generateUpcomingResponse($cahierTextes)
    {
        if ($cahierTextes->isEmpty()) {
            return "Aucun devoir ou examen à venir dans les 30 derniers jours. Consultez régulièrement le cahier de textes pour les mises à jour.";
        }

        $response = "⏰ **Devoirs et échéances à venir**\n\n";

        $now = now();
        $upcoming = $cahierTextes->where('date', '>=', $now)->sortBy('date');

        if ($upcoming->isEmpty()) {
            $response = "Aucun devoir ou examen à venir dans les 30 prochains jours.\n\n";
            $response .= "Voici les derniers contenus du cahier de textes :\n\n";
            foreach ($cahierTextes->take(5) as $ct) {
                $moduleName = $ct->module ? $ct->module->name : 'Module inconnu';
                $date = $ct->date->format('d/m/Y');
                $response .= "- {$moduleName} ({$date})\n";
                if ($ct->devoirs) {
                    $response .= "  Devoirs: {$ct->devoirs}\n";
                }
                $response .= "\n";
            }
            return $response;
        }

        foreach ($upcoming as $ct) {
            $moduleName = $ct->module ? $ct->module->name : 'Module inconnu';
            $date = $ct->date->format('d/m/Y');
            $daysUntil = $now->diffInDays($ct->date, false);
            
            $urgency = '';
            if ($daysUntil <= 2) {
                $urgency = '🔴 URGENT';
            } elseif ($daysUntil <= 7) {
                $urgency = '🟡 Cette semaine';
            } else {
                $urgency = '🟢 À venir';
            }

            $response .= "{$urgency} - {$moduleName}\n";
            $response .= "  Date: {$date} (dans {$daysUntil} jours)\n";
            
            if ($ct->devoirs) {
                $response .= "  Devoirs: {$ct->devoirs}\n";
            }
            if ($ct->contenu) {
                $response .= "  Contenu: " . substr($ct->contenu, 0, 100) . "...\n";
            }
            $response .= "\n";
        }

        $response .= "💡 **Conseils de préparation** :\n";
        $response .= "- Commencez à réviser au moins 3 jours avant\n";
        $response .= "- Organisez votre temps par blocs de 25-30 minutes\n";
        $response .= "- Faites des pauses régulières (méthode Pomodoro)\n";
        $response .= "- Priorisez les devoirs urgents";

        return $response;
    }
}
