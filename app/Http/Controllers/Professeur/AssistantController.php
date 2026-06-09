<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Note;
use App\Models\Absence;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssistantController extends Controller
{
    public function message(Request $request): JsonResponse
    {
        $request->validate(['message' => 'required|string|max:2000']);

        $user    = Auth::user();
        $message = strtolower(trim($request->input('message')));

        $moduleIds = $user->modulesEnseignes()->pluck('modules.id');
        $modules   = $user->modulesEnseignes()->orderBy('name')->get();

        /* ── route to the right handler ── */
        $reply = match(true) {
            $this->matches($message, ['corriger','correction','corrige','fautes','erreur','reponse'])
                => $this->handleCorrection($message, $modules),

            $this->matches($message, ['genere','génère','crée','cree','nouveau tp','nouveau td','nouveau ds','creer tp','creer td','sujet'])
                => $this->handleGenerate($message, $modules),

            $this->matches($message, ['conseil','améliore','ameliore','mieux','problème pédagogique','pedagogie','méthode'])
                => $this->handlePedagogie($message, $modules),

            $this->matches($message, ['notes','moyenne','résultats','statistique','performance'])
                => $this->handleStats($moduleIds, $modules),

            $this->matches($message, ['absences','absent','présence','appel'])
                => $this->handleAbsences($moduleIds),

            $this->matches($message, ['demande','requête','attestation','étudiant demande'])
                => "Pour gérer les demandes de vos étudiants, rendez-vous dans la section **Demandes** de votre espace.\n\nJe peux vous aider à rédiger une réponse type ou analyser les demandes récurrentes. Que souhaitez-vous ?",

            $this->matches($message, ['bonjour','salut','hello','bonsoir','salam'])
                => $this->handleGreeting($user, $modules),

            $this->matches($message, ['aide','help','que peux-tu','commandes'])
                => $this->handleHelp(),

            default => $this->handleDefault($message),
        };

        return response()->json(['reply' => $reply]);
    }

    /* ═══════════════════════════════════════════════════
       HANDLERS
    ═══════════════════════════════════════════════════ */

    private function handleGreeting($user, $modules): string
    {
        $modList = $modules->take(3)->pluck('name')->join(', ');
        return "Bonjour **{$user->name}** ! Je suis votre assistant pédagogique IA.\n\n"
             . "Vos modules : *{$modList}*...\n\n"
             . "Je peux vous aider à :\n"
             . "• **Corriger** des copies (tp, td, ds)\n"
             . "• **Générer** des sujets de TP/TD originaux\n"
             . "• Donner des **conseils pédagogiques**\n"
             . "• Analyser les **statistiques** de vos classes\n"
             . "• Rédiger des **feedbacks** pour vos étudiants\n\n"
             . "Essayez : *\"Génère un TP sur les algorithmes de tri\"*";
    }

    private function handleHelp(): string
    {
        return "**Commandes disponibles :**\n\n"
             . "📝 *corriger une copie* → Je vous aide à identifier les erreurs et rédiger le corrigé\n"
             . "📄 *génère un TP sur [sujet]* → Sujet complet avec énoncé et barème\n"
             . "📊 *stats de mes cours* → Moyennes et analyse des performances\n"
             . "❌ *absences* → Bilan des présences\n"
             . "💡 *conseils pédagogiques* → Suggestions pour améliorer l'enseignement\n"
             . "📬 *demandes étudiants* → Aide pour les demandes administratives\n\n"
             . "Ou décrivez simplement votre besoin !";
    }

    private function handleCorrection(string $message, $modules): string
    {
        /* Detect subject from message */
        $subject = $this->detectSubject($message, $modules);

        if (str_contains($message, 'tri') || str_contains($message, 'sort')) {
            return $this->correctionTriRapide();
        }
        if (str_contains($message, 'sql') || str_contains($message, 'base de données') || str_contains($message, 'bdd')) {
            return $this->correctionSQL();
        }
        if (str_contains($message, 'réseau') || str_contains($message, 'ip') || str_contains($message, 'tcp')) {
            return $this->correctionReseaux();
        }
        if (str_contains($message, 'marketing') || str_contains($message, 'mix') || str_contains($message, '4p')) {
            return $this->correctionMarketing();
        }
        if (str_contains($message, 'anatomie') || str_contains($message, 'dent') || str_contains($message, 'paro')) {
            return $this->correctionAnatomieDentaire();
        }

        return "Pour corriger une copie, décrivez-moi :\n\n"
             . "1️⃣ **Le sujet** (ex: *\"TP sur le tri rapide\"*)\n"
             . "2️⃣ **La réponse de l'étudiant** que vous voulez analyser\n\n"
             . "Exemples de corrections disponibles :\n"
             . "• *\"corriger TP tri rapide\"*\n"
             . "• *\"corriger TD SQL requêtes\"*\n"
             . "• *\"corriger DS réseaux informatiques\"*\n"
             . "• *\"corriger TP marketing 4P\"*\n\n"
             . "Module détecté : **{$subject}**";
    }

    private function handleGenerate(string $message, $modules): string
    {
        if (str_contains($message, 'tri') || str_contains($message, 'algo') || str_contains($message, 'algorithmique')) {
            return $this->generateTPAlgorithmique();
        }
        if (str_contains($message, 'sql') || str_contains($message, 'base') || str_contains($message, 'bdd')) {
            return $this->generateTPBasesDonnees();
        }
        if (str_contains($message, 'réseau') || str_contains($message, 'tcp') || str_contains($message, 'ip')) {
            return $this->generateTPReseaux();
        }
        if (str_contains($message, 'marketing') || str_contains($message, 'commerce') || str_contains($message, 'business')) {
            return $this->generateTDMarketing();
        }
        if (str_contains($message, 'finance') || str_contains($message, 'comptabilité') || str_contains($message, 'bilan')) {
            return $this->generateTDFinance();
        }
        if (str_contains($message, 'architecture') || str_contains($message, 'construction') || str_contains($message, 'bâtiment')) {
            return $this->generateTDArchitecture();
        }
        if (str_contains($message, 'web') || str_contains($message, 'html') || str_contains($message, 'css') || str_contains($message, 'php')) {
            return $this->generateTPWeb();
        }
        if (str_contains($message, 'génie civil') || str_contains($message, 'béton') || str_contains($message, 'structure')) {
            return $this->generateTDGenieCivil();
        }

        $modList = $modules->take(5)->pluck('name')->join(', ');
        return "Je peux générer un sujet pour n'importe lequel de vos modules :\n\n**{$modList}...**\n\n"
             . "Précisez le sujet, par exemple :\n"
             . "• *\"génère un TP sur les algorithmes de tri\"*\n"
             . "• *\"génère un TD sur les bases de données SQL\"*\n"
             . "• *\"génère un sujet de DS réseaux informatiques\"*\n"
             . "• *\"génère un TD marketing mix 4P\"*";
    }

    private function handlePedagogie(string $message, $modules): string
    {
        return "**Conseils pédagogiques personnalisés** pour vos modules :\n\n"
             . "**Méthodes actives recommandées :**\n"
             . "• **Classe inversée** — envoyez la théorie en vidéo/PDF avant le cours, utilisez le temps en salle pour les exercices difficiles\n"
             . "• **Peer learning** — faites travailler les étudiants en binômes pour corriger les TP entre eux\n"
             . "• **Quiz de début de cours** — 5 min de questions flash pour ancrer les connaissances précédentes\n\n"
             . "**Pour améliorer les résultats :**\n"
             . "• Identifiez les 3 erreurs les plus fréquentes dans les copies et créez un exercice ciblé\n"
             . "• Proposez des **corrigés annotés** avec explication des erreurs communes\n"
             . "• Divisez les TP longs en jalons intermédiaires avec validation étape par étape\n\n"
             . "**Pour la participation :**\n"
             . "• Posez des questions ouvertes et attendez 10 secondes avant de répondre\n"
             . "• Utilisez le Classroom pour publier des questions entre les séances\n"
             . "• Créez des groupes de 3-4 pour les projets, avec rotation des rôles\n\n"
             . "Voulez-vous des conseils spécifiques pour un module ou un type d'exercice ?";
    }

    private function handleStats($moduleIds, $modules): string
    {
        $totalStudents = \App\Models\User::where('role','etudiant')
            ->whereHas('groupes', fn($q) => $q->whereIn('module_id', $moduleIds))
            ->distinct()->count();

        $notes = Note::whereIn('module_id', $moduleIds)->whereNotNull('examen')->get();
        $avg   = $notes->isEmpty() ? null : round($notes->avg(fn($n) => (($n->cc1 + $n->cc2) / 2 * 0.4) + ($n->examen * 0.6)), 2);
        $below = $notes->filter(fn($n) => (($n->cc1 + $n->cc2) / 2 * 0.4) + ($n->examen * 0.6) < 10)->count();

        $reply  = "**Statistiques de vos classes**\n\n";
        $reply .= "• Étudiants suivis : **{$totalStudents}**\n";
        $reply .= "• Modules enseignés : **{$modules->count()}**\n";
        if ($avg !== null) {
            $reply .= "• Moyenne générale : **{$avg}/20**\n";
            $reply .= "• Étudiants en difficulté (< 10) : **{$below}**\n";
        }
        $reply .= "\n**Recommandation :**\n";
        if ($avg !== null && $avg < 10) {
            $reply .= "La moyenne est inférieure à 10. Envisagez une séance de révision collective ou des exercices de remédiation ciblés.";
        } elseif ($avg !== null && $avg >= 14) {
            $reply .= "Excellente moyenne ! Vous pouvez élever le niveau avec des exercices avancés ou des projets de recherche.";
        } else {
            $reply .= "Niveau satisfaisant. Pour progresser, identifiez les modules les plus faibles et renforcez-les en priorité.";
        }
        return $reply;
    }

    private function handleAbsences($moduleIds): string
    {
        $total   = Absence::whereIn('module_id', $moduleIds)->count();
        $unjust  = Absence::whereIn('module_id', $moduleIds)->where('status','non justifié')->count();
        $pending = Absence::whereIn('module_id', $moduleIds)->where('status','en_attente')->count();

        return "**Bilan des absences**\n\n"
             . "• Total enregistrées : **{$total}**\n"
             . "• Non justifiées : **{$unjust}**\n"
             . "• En attente de traitement : **{$pending}**\n\n"
             . ($unjust > 0
                ? "**Action recommandée** : Contactez les {$unjust} étudiant(s) avec des absences non justifiées. Un mail de relance peut être envoyé via le Classroom."
                : "Toutes les absences sont traitées. Bon travail !");
    }

    private function handleDefault(string $message): string
    {
        return "Je n'ai pas bien compris votre demande. Voici ce que je sais faire :\n\n"
             . "📝 *corriger un TP/TD/DS* → analyse et corrigé type\n"
             . "📄 *générer un TP sur [sujet]* → sujet complet avec barème\n"
             . "📊 *mes statistiques* → bilan des résultats\n"
             . "❌ *absences* → bilan des présences\n"
             . "💡 *conseils pédagogiques* → méthodes d'enseignement\n\n"
             . "Soyez plus précis sur votre besoin, je ferai de mon mieux !";
    }

    /* ═══════════════════════════════════════════════════
       CORRECTION TEMPLATES
    ═══════════════════════════════════════════════════ */

    private function correctionTriRapide(): string
    {
        return "**Correction type — TP Algorithmique : Tri Rapide**\n\n"
             . "**Erreurs fréquentes à vérifier :**\n\n"
             . "1️⃣ **Choix du pivot** — L'erreur classique est de toujours choisir le premier élément comme pivot. Recommandez le pivot médian ou aléatoire pour éviter O(n²) sur un tableau déjà trié.\n\n"
             . "2️⃣ **Condition d'arrêt** — Vérifier que la récursion s'arrête bien quand `gauche >= droite`. Un oubli provoque un dépassement de pile.\n\n"
             . "3️⃣ **Partition** — La zone de partition doit modifier le tableau *en place*. Erreur fréquente : créer un nouveau tableau à chaque appel (complexité spatiale O(n) inutile).\n\n"
             . "4️⃣ **Complexité** — Si l'étudiant annonce O(n log n) sans préciser que c'est le cas *moyen*, pénaliser légèrement. Le pire cas est O(n²).\n\n"
             . "**Barème suggéré (/20) :**\n"
             . "• Code fonctionnel : 8 pts\n"
             . "• Complexité justifiée : 4 pts\n"
             . "• Tests avec cas limites : 4 pts\n"
             . "• Commentaires/clarté : 4 pts\n\n"
             . "**Feedback type pour copie insuffisante :**\n"
             . "*\"Votre implémentation fonctionne pour les cas simples mais ne gère pas le cas d'un tableau déjà trié. Révisez le chapitre 3.2 sur les stratégies de choix du pivot.\"*";
    }

    private function correctionSQL(): string
    {
        return "**Correction type — TD Bases de Données : Requêtes SQL**\n\n"
             . "**Erreurs fréquentes à vérifier :**\n\n"
             . "1️⃣ **JOIN sans condition** — `SELECT * FROM A, B` sans `WHERE` produit un produit cartésien. L'étudiant doit utiliser `JOIN ... ON`.\n\n"
             . "2️⃣ **GROUP BY incomplet** — Toutes les colonnes du SELECT non agrégées doivent être dans GROUP BY. Erreur très fréquente.\n\n"
             . "3️⃣ **WHERE vs HAVING** — HAVING filtre après agrégation, WHERE avant. Confusion fréquente avec `COUNT(*)`.\n\n"
             . "4️⃣ **Sous-requêtes inefficaces** — Une sous-requête dans WHERE peut souvent être remplacée par un JOIN plus performant.\n\n"
             . "5️⃣ **NULL** — Oubli de `IS NULL` / `IS NOT NULL`. L'opérateur `= NULL` ne fonctionne pas en SQL.\n\n"
             . "**Barème suggéré (/20) :**\n"
             . "• Requêtes simples (SELECT/WHERE/ORDER BY) : 6 pts\n"
             . "• Jointures : 6 pts\n"
             . "• Agrégations (GROUP BY/HAVING) : 4 pts\n"
             . "• Sous-requêtes : 4 pts\n\n"
             . "**Conseil** : Faites tester les requêtes sur une BD réelle (MySQL/PostgreSQL) plutôt que sur papier.";
    }

    private function correctionReseaux(): string
    {
        return "**Correction type — TD Réseaux : Adressage IP et TCP**\n\n"
             . "**Erreurs fréquentes à vérifier :**\n\n"
             . "1️⃣ **Calcul de sous-réseau** — Vérifier que l'étudiant applique bien l'opération AND bit-à-bit entre IP et masque. Erreur fréquente sur les masques CIDR (/26, /27...).\n\n"
             . "2️⃣ **Adresse de réseau vs broadcast** — L'adresse réseau a tous les bits host à 0, le broadcast à 1. Souvent inversé.\n\n"
             . "3️⃣ **Modèle OSI** — Confusion entre couche 3 (réseau/IP) et couche 4 (transport/TCP). TCP est bien à la couche 4.\n\n"
             . "4️⃣ **Handshake TCP** — La poignée de main à 3 voies : SYN → SYN-ACK → ACK. Ordre souvent erroné.\n\n"
             . "**Barème suggéré (/20) :**\n"
             . "• Adressage IPv4 et sous-réseaux : 8 pts\n"
             . "• Modèle OSI/TCP-IP : 4 pts\n"
             . "• Protocoles (TCP/UDP/ICMP) : 4 pts\n"
             . "• Routage statique : 4 pts";
    }

    private function correctionMarketing(): string
    {
        return "**Correction type — TD Marketing : Mix Marketing 4P**\n\n"
             . "**Erreurs fréquentes à vérifier :**\n\n"
             . "1️⃣ **Confusion Prix/Valeur** — Le prix n'est pas la valeur perçue. L'étudiant doit distinguer stratégie de prix (écrémage, pénétration) de la valeur client.\n\n"
             . "2️⃣ **Distribution omnicanale** — Mentionner uniquement la distribution physique en 2026 est insuffisant. Le digital (e-commerce, marketplace) est obligatoire.\n\n"
             . "3️⃣ **Communication vs Promotion** — La promotion est une *composante* de la communication (publicité, RP, promotion des ventes, etc.).\n\n"
             . "4️⃣ **Cohérence du mix** — Un produit premium avec un prix bas crée une incohérence. Vérifier la cohérence globale du mix proposé.\n\n"
             . "**Barème suggéré (/20) :**\n"
             . "• Définition et composantes du mix : 4 pts\n"
             . "• Analyse critique du cas d'entreprise : 8 pts\n"
             . "• Propositions d'amélioration justifiées : 6 pts\n"
             . "• Expression écrite et structure : 2 pts";
    }

    private function correctionAnatomieDentaire(): string
    {
        return "**Correction type — TP Anatomie Dentaire**\n\n"
             . "**Erreurs fréquentes à vérifier :**\n\n"
             . "1️⃣ **Nomenclature FDI** — Le système de numérotation FDI (11-48) est standard. Confusions fréquentes avec le système américain (1-32).\n\n"
             . "2️⃣ **Surfaces dentaires** — Mésial/distal/vestibulaire/lingual/occlusal souvent confondus, surtout pour les dents postérieures.\n\n"
             . "3️⃣ **Jonction amélo-cémentaire** — Bien distinguer l'émail (couronne) du cément (racine). La JAC est le repère clinique fondamental.\n\n"
             . "**Barème suggéré (/20) :**\n"
             . "• Identification des dents sur schéma : 6 pts\n"
             . "• Nomenclature correcte : 4 pts\n"
             . "• Description morphologique : 6 pts\n"
             . "• Schéma légendé : 4 pts";
    }

    /* ═══════════════════════════════════════════════════
       GENERATION TEMPLATES — Vrais sujets
    ═══════════════════════════════════════════════════ */

    private function generateTPAlgorithmique(): string
    {
        return "**TP Algorithmique — Algorithmes de Tri**\n"
             . "*Durée : 2h | Niveau : L2 | Coefficient : 2*\n\n"
             . "---\n\n"
             . "**Partie 1 — Tri par insertion (6 pts)**\n\n"
             . "Soit le tableau T = [64, 34, 25, 12, 22, 11, 90]\n\n"
             . "1.1 Déroulez manuellement le tri par insertion sur T. Montrez l'état du tableau après chaque itération. *(2 pts)*\n\n"
             . "1.2 Implémentez l'algorithme en Python ou C. *(2 pts)*\n\n"
             . "1.3 Analysez la complexité temporelle dans le meilleur cas, le cas moyen et le pire cas. *(2 pts)*\n\n"
             . "---\n\n"
             . "**Partie 2 — Tri rapide / QuickSort (8 pts)**\n\n"
             . "2.1 Décrivez le principe *diviser pour régner* appliqué au tri rapide. *(2 pts)*\n\n"
             . "2.2 Choisissez le pivot comme le *dernier élément*. Partitionnez T = [38, 27, 43, 3, 9, 82, 10] et donnez les sous-tableaux obtenus. *(2 pts)*\n\n"
             . "2.3 Implémentez le tri rapide récursif. *(3 pts)*\n\n"
             . "2.4 Quel est le pire cas pour QuickSort ? Proposez une stratégie pour l'éviter. *(1 pt)*\n\n"
             . "---\n\n"
             . "**Partie 3 — Comparaison (6 pts)**\n\n"
             . "3.1 Remplissez le tableau comparatif suivant :\n\n"
             . "| Algorithme | Meilleur cas | Cas moyen | Pire cas | Stable |\n"
             . "|---|---|---|---|---|\n"
             . "| Tri bulle | ? | ? | ? | ? |\n"
             . "| Tri par insertion | ? | ? | ? | ? |\n"
             . "| Tri rapide | ? | ? | ? | ? |\n"
             . "| Tri fusion | ? | ? | ? | ? |\n\n"
             . "3.2 Pour un tableau de 10⁶ éléments presque trié, quel algorithme recommandez-vous ? Justifiez. *(2 pts)*\n\n"
             . "---\n"
             . "**Barème total : /20** | Tout algorithme doit être testé avec au moins 3 jeux de données.";
    }

    private function generateTPBasesDonnees(): string
    {
        return "**TP Bases de Données — Requêtes SQL avancées**\n"
             . "*Durée : 2h | Niveau : L2 | Coefficient : 2*\n\n"
             . "---\n\n"
             . "**Contexte** : Vous disposez d'une base de données d'une librairie avec les tables :\n"
             . "- `livres(id, titre, prix, stock, auteur_id, categorie_id)`\n"
             . "- `auteurs(id, nom, prenom, nationalite)`\n"
             . "- `categories(id, libelle)`\n"
             . "- `commandes(id, client_id, date_commande, montant_total)`\n"
             . "- `lignes_commande(commande_id, livre_id, quantite, prix_unitaire)`\n"
             . "- `clients(id, nom, email, ville)`\n\n"
             . "---\n\n"
             . "**Partie 1 — Requêtes de base (6 pts)**\n\n"
             . "1.1 Listez tous les livres dont le prix est entre 15 et 50 €, triés par prix décroissant. *(1 pt)*\n\n"
             . "1.2 Affichez le nom et prénom des auteurs français ou marocains. *(1 pt)*\n\n"
             . "1.3 Combien de livres sont en rupture de stock (stock = 0) ? *(1 pt)*\n\n"
             . "1.4 Affichez les 5 livres les plus chers avec leur auteur. *(3 pts)*\n\n"
             . "---\n\n"
             . "**Partie 2 — Jointures (6 pts)**\n\n"
             . "2.1 Affichez pour chaque commande : le nom du client, la date et le montant total. *(2 pts)*\n\n"
             . "2.2 Listez tous les livres commandés au moins une fois, avec le total des exemplaires vendus. *(2 pts)*\n\n"
             . "2.3 Trouvez les clients qui n'ont jamais passé de commande (LEFT JOIN + IS NULL). *(2 pts)*\n\n"
             . "---\n\n"
             . "**Partie 3 — Agrégations et sous-requêtes (8 pts)**\n\n"
             . "3.1 Pour chaque catégorie, affichez le nombre de livres et le prix moyen. Filtrez les catégories avec plus de 10 livres. *(3 pts)*\n\n"
             . "3.2 Quel est le client ayant dépensé le plus ? Affichez son nom et le total. *(2 pts)*\n\n"
             . "3.3 Listez les livres dont le prix est supérieur à la moyenne de leur catégorie. *(3 pts)*\n\n"
             . "---\n"
             . "**Barème total : /20** | Écrivez les requêtes dans un fichier .sql commenté.";
    }

    private function generateTPReseaux(): string
    {
        return "**TP Réseaux — Adressage IPv4 et Sous-réseaux**\n"
             . "*Durée : 1h30 | Niveau : L2 | Coefficient : 1.5*\n\n"
             . "---\n\n"
             . "**Exercice 1 — Calcul de sous-réseaux (8 pts)**\n\n"
             . "Soit le réseau 192.168.10.0/24 à diviser en 6 sous-réseaux de taille égale.\n\n"
             . "1.1 Quel masque de sous-réseau utiliser ? Justifiez. *(2 pts)*\n\n"
             . "1.2 Donnez pour chaque sous-réseau : adresse réseau, adresse broadcast, plage d'hôtes utilisables. *(4 pts)*\n\n"
             . "1.3 Combien d'hôtes peut accueillir chaque sous-réseau ? *(2 pts)*\n\n"
             . "---\n\n"
             . "**Exercice 2 — Routage (6 pts)**\n\n"
             . "Un routeur possède les interfaces :\n"
             . "- eth0 : 10.0.1.1/24\n"
             . "- eth1 : 10.0.2.1/24\n"
             . "- eth2 : 172.16.0.1/16\n\n"
             . "2.1 Vers quelle interface sera routé un paquet destiné à 10.0.1.50 ? *(1 pt)*\n\n"
             . "2.2 Vers quelle interface sera routé un paquet destiné à 172.16.100.5 ? *(1 pt)*\n\n"
             . "2.3 Dessinez la topologie réseau correspondante. *(2 pts)*\n\n"
             . "2.4 Expliquez la différence entre routage statique et dynamique. *(2 pts)*\n\n"
             . "---\n\n"
             . "**Exercice 3 — Protocoles (6 pts)**\n\n"
             . "3.1 Expliquez le handshake TCP en 3 étapes avec un schéma. *(3 pts)*\n\n"
             . "3.2 Dans quels cas utilise-t-on UDP plutôt que TCP ? Donnez 2 exemples. *(2 pts)*\n\n"
             . "3.3 Quel est le rôle du protocole ARP ? *(1 pt)*\n\n"
             . "---\n"
             . "**Barème total : /20**";
    }

    private function generateTDMarketing(): string
    {
        return "**TD Marketing — Étude de cas : Lancement d'une application mobile**\n"
             . "*Durée : 1h30 | Niveau : L2 | Coefficient : 1.5*\n\n"
             . "---\n\n"
             . "**Contexte** : La startup *EduMa* veut lancer une application de cours particuliers en ligne ciblant les lycéens marocains (15-18 ans). Le budget marketing est de 500 000 MAD/an.\n\n"
             . "---\n\n"
             . "**Partie 1 — Analyse du marché (5 pts)**\n\n"
             . "1.1 Réalisez une analyse SWOT d'EduMa en identifiant 3 éléments pour chaque composante. *(4 pts)*\n\n"
             . "1.2 Qui sont les 2 principaux concurrents ? Quelle est leur stratégie de différenciation ? *(1 pt)*\n\n"
             . "---\n\n"
             . "**Partie 2 — Mix Marketing 4P (10 pts)**\n\n"
             . "2.1 **Produit** (2 pts) : Définissez les fonctionnalités core de l'application. Quelle stratégie de gamme (freemium, abonnement) recommandez-vous ?\n\n"
             . "2.2 **Prix** (2 pts) : Proposez une grille tarifaire adaptée au pouvoir d'achat des familles marocaines. Justifiez votre choix entre écrémage et pénétration.\n\n"
             . "2.3 **Distribution** (3 pts) : Quels canaux de distribution utiliser (App Store, Google Play, web, partenariats écoles) ? Comment gérer la présence omnicanale ?\n\n"
             . "2.4 **Communication** (3 pts) : Proposez un plan de communication sur 3 mois avec budget réparti. Quels influenceurs ou ambassadeurs cibler ?\n\n"
             . "---\n\n"
             . "**Partie 3 — Indicateurs de performance (5 pts)**\n\n"
             . "3.1 Définissez 5 KPIs pour mesurer le succès du lancement. *(3 pts)*\n\n"
             . "3.2 Quel est votre objectif de CAC (Coût d'Acquisition Client) et LTV (Valeur Vie Client) ? *(2 pts)*\n\n"
             . "---\n"
             . "**Barème total : /20** | Travail en binômes autorisé. Présentation orale de 5 min.";
    }

    private function generateTDFinance(): string
    {
        return "**TD Finance d'Entreprise — Analyse de bilan et rentabilité**\n"
             . "*Durée : 2h | Niveau : Master 1 | Coefficient : 2*\n\n"
             . "---\n\n"
             . "**Contexte** : Vous disposez des états financiers de la société ATLAS SA (exercice N).\n\n"
             . "**Bilan simplifié (en kMAD) :**\n"
             . "| Actif | Montant | Passif | Montant |\n"
             . "|---|---|---|---|\n"
             . "| Immobilisations nettes | 4 500 | Capital | 3 000 |\n"
             . "| Stocks | 800 | Réserves | 1 200 |\n"
             . "| Créances clients | 650 | Résultat net | 350 |\n"
             . "| Trésorerie | 200 | Dettes LT | 1 800 |\n"
             . "| | | Dettes fournisseurs | 600 |\n"
             . "| **Total** | **6 150** | **Total** | **6 150** |\n\n"
             . "**Compte de résultat :** CA = 8 200 | Charges exploitation = 7 100 | Charges financières = 180 | IS (30%) = calculer\n\n"
             . "---\n\n"
             . "**Partie 1 — Analyse du bilan fonctionnel (8 pts)**\n\n"
             . "1.1 Calculez le Fonds de Roulement (FR), le Besoin en Fonds de Roulement (BFR) et la Trésorerie Nette. *(4 pts)*\n\n"
             . "1.2 Interprétez l'équilibre financier de l'entreprise. *(2 pts)*\n\n"
             . "1.3 Calculez le ratio de liquidité générale et d'endettement. *(2 pts)*\n\n"
             . "---\n\n"
             . "**Partie 2 — Rentabilité (6 pts)**\n\n"
             . "2.1 Calculez le résultat d'exploitation, le résultat financier et le résultat net après IS. *(3 pts)*\n\n"
             . "2.2 Calculez ROE (Return on Equity) et ROA. Interprétez. *(3 pts)*\n\n"
             . "---\n\n"
             . "**Partie 3 — Recommandations (6 pts)**\n\n"
             . "3.1 Quels sont les 2 principaux risques financiers identifiés ? *(2 pts)*\n\n"
             . "3.2 L'entreprise envisage un investissement de 1 000 kMAD financé à 60% par emprunt (taux 5%). Analysez l'effet de levier. *(4 pts)*\n\n"
             . "---\n"
             . "**Barème total : /20**";
    }

    private function generateTDArchitecture(): string
    {
        return "**TD Architecture — Analyse d'un projet de logement collectif**\n"
             . "*Durée : 3h | Niveau : L3 Architecture | Coefficient : 3*\n\n"
             . "---\n\n"
             . "**Contexte** : Un promoteur immobilier vous confie l'étude préliminaire d'un immeuble de 6 étages (R+5) à Fès, dans un quartier résidentiel.\n\n"
             . "**Données du programme :**\n"
             . "- Terrain : 800 m² (20m × 40m)\n"
             . "- COS autorisé : 2.5 | CES : 0.6\n"
             . "- 24 appartements : 8 T2 (55m²) + 12 T3 (80m²) + 4 T4 (110m²)\n"
             . "- 1 commerce au RDC (120m²)\n"
             . "- Parking souterrain : 30 places\n\n"
             . "---\n\n"
             . "**Partie 1 — Vérification réglementaire (5 pts)**\n\n"
             . "1.1 Calculez la Surface de Plancher (SP) totale maximale autorisée par le COS. *(1 pt)*\n\n"
             . "1.2 Vérifiez si le programme est compatible avec le COS et le CES. Justifiez. *(2 pts)*\n\n"
             . "1.3 Quelle est l'emprise au sol maximale du bâtiment ? *(1 pt)*\n\n"
             . "1.4 Proposez une répartition des surfaces par niveau. *(1 pt)*\n\n"
             . "---\n\n"
             . "**Partie 2 — Organisation spatiale (8 pts)**\n\n"
             . "2.1 Dessinez un plan de masse schématique montrant l'implantation du bâtiment sur la parcelle. Respectez les retraits (3m en façade, 2m en mitoyens). *(3 pts)*\n\n"
             . "2.2 Proposez l'organisation d'un niveau courant avec la distribution des appartements, les circulations verticales et les gaines. *(3 pts)*\n\n"
             . "2.3 Justifiez vos choix d'orientation (ensoleillement, vents dominants). *(2 pts)*\n\n"
             . "---\n\n"
             . "**Partie 3 — Développement durable (7 pts)**\n\n"
             . "3.1 Proposez 3 mesures passives pour améliorer la performance énergétique (isolation, ventilation, protections solaires). *(3 pts)*\n\n"
             . "3.2 Quels matériaux locaux préconisez-vous ? Justifiez par rapport aux performances thermiques. *(2 pts)*\n\n"
             . "3.3 Comment intégrer la collecte des eaux pluviales dans le projet ? *(2 pts)*\n\n"
             . "---\n"
             . "**Barème total : /20** | Rendu : plans A3 + note de 2 pages maximum.";
    }

    private function generateTPWeb(): string
    {
        return "**TP Développement Web — Application de gestion de bibliothèque**\n"
             . "*Durée : 3h | Niveau : L2 | Coefficient : 2*\n\n"
             . "---\n\n"
             . "**Objectif** : Développer une application web simple de gestion d'une bibliothèque universitaire avec HTML/CSS/JS et PHP/MySQL.\n\n"
             . "---\n\n"
             . "**Partie 1 — Interface (6 pts)**\n\n"
             . "1.1 Créez une page d'accueil avec :\n"
             . "- Navbar responsive (HTML/CSS)\n"
             . "- Liste de 10 livres sous forme de cards avec image, titre, auteur, disponibilité\n"
             . "- Barre de recherche fonctionnelle en JavaScript (filtre en temps réel) *(4 pts)*\n\n"
             . "1.2 Ajoutez un formulaire d'ajout de livre avec validation HTML5 (titre, auteur, ISBN, année). *(2 pts)*\n\n"
             . "---\n\n"
             . "**Partie 2 — Base de données (6 pts)**\n\n"
             . "2.1 Créez la base de données `bibliotheque` avec les tables `livres` et `emprunts`. Définissez les clés primaires et étrangères. *(2 pts)*\n\n"
             . "2.2 En PHP/PDO, récupérez et affichez les livres depuis la BD. Sécurisez contre les injections SQL. *(2 pts)*\n\n"
             . "2.3 Implémentez l'ajout d'un livre via le formulaire (POST + INSERT). *(2 pts)*\n\n"
             . "---\n\n"
             . "**Partie 3 — Fonctionnalités avancées (8 pts)**\n\n"
             . "3.1 Ajoutez la fonctionnalité d'emprunt : un étudiant peut emprunter un livre disponible (mise à jour du statut). *(3 pts)*\n\n"
             . "3.2 Créez une page de statistiques affichant avec Chart.js : nombre de livres par catégorie (graphique en barres) et taux d'emprunt. *(3 pts)*\n\n"
             . "3.3 Ajoutez une authentification simple (login/logout) avec sessions PHP. *(2 pts)*\n\n"
             . "---\n"
             . "**Barème total : /20** | Rendu : dossier ZIP avec code source + fichier SQL + README.";
    }

    private function generateTDGenieCivil(): string
    {
        return "**TD Génie Civil — Calcul d'une poutre en béton armé**\n"
             . "*Durée : 2h | Niveau : L2 | Coefficient : 2*\n\n"
             . "---\n\n"
             . "**Données** : Une poutre rectangulaire simplement appuyée supporte une charge uniformément répartie.\n"
             . "- Portée : L = 6 m\n"
             . "- Charge permanente : G = 15 kN/m (y compris poids propre)\n"
             . "- Charge d'exploitation : Q = 10 kN/m\n"
             . "- Béton : fc28 = 25 MPa | Acier : fe = 400 MPa\n"
             . "- Section : b = 25 cm | h = 50 cm | d = 45 cm (hauteur utile)\n\n"
             . "---\n\n"
             . "**Partie 1 — Actions et sollicitations (6 pts)**\n\n"
             . "1.1 Calculez la combinaison d'actions ELU : 1.35G + 1.5Q. *(1 pt)*\n\n"
             . "1.2 Calculez le moment max en travée Mu et l'effort tranchant max Vu. *(2 pts)*\n\n"
             . "1.3 Tracez les diagrammes M et V. *(3 pts)*\n\n"
             . "---\n\n"
             . "**Partie 2 — Calcul des armatures longitudinales (7 pts)**\n\n"
             . "2.1 Calculez le moment réduit μ = Mu / (b × d² × fcd). *(2 pts)*\n\n"
             . "2.2 Déterminez α et z (levier interne). *(2 pts)*\n\n"
             . "2.3 Calculez la section d'acier As nécessaire. Choisissez les barres (HA). *(3 pts)*\n\n"
             . "---\n\n"
             . "**Partie 3 — Armatures transversales (7 pts)**\n\n"
             . "3.1 Vérifiez si les armatures transversales sont nécessaires (contrainte de cisaillement). *(2 pts)*\n\n"
             . "3.2 Calculez l'espacement des cadres Φ8 mm. *(3 pts)*\n\n"
             . "3.3 Dessinez une coupe transversale avec les armatures. *(2 pts)*\n\n"
             . "---\n"
             . "**Barème total : /20** | Appliquer les règles BAEL 99.";
    }

    /* ═══════════════════════════════════════════════════
       HELPERS
    ═══════════════════════════════════════════════════ */

    private function matches(string $msg, array $keywords): bool
    {
        foreach ($keywords as $kw) {
            if (str_contains($msg, $kw)) return true;
        }
        return false;
    }

    private function detectSubject(string $message, $modules): string
    {
        foreach ($modules as $module) {
            if (str_contains($message, strtolower($module->name))) {
                return $module->name;
            }
        }
        return 'Module non détecté — précisez le module concerné';
    }
}
