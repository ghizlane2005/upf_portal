<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Absence;
use App\Models\CahierTexte;
use App\Models\ClassroomPost;
use App\Models\Demande;
use App\Models\EmploiDuTemps;
use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Module;
use App\Models\Note;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    private const ANNEE = '2025-2026';

    /* ──────────────────────────────────────────────
     |  Prénoms & noms réalistes (Maroc / France)
     ─────────────────────────────────────────────── */
    private array $prenoms = [
        'Youssef','Fatima','Mohamed','Aicha','Hamza','Khadija','Amine','Sara',
        'Omar','Nadia','Khalid','Imane','Rachid','Laila','Mehdi','Zineb',
        'Karim','Mariam','Ilyas','Yasmine','Tariq','Hajar','Soufiane','Rim',
        'Adil','Houda','Bilal','Ghita','Othmane','Sanaa','Walid','Loubna',
        'Hicham','Dounia','Fouad','Meriem','Saad','Safaa','Mourad','Widad',
        'Jean','Marie','Thomas','Sophie','Lucas','Emma','Antoine','Camille',
        'Pierre','Julie','Nicolas','Alice','Paul','Laura','Hugo','Léa',
        'Arthur','Chloé','Louis','Manon','Julien','Inès','Maxime','Elisa',
        'Baptiste','Jade','Romain','Zoé','Clément','Lucie','Axel','Pauline',
    ];

    private array $noms = [
        'El Amrani','Benali','Ouazzani','Cherkaoui','Bensalah','Hajji','Tahiri',
        'Lazrak','Berrada','Fassi','Kettani','Squalli','Alaoui','Zniber','Bennis',
        'Moussaoui','Lyazghi','Bennani','Tazi','Filali','Benhima','Rhazali',
        'Dupont','Martin','Bernard','Thomas','Petit','Durand','Leroy','Moreau',
        'Simon','Laurent','Michel','Garcia','David','Roux','Vincent','Fournier',
        'Morel','Girard','André','Lefebvre','Mercier','Blanc','Guerin','Boyer',
    ];

    public function run(): void
    {
        $this->command->info('🌱 Seeding filieres...');
        $filieres = $this->seedFilieres();

        $this->command->info('📚 Seeding modules...');
        $modules = $this->seedModules($filieres);

        $this->command->info('👨‍🏫 Seeding professeurs...');
        $profs = $this->seedProfesseurs($modules);

        $this->command->info('🎓 Seeding étudiants...');
        $etudiants = $this->seedEtudiants($filieres);

        $this->command->info('👥 Seeding groupes...');
        $groupes = $this->seedGroupes($modules, $etudiants);

        $this->command->info('🏫 Seeding salles...');
        $salles = $this->seedSalles();

        $this->command->info('📅 Seeding emplois du temps...');
        $this->seedEmploiDuTemps($modules, $groupes, $salles, $profs);

        $this->command->info('📊 Seeding notes...');
        $this->seedNotes($etudiants, $modules);

        $this->command->info('❌ Seeding absences...');
        $this->seedAbsences($etudiants, $modules);

        $this->command->info('📖 Seeding classroom...');
        $this->seedClassroomPosts($modules, $profs);

        $this->command->info('🏢 Seeding réservations...');
        $this->seedReservations($salles, $profs);

        $this->command->info('📝 Seeding demandes...');
        $this->seedDemandes($etudiants);

        $this->command->info('📓 Seeding cahiers de texte...');
        $this->seedCahiersTexte($modules, $profs);

        $this->command->info('✅ Terminé !');
    }

    /* ══════════════════════════════════════════════
     |  FILIÈRES — vraies filières UPF Fès
     ══════════════════════════════════════════════ */
    private function seedFilieres(): Collection
    {
        $data = [
            ['name'=>'Génie Informatique',         'code'=>'GI',   'niveau'=>'Licence 3', 'description'=>'Formation en développement logiciel, réseaux et systèmes.'],
            ['name'=>'Génie Civil',                'code'=>'GC',   'niveau'=>'Licence 3', 'description'=>'Formation en construction, structures et matériaux.'],
            ['name'=>'Génie Électrique',           'code'=>'GE',   'niveau'=>'Licence 3', 'description'=>'Formation en électronique, automatique et énergie.'],
            ['name'=>'Énergies Renouvelables',     'code'=>'ER',   'niveau'=>'Master 1',  'description'=>'Formation en énergie solaire, éolienne et efficacité énergétique.'],
            ['name'=>'Management & Commerce',      'code'=>'MC',   'niveau'=>'Licence 3', 'description'=>'Fès Business School — Management, marketing et finance.'],
            ['name'=>'Finance & Comptabilité',     'code'=>'FC',   'niveau'=>'Master 1',  'description'=>'Fès Business School — Finance d\'entreprise et audit.'],
            ['name'=>'Architecture',               'code'=>'ARCH', 'niveau'=>'Licence 3', 'description'=>'ESMAB — Architecture, urbanisme et design.'],
            ['name'=>'Génie du Bâtiment',          'code'=>'GB',   'niveau'=>'Licence 3', 'description'=>'ESMAB — Génie civil appliqué au bâtiment.'],
            ['name'=>'Médecine Dentaire',          'code'=>'MD',   'niveau'=>'Licence 3', 'description'=>'Faculté Sciences Paramédicales — Chirurgie dentaire.'],
            ['name'=>'Sciences Infirmières',       'code'=>'SI',   'niveau'=>'Licence 2', 'description'=>'Faculté Sciences Paramédicales — Soins infirmiers.'],
        ];

        return collect($data)->map(
            fn($r) => Filiere::updateOrCreate(['code'=>$r['code']], $r)
        );
    }

    /* ══════════════════════════════════════════════
     |  MODULES — vrais modules par filière
     ══════════════════════════════════════════════ */
    private function seedModules(Collection $filieres): Collection
    {
        $tpl = [
            'GI' => [
                ['name'=>'Algorithmique et structures de données', 'code'=>'GI-ALGO', 'credits'=>4,'semester'=>1],
                ['name'=>'Programmation orientée objet',          'code'=>'GI-POO',  'credits'=>4,'semester'=>1],
                ['name'=>'Bases de données relationnelles',       'code'=>'GI-BDD',  'credits'=>5,'semester'=>2],
                ['name'=>'Développement web full-stack',          'code'=>'GI-WEB',  'credits'=>4,'semester'=>2],
                ['name'=>'Réseaux et protocoles',                 'code'=>'GI-RES',  'credits'=>4,'semester'=>3],
                ['name'=>'Sécurité informatique',                 'code'=>'GI-SEC',  'credits'=>3,'semester'=>4],
                ['name'=>'Intelligence artificielle',             'code'=>'GI-IA',   'credits'=>4,'semester'=>4],
                ['name'=>'Développement mobile',                  'code'=>'GI-MOB',  'credits'=>3,'semester'=>5],
            ],
            'GC' => [
                ['name'=>'Mécanique des structures',   'code'=>'GC-MEC',  'credits'=>5,'semester'=>1],
                ['name'=>'Béton armé',                 'code'=>'GC-BA',   'credits'=>4,'semester'=>2],
                ['name'=>'Topographie',                'code'=>'GC-TOPO', 'credits'=>3,'semester'=>3],
                ['name'=>'Géotechnique',               'code'=>'GC-GEO',  'credits'=>4,'semester'=>4],
                ['name'=>'Hydraulique',                'code'=>'GC-HYD',  'credits'=>3,'semester'=>5],
            ],
            'GE' => [
                ['name'=>'Électronique analogique',    'code'=>'GE-ANA',  'credits'=>4,'semester'=>1],
                ['name'=>'Électronique numérique',     'code'=>'GE-NUM',  'credits'=>4,'semester'=>2],
                ['name'=>'Automatique',                'code'=>'GE-AUTO', 'credits'=>4,'semester'=>3],
                ['name'=>'Traitement du signal',       'code'=>'GE-SIG',  'credits'=>4,'semester'=>4],
            ],
            'ER' => [
                ['name'=>'Énergie solaire photovoltaïque','code'=>'ER-SOL','credits'=>5,'semester'=>1],
                ['name'=>'Énergie éolienne',            'code'=>'ER-EOL', 'credits'=>4,'semester'=>2],
                ['name'=>'Efficacité énergétique',      'code'=>'ER-EFF', 'credits'=>3,'semester'=>3],
            ],
            'MC' => [
                ['name'=>'Marketing fondamental',       'code'=>'MC-MKT', 'credits'=>4,'semester'=>1],
                ['name'=>'Management des organisations','code'=>'MC-MGT', 'credits'=>4,'semester'=>1],
                ['name'=>'Comptabilité générale',       'code'=>'MC-CPT', 'credits'=>3,'semester'=>2],
                ['name'=>'Droit des affaires',          'code'=>'MC-DRT', 'credits'=>3,'semester'=>3],
                ['name'=>'Gestion de projet',           'code'=>'MC-GP',  'credits'=>3,'semester'=>4],
            ],
            'FC' => [
                ['name'=>'Finance d\'entreprise',       'code'=>'FC-FIN', 'credits'=>5,'semester'=>1],
                ['name'=>'Audit et contrôle de gestion','code'=>'FC-AUD', 'credits'=>4,'semester'=>2],
                ['name'=>'Marchés financiers',          'code'=>'FC-MFI', 'credits'=>4,'semester'=>3],
            ],
            'ARCH' => [
                ['name'=>'Dessin architectural',        'code'=>'AR-DES', 'credits'=>4,'semester'=>1],
                ['name'=>'Histoire de l\'architecture', 'code'=>'AR-HIS', 'credits'=>3,'semester'=>2],
                ['name'=>'Projet architectural',        'code'=>'AR-PRJ', 'credits'=>5,'semester'=>3],
                ['name'=>'Urbanisme',                   'code'=>'AR-URB', 'credits'=>4,'semester'=>4],
            ],
            'GB' => [
                ['name'=>'Matériaux de construction',   'code'=>'GB-MAT', 'credits'=>4,'semester'=>1],
                ['name'=>'Pathologie du bâtiment',      'code'=>'GB-PAT', 'credits'=>3,'semester'=>3],
            ],
            'MD' => [
                ['name'=>'Anatomie dentaire',           'code'=>'MD-ANA', 'credits'=>5,'semester'=>1],
                ['name'=>'Biologie buccale',            'code'=>'MD-BIO', 'credits'=>4,'semester'=>2],
                ['name'=>'Parodontologie',              'code'=>'MD-PAR', 'credits'=>4,'semester'=>3],
                ['name'=>'Prothèse dentaire',           'code'=>'MD-PRO', 'credits'=>4,'semester'=>4],
            ],
            'SI' => [
                ['name'=>'Soins infirmiers fondamentaux','code'=>'SI-SIF','credits'=>5,'semester'=>1],
                ['name'=>'Pharmacologie',               'code'=>'SI-PHA', 'credits'=>4,'semester'=>2],
                ['name'=>'Urgences et réanimation',     'code'=>'SI-URG', 'credits'=>4,'semester'=>3],
            ],
        ];

        $modules = collect();
        foreach ($tpl as $code => $rows) {
            $filiere = $filieres->firstWhere('code', $code);
            if (!$filiere) continue;
            foreach ($rows as $r) {
                $modules->push(Module::updateOrCreate(
                    ['filiere_id'=>$filiere->id, 'code'=>$r['code']],
                    ['name'=>$r['name'], 'credits'=>$r['credits'], 'semester'=>$r['semester']]
                ));
            }
        }
        return $modules;
    }

    /* ══════════════════════════════════════════════
     |  PROFESSEURS — noms réalistes
     ══════════════════════════════════════════════ */
    private function seedProfesseurs(Collection $modules): Collection
    {
        $profData = [
            ['name'=>'Dr. Youssef El Amrani',   'email'=>'prof@univ.ma',       'mat'=>'PROF001','phone'=>'0661234500'],
            ['name'=>'Pr. Fatima Benali',        'email'=>'prof2@univ.ma',      'mat'=>'PROF002','phone'=>'0661234501'],
            ['name'=>'Dr. Mohamed Ouazzani',     'email'=>'prof3@univ.ma',      'mat'=>'PROF003','phone'=>'0661234502'],
            ['name'=>'Mme. Sara Cherkaoui',      'email'=>'prof4@univ.ma',      'mat'=>'PROF004','phone'=>'0661234503'],
            ['name'=>'M. Hamza Bensalah',        'email'=>'prof5@univ.ma',      'mat'=>'PROF005','phone'=>'0661234504'],
            ['name'=>'Pr. Khadija Hajji',        'email'=>'prof6@univ.ma',      'mat'=>'PROF006','phone'=>'0661234505'],
            ['name'=>'Dr. Amine Tahiri',         'email'=>'prof7@univ.ma',      'mat'=>'PROF007','phone'=>'0661234506'],
            ['name'=>'Mme. Nadia Lazrak',        'email'=>'prof8@univ.ma',      'mat'=>'PROF008','phone'=>'0661234507'],
            ['name'=>'M. Khalid Berrada',        'email'=>'prof9@univ.ma',      'mat'=>'PROF009','phone'=>'0661234508'],
            ['name'=>'Dr. Imane Fassi',          'email'=>'prof10@univ.ma',     'mat'=>'PROF010','phone'=>'0661234509'],
            ['name'=>'Pr. Rachid Kettani',       'email'=>'prof11@univ.ma',     'mat'=>'PROF011','phone'=>'0661234510'],
            ['name'=>'Mme. Laila Squalli',       'email'=>'prof12@univ.ma',     'mat'=>'PROF012','phone'=>'0661234511'],
            ['name'=>'Dr. Mehdi Alaoui',         'email'=>'prof13@univ.ma',     'mat'=>'PROF013','phone'=>'0661234512'],
            ['name'=>'M. Zineb Zniber',          'email'=>'prof14@univ.ma',     'mat'=>'PROF014','phone'=>'0661234513'],
            ['name'=>'Pr. Karim Bennis',         'email'=>'prof15@univ.ma',     'mat'=>'PROF015','phone'=>'0661234514'],
        ];

        $profs = collect();
        foreach ($profData as $d) {
            $profs->push(User::updateOrCreate(
                ['email'=>$d['email']],
                [
                    'name'=>$d['name'], 'password'=>Hash::make('password'),
                    'role'=>UserRole::Professeur, 'matricule'=>$d['mat'],
                    'phone'=>$d['phone'], 'is_active'=>true,
                    'email_verified_at'=>now(),
                ]
            ));
        }

        // Assign professors to modules (2 profs per module)
        $modules->values()->each(function(Module $mod, int $i) use ($profs) {
            $p1 = $profs[$i % $profs->count()];
            $p2 = $profs[($i + 1) % $profs->count()];
            $mod->professeurs()->syncWithoutDetaching([$p1->id, $p2->id]);
        });

        return $profs;
    }

    /* ══════════════════════════════════════════════
     |  ÉTUDIANTS — noms réalistes, 300 étudiants
     ══════════════════════════════════════════════ */
    private function seedEtudiants(Collection $filieres): Collection
    {
        $etudiants = collect();
        $idx = 0;

        // Étudiant démo
        $filiereDemo = $filieres->firstWhere('code','GI');
        $etudiants->push(User::updateOrCreate(
            ['email'=>'etudiant@univ.ma'],
            [
                'name'=>'Youssef El Amrani', 'password'=>Hash::make('password'),
                'role'=>UserRole::Etudiant, 'matricule'=>'ETU001',
                'phone'=>'0712345600', 'is_active'=>true,
                'filiere_id'=>$filiereDemo->id,
                'email_verified_at'=>now(),
            ]
        ));
        $idx++;

        // 299 autres étudiants avec noms réalistes
        $filiereList = $filieres->values()->all();
        $nF = count($this->prenoms);
        $nN = count($this->noms);

        for ($i = 1; $i <= 299; $i++) {
            $prenom = $this->prenoms[($idx + $i) % $nF];
            $nom    = $this->noms[($idx + $i * 3) % $nN];
            $num    = str_pad((string)($i + 1), 3, '0', STR_PAD_LEFT);
            $filiere = $filiereList[$i % count($filiereList)];

            $etudiants->push(User::updateOrCreate(
                ['email'=>"etudiant{$num}@univ.ma"],
                [
                    'name'=>"{$prenom} {$nom}",
                    'password'=>Hash::make('password'),
                    'role'=>UserRole::Etudiant,
                    'matricule'=>"ETU{$num}",
                    'phone'=>'07'.str_pad((string)($i+10000000),8,'0',STR_PAD_LEFT),
                    'is_active'=>true,
                    'filiere_id'=>$filiere->id,
                    'email_verified_at'=>now(),
                ]
            ));
        }

        return $etudiants;
    }

    /* ══════════════════════════════════════════════
     |  GROUPES — G1/G2/G3 par module, étudiants assignés
     ══════════════════════════════════════════════ */
    private function seedGroupes(Collection $modules, Collection $etudiants): Collection
    {
        $groupes = collect();

        foreach ($modules as $module) {
            $studentsInFiliere = $etudiants
                ->filter(fn($u) => $u->filiere_id === $module->filiere_id)
                ->values();

            $groupNames = ['G1','G2','G3'];
            $created = [];

            foreach ($groupNames as $gName) {
                $groupe = Groupe::updateOrCreate(
                    ['module_id'=>$module->id, 'name'=>$gName],
                    ['capacity'=>35]
                );
                $created[] = $groupe;
                $groupes->push($groupe);
            }

            // Distribute students across groups
            foreach ($studentsInFiliere as $sIdx => $student) {
                $g = $created[$sIdx % 3];
                $g->users()->syncWithoutDetaching([$student->id]);
            }
        }

        return $groupes;
    }

    /* ══════════════════════════════════════════════
     |  SALLES — vraies salles avec bâtiments
     ══════════════════════════════════════════════ */
    private function seedSalles(): Collection
    {
        $sallesData = [
            // Amphithéâtres
            ['name'=>'Amphithéâtre A','code'=>'AMPHI-A','capacity'=>200,'type'=>'amphi','batiment'=>'Bâtiment Principal','equipment'=>'Projecteur HD, système son, enregistreur vidéo, climatisation'],
            ['name'=>'Amphithéâtre B','code'=>'AMPHI-B','capacity'=>180,'type'=>'amphi','batiment'=>'Bâtiment Principal','equipment'=>'Projecteur HD, système son, climatisation'],
            ['name'=>'Amphithéâtre C','code'=>'AMPHI-C','capacity'=>150,'type'=>'amphi','batiment'=>'FSI','equipment'=>'Projecteur 4K, tableau interactif, climatisation'],
            ['name'=>'Amphithéâtre Santé','code'=>'AMPHI-S','capacity'=>120,'type'=>'amphi','batiment'=>'Santé','equipment'=>'Projecteur, maquettes anatomiques, climatisation'],
            // Salles TD
            ['name'=>'Salle TD-101','code'=>'TD-101','capacity'=>40,'type'=>'td','batiment'=>'Bâtiment A','equipment'=>'Tableau blanc, projecteur, climatisation'],
            ['name'=>'Salle TD-102','code'=>'TD-102','capacity'=>40,'type'=>'td','batiment'=>'Bâtiment A','equipment'=>'Tableau blanc, projecteur'],
            ['name'=>'Salle TD-201','code'=>'TD-201','capacity'=>35,'type'=>'td','batiment'=>'Bâtiment B','equipment'=>'Tableau interactif, climatisation'],
            ['name'=>'Salle TD-202','code'=>'TD-202','capacity'=>35,'type'=>'td','batiment'=>'Bâtiment B','equipment'=>'Tableau blanc'],
            ['name'=>'Salle TD-301','code'=>'TD-301','capacity'=>40,'type'=>'td','batiment'=>'FSI','equipment'=>'Tableau blanc, projecteur, imprimante'],
            ['name'=>'Salle TD-302','code'=>'TD-302','capacity'=>40,'type'=>'td','batiment'=>'FSI','equipment'=>'Tableau blanc, vidéoprojecteur'],
            ['name'=>'Salle TD-FBS-1','code'=>'TD-FBS1','capacity'=>45,'type'=>'td','batiment'=>'FBS','equipment'=>'Écran interactif, climatisation'],
            ['name'=>'Salle TD-FBS-2','code'=>'TD-FBS2','capacity'=>45,'type'=>'td','batiment'=>'FBS','equipment'=>'Projecteur, tableau'],
            // Salles TP informatique
            ['name'=>'Labo Info 1','code'=>'TP-INFO1','capacity'=>25,'type'=>'tp','batiment'=>'FSI','equipment'=>'25 PC, réseau gigabit, Linux/Windows, écran 24"'],
            ['name'=>'Labo Info 2','code'=>'TP-INFO2','capacity'=>25,'type'=>'tp','batiment'=>'FSI','equipment'=>'25 PC, réseau gigabit, logiciels spécialisés'],
            ['name'=>'Labo Réseaux','code'=>'TP-RES','capacity'=>20,'type'=>'tp','batiment'=>'FSI','equipment'=>'Routeurs Cisco, switches, câbles patch, 20 PC'],
            ['name'=>'Labo Électronique','code'=>'TP-ELEC','capacity'=>20,'type'=>'tp','batiment'=>'FSI','equipment'=>'Oscilloscopes, générateurs, composants électroniques'],
            // Salles TP santé
            ['name'=>'Labo Soins','code'=>'TP-SOIN','capacity'=>15,'type'=>'tp','batiment'=>'Santé','equipment'=>'Mannequins de simulation, matériel médical, tables'],
            ['name'=>'Labo Dentaire','code'=>'TP-DENT','capacity'=>12,'type'=>'tp','batiment'=>'Santé','equipment'=>'Fauteuils dentaires, instruments, radiologie'],
            // Salles Architecture
            ['name'=>'Atelier Architecture 1','code'=>'AT-ARCH1','capacity'=>30,'type'=>'tp','batiment'=>'ESMAB','equipment'=>'Tables à dessin, imprimante A0, découpe laser'],
            ['name'=>'Atelier Architecture 2','code'=>'AT-ARCH2','capacity'=>25,'type'=>'tp','batiment'=>'ESMAB','equipment'=>'Tables à dessin, maquetterie, outillage'],
            // Salle de conférences
            ['name'=>'Salle de Conférences','code'=>'CONF-01','capacity'=>80,'type'=>'td','batiment'=>'Bâtiment Principal','equipment'=>'Système visioconférence, projecteur laser, sono'],
            ['name'=>'Salle des Conseils','code'=>'CONF-02','capacity'=>30,'type'=>'td','batiment'=>'Administration','equipment'=>'Table de réunion, écran, système audio'],
        ];

        return collect($sallesData)->map(
            fn($r) => Salle::updateOrCreate(['code'=>$r['code']], $r)
        );
    }

    /* ══════════════════════════════════════════════
     |  EMPLOI DU TEMPS
     ══════════════════════════════════════════════ */
    private function seedEmploiDuTemps(Collection $modules, Collection $groupes, Collection $salles, Collection $profs): void
    {
        $slots = [
            ['start'=>'08:00:00','end'=>'10:00:00','type'=>'cours'],
            ['start'=>'10:15:00','end'=>'12:15:00','type'=>'td'],
            ['start'=>'14:00:00','end'=>'16:00:00','type'=>'cours'],
            ['start'=>'16:15:00','end'=>'18:15:00','type'=>'tp'],
        ];

        $groupesByModule = $groupes->groupBy('module_id');

        foreach ($modules->take(30) as $mi => $module) {
            $mGroupes = $groupesByModule->get($module->id, collect());
            $groupe   = $mGroupes->first();
            if (!$groupe) continue;

            foreach ([1,2,3,4,5] as $day) {
                $slot  = $slots[($mi + $day) % count($slots)];
                $prof  = $profs[$mi % $profs->count()];
                $salle = $salles[$mi % $salles->count()];

                EmploiDuTemps::updateOrCreate(
                    ['module_id'=>$module->id,'day_of_week'=>$day,'start_time'=>$slot['start']],
                    [
                        'groupe_id'=>$groupe->id,'salle_id'=>$salle->id,
                        'professeur_id'=>$prof->id,'end_time'=>$slot['end'],
                        'type'=>$slot['type'],'annee_scolaire'=>self::ANNEE,
                    ]
                );
            }
        }
    }

    /* ══════════════════════════════════════════════
     |  NOTES — réalistes avec dispersion
     ══════════════════════════════════════════════ */
    private function seedNotes(Collection $etudiants, Collection $modules): void
    {
        foreach ($etudiants as $etudiant) {
            $studentModules = $modules->where('filiere_id', $etudiant->filiere_id)->values();
            foreach ($studentModules as $module) {
                // Simulate realistic distribution: some weak, most average, some excellent
                $base = rand(7,16);
                Note::updateOrCreate(
                    ['user_id'=>$etudiant->id,'module_id'=>$module->id,'session'=>'Normale'],
                    [
                        'cc1'=>min(20,max(0,$base + rand(-2,3))),
                        'cc2'=>min(20,max(0,$base + rand(-2,3))),
                        'examen'=>min(20,max(0,$base + rand(-3,4))),
                        'annee_scolaire'=>self::ANNEE,
                    ]
                );
            }
        }
    }

    /* ══════════════════════════════════════════════
     |  ABSENCES — avec motifs réalistes
     ══════════════════════════════════════════════ */
    private function seedAbsences(Collection $etudiants, Collection $modules): void
    {
        $motifs  = ['Maladie','Rendez-vous médical','Problème de transport','Raison familiale','Urgence personnelle',''];
        $statuts = ['en_attente','justifiée','non justifié'];

        foreach ($etudiants->take(150) as $i => $etudiant) {
            $studentModules = $modules->where('filiere_id',$etudiant->filiere_id)->values();
            if ($studentModules->isEmpty()) continue;

            $nbAbs = rand(1,5);
            for ($a = 0; $a < $nbAbs; $a++) {
                $mod = $studentModules->random();
                Absence::updateOrCreate(
                    ['user_id'=>$etudiant->id,'module_id'=>$mod->id,'date'=>now()->subDays(rand(1,60))],
                    [
                        'status'=>$statuts[($i+$a) % count($statuts)],
                        'motif'=>$motifs[($i+$a) % count($motifs)],
                    ]
                );
            }
        }
    }

    /* ══════════════════════════════════════════════
     |  CLASSROOM POSTS — contenu réaliste
     ══════════════════════════════════════════════ */
    private function seedClassroomPosts(Collection $modules, Collection $profs): void
    {
        $postTemplates = [
            [
                'title'=>'Bienvenue dans le module !',
                'content'=>"Bienvenue à tous dans ce module.\n\nVous trouverez ici toutes les ressources du cours : slides, TDs, TPs et corrigés.\n\nN'hésitez pas à poser vos questions dans la section Discussion.\n\nBonne réussite à tous ! 🎓",
                'pinned'=>true,
            ],
            [
                'title'=>'TD1 — Exercices d\'application',
                'content'=>"Voici les exercices du premier TD.\n\nObjectifs :\n- Maîtriser les concepts fondamentaux\n- Appliquer les formules du cours\n- Préparer l'examen de mi-semestre\n\nLes solutions seront publiées après la séance de TD.",
                'pinned'=>false,
            ],
            [
                'title'=>'Rappel : Date limite remise TP',
                'content'=>"⚠️ Rappel important\n\nLa date limite de remise du TP est fixée au 20 juin 2026 à 23h59.\n\nLes travaux rendus en retard seront pénalisés de 2 points par jour.\n\nFormat attendu : PDF + code source zippé.",
                'pinned'=>true,
            ],
            [
                'title'=>'Cours annulé — séance de rattrapage',
                'content'=>"Bonjour à tous,\n\nLe cours du mardi 10 juin est annulé pour indisponibilité.\n\nUne séance de rattrapage est prévue le vendredi 14 juin de 14h à 16h en salle TD-201.\n\nVeuillez noter ce changement dans vos agendas.",
                'pinned'=>false,
            ],
            [
                'title'=>'Correction DS1 disponible',
                'content'=>"La correction du premier devoir surveillé est maintenant disponible dans la section Ressources.\n\nMoyenne de la classe : 13.2/20\nNote minimale : 6.5 | Note maximale : 19.5\n\nLes étudiants ayant obtenu moins de 10 sont invités à prendre rendez-vous pour un entretien.",
                'pinned'=>false,
            ],
            [
                'title'=>'Ressources complémentaires',
                'content'=>"Liens utiles pour approfondir le cours :\n\n📚 Documentation officielle\n🎥 Tutoriels vidéo (playlist YouTube)\n📝 Annales des examens précédents\n🔗 Forum de discussion académique\n\nCes ressources sont complémentaires au cours et non obligatoires.",
                'pinned'=>false,
            ],
        ];

        foreach ($modules as $mi => $module) {
            $prof = $profs[$mi % $profs->count()];
            foreach ($postTemplates as $pi => $tpl) {
                ClassroomPost::updateOrCreate(
                    ['module_id'=>$module->id,'title'=>$tpl['title']],
                    [
                        'user_id'=>$prof->id,
                        'content'=>$tpl['content'],
                        'is_pinned'=>$tpl['pinned'],
                    ]
                );
            }
        }
    }

    /* ══════════════════════════════════════════════
     |  RÉSERVATIONS — professeurs et étudiants
     ══════════════════════════════════════════════ */
    private function seedReservations(Collection $salles, Collection $profs): void
    {
        $purposes = [
            'Cours de rattrapage','Réunion pédagogique','Séance de TD supplémentaire',
            'Conférence invité','Atelier projet','Soutenance de stage',
            'Formation continue','Réunion de filière','Examen partiel',
        ];
        $statuts = ['pending','approved','approved','approved','rejected'];

        for ($i = 0; $i < 25; $i++) {
            $prof  = $profs[$i % $profs->count()];
            $salle = $salles[$i % $salles->count()];
            $day   = rand(1,30);
            $hour  = [8,10,14,16][rand(0,3)];

            Reservation::updateOrCreate(
                ['salle_id'=>$salle->id,'user_id'=>$prof->id,'title'=>$purposes[$i % count($purposes)]." #{$i}"],
                [
                    'start_at'=>now()->addDays($day)->setTime($hour,0),
                    'end_at'=>now()->addDays($day)->setTime($hour+2,0),
                    'status'=>$statuts[$i % count($statuts)],
                    'purpose'=>$purposes[$i % count($purposes)],
                ]
            );
        }
    }

    /* ══════════════════════════════════════════════
     |  DEMANDES — types variés et réalistes
     ══════════════════════════════════════════════ */
    private function seedDemandes(Collection $etudiants): void
    {
        $demandes = [
            ['type'=>'attestation', 'subject'=>'Attestation de scolarité 2025-2026',      'desc'=>"Je soussigné(e) sollicite la délivrance d'une attestation de scolarité pour l'année universitaire 2025-2026, dans le cadre d'une démarche administrative auprès de ma banque."],
            ['type'=>'attestation', 'subject'=>'Attestation de réussite',                  'desc'=>"Je souhaite obtenir une attestation de réussite pour mon dossier de demande de visa étudiant."],
            ['type'=>'releve',      'subject'=>'Relevé de notes — Semestre 1',             'desc'=>"Veuillez me faire parvenir mon relevé de notes officiel du premier semestre de l'année 2025-2026."],
            ['type'=>'releve',      'subject'=>'Relevé de notes — Semestre 2',             'desc'=>"Demande de relevé de notes du second semestre pour constitution de dossier de candidature en Master."],
            ['type'=>'equivalence', 'subject'=>'Demande d\'équivalence de module',         'desc'=>"Suite à mon transfert depuis une autre université, je sollicite l'équivalence du module Algorithmique avec le cours INF-201 que j'ai validé précédemment."],
            ['type'=>'reclamation', 'subject'=>'Réclamation note examen final',            'desc'=>"Je conteste respectueusement ma note à l'examen final du module Bases de données. Ma copie ne semble pas avoir été corrigée dans sa totalité. Je sollicite une révision."],
            ['type'=>'stage',       'subject'=>'Convention de stage — Cabinet Deloitte',   'desc'=>"Je vous adresse en pièce jointe la convention de stage que je dois faire signer pour mon stage de fin d'études au sein du Cabinet Deloitte, du 1er juillet au 31 août 2026."],
            ['type'=>'stage',       'subject'=>'Rapport de stage à valider',               'desc'=>"Veuillez trouver ci-joint mon rapport de stage pour validation avant la soutenance prévue le 15 juillet 2026."],
            ['type'=>'dispense',    'subject'=>'Dispense cours d\'éducation physique',     'desc'=>"Suite à un avis médical (document joint), je sollicite une dispense de cours d'éducation physique pour le semestre en cours."],
            ['type'=>'autre',       'subject'=>'Demande de changement de groupe',          'desc'=>"Je souhaite changer de groupe TD pour le module Réseaux, en raison d'un conflit d'horaire avec un autre cours obligatoire. Je propose de rejoindre le groupe G2."],
        ];

        $statuts = ['pending','pending','approved','approved','approved','rejected'];

        foreach ($etudiants->take(80) as $i => $etudiant) {
            $d = $demandes[$i % count($demandes)];
            Demande::updateOrCreate(
                ['user_id'=>$etudiant->id,'subject'=>$d['subject']],
                [
                    'type'=>$d['type'],
                    'description'=>$d['desc'],
                    'status'=>$statuts[$i % count($statuts)],
                    'admin_notes'=>$i % 3 === 0 ? 'Dossier complet. Traitement en cours.' : null,
                ]
            );
        }
    }

    /* ══════════════════════════════════════════════
     |  CAHIERS DE TEXTE — contenu pédagogique réel
     ══════════════════════════════════════════════ */
    private function seedCahiersTexte(Collection $modules, Collection $profs): void
    {
        $seances = [
            ['contenu'=>"Introduction au module. Présentation du plan du cours, des objectifs pédagogiques et des modalités d'évaluation. Rappels des prérequis. Distribution du polycopié de cours.", 'devoirs'=>'Lire le chapitre 1 du polycopié avant la prochaine séance.'],
            ['contenu'=>"Séance 2 — Concepts fondamentaux. Définitions clés, théorèmes de base, démonstrations. Exercices d'application résolus en groupe.", 'devoirs'=>'Exercices 1 à 5 page 18 du TD.'],
            ['contenu'=>"Séance 3 — Approfondissement. Cas pratiques, études de cas réels, discussion en classe. Correction des exercices de la séance précédente.", 'devoirs'=>'Préparer une synthèse d\'une page sur le thème abordé.'],
            ['contenu'=>"Séance 4 — Travaux pratiques. Mise en application sur ordinateur / en laboratoire. Manipulation des outils du cours. Compte-rendu individuel.", 'devoirs'=>'Remettre le compte-rendu de TP avant vendredi 23h59.'],
            ['contenu'=>"Séance 5 — Préparation DS. Révision des points importants, méthodologie de réponse, conseils pour l'examen. Questions/réponses.", 'devoirs'=>'Réviser les chapitres 1 à 4. Faire les annales 2024.'],
            ['contenu'=>"Séance 6 — Devoir surveillé n°1. Durée : 1h30. Documents non autorisés. Résultats communiqués sous 10 jours.", 'devoirs'=>null],
            ['contenu'=>"Séance 7 — Correction DS1 + suite du cours. Analyse des erreurs fréquentes. Introduction du chapitre 5 : notions avancées.", 'devoirs'=>'Exercices de rattrapage pour les étudiants < 10.'],
            ['contenu'=>"Séance 8 — Projet de groupe. Constitution des binômes/trinômes. Présentation du cahier des charges. Choix des sujets.", 'devoirs'=>'Remettre le sujet choisi avec une fiche de présentation d\'1 page.'],
        ];

        foreach ($modules->take(25) as $mi => $module) {
            $prof = $profs[$mi % $profs->count()];
            foreach ($seances as $si => $seance) {
                CahierTexte::updateOrCreate(
                    ['module_id'=>$module->id,'professeur_id'=>$prof->id,'date'=>today()->subDays(($si * 7) + ($mi % 5))],
                    ['contenu'=>$seance['contenu'],'devoirs'=>$seance['devoirs']]
                );
            }
        }
    }
}
