<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Category, Quiz, Question, Answer};
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Category::truncate(); Quiz::truncate(); Question::truncate(); Answer::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. WEB DEV
        $catWeb = Category::create(['name' => 'Développement Web 💻']);
        $this->seedWeb($catWeb->id);

        // 2. FOOTBALL
        $catFoot = Category::create(['name' => 'Football ⚽']);
        $this->seedFoot($catFoot->id);

        // 3. ANIME
        $catAnime = Category::create(['name' => 'Univers Anime 🍥']);
        $this->seedAnime($catAnime->id);

        // 4. GYM & FITNESS
        $catGym = Category::create(['name' => 'Gym & Musculation 💪']);
        $this->seedGym($catGym->id);

        // 5. CULTURE GÉNÉRALE
        $catCul = Category::create(['name' => 'Culture Générale 🌍']);
        $this->seedCulture($catCul->id);
    }

    private function seedWeb($id) {
        $q1 = Quiz::create(['title' => 'HTML/CSS Basics', 'category_id' => $id]);
        $this->addBatch($q1->id, [['Que signifie HTML ?', 'HyperText Markup Language', 'HighText', 'Hyperlink'],['Balise titre ?', '<h1>', '<div>', '<p>'],['Couleur texte ?', 'color', 'background', 'font'],['Balise lien ?', '<a>', '<link>', '<href>'],['ID CSS ?', '#id', '.class', '@id'],['Balise image ?', '<img>', '<src>', '<pic>'],['Espace interne ?', 'padding', 'margin', 'border'],['Arrondir coins ?', 'border-radius', 'corner', 'radius'],['Liste à puces ?', '<ul>', '<ol>', '<li>'],['Cacher CSS ?', 'display:none', 'hidden', 'opacity']]);
        $q2 = Quiz::create(['title' => 'PHP/Laravel Pro', 'category_id' => $id]);
        $this->addBatch($q2->id, [['Template Laravel ?', 'Blade', 'Twig', 'Smarty'],['Commande serve ?', 'php artisan serve', 'php start', 'npm run'],['ORM Laravel ?', 'Eloquent', 'Doctrine', 'Prisma'],['Dossier routes ?', 'routes/', 'app/', 'web/'],['Variable PHP ?', '$', '#', '@'],['Dossier vues ?', 'resources/views', 'app/views', 'public/'],['Migration ?', 'php artisan migrate', 'db:migrate', 'run'],['Créateur ?', 'Taylor Otwell', 'Rasmus', 'Brendan'],['Fichier .env ?', 'Config', 'Logs', 'Routes'],['Afficher ?', 'echo', 'print', 'var_dump']]);
        $q3 = Quiz::create(['title' => 'JavaScript Expert', 'category_id' => $id]);
        $this->addBatch($q3->id, [['Déclarer var ?', 'let', 'set', 'dim'],['Log console ?', 'console.log', 'print', 'alert'],['Type "5" ?', 'String', 'Number', 'Bool'],['React est ?', 'Library JS', 'DB', 'OS'],['Strict equal ?', '===', '==', '='],['Array ?', '[]', '{}', '()'],['Event click ?', 'onclick', 'onpress', 'onpush'],['Commentaire ?', '//', '#', '--'],['JS Creator ?', 'Brendan Eich', 'Gates', 'Jobs'],['JSON ?', 'Object Notation', 'Java Script', 'Net']]);
    }

    private function seedFoot($id) {
        $f1 = Quiz::create(['title' => 'Botola Pro Maroc', 'category_id' => $id]);
        $this->addBatch($f1->id, [['Champion 24 ?', 'Raja CA', 'WAC', 'FAR'],['Surnom FAR ?', 'Militaires', 'Aigles', 'Diables'],['Ville MAS ?', 'Fès', 'Oujda', 'Tanger'],['Stade Agadir ?', 'Adrar', 'Med V', 'Tanger'],['Couleur WAC ?', 'Rouge', 'Vert', 'Bleu'],['Club Berkane ?', 'RSB', 'MCO', 'MAT'],['Nbr équipes ?', '16', '14', '18'],['Sponsor ?', 'Inwi', 'IAM', 'Orange'],['Derby Casa ?', 'Raja vs WAC', 'MAS vs WAF', 'FAR vs FUS'],['Club Safi ?', 'OCS', 'OCK', 'KACM']]);
        $f2 = Quiz::create(['title' => 'Coupe du Monde', 'category_id' => $id]);
        $this->addBatch($f2->id, [['Gagnant 22 ?', 'Argentine', 'France', 'Maroc'],['Hôte 22 ?', 'Qatar', 'Brésil', 'Russie'],['Record titres ?', 'Brésil', 'Italie', 'Allemagne'],['Maroc 22 ?', 'Demi-finale', 'Quart', 'Huitième'],['Buteur 22 ?', 'Mbappé', 'Messi', 'Giroud'],['Hôte 26 ?', 'USA/Mex/Can', 'Maroc', 'Espagne'],['Gagnant 18 ?', 'France', 'Croatie', 'Belgique'],['Hôte 10 ?', 'Afrique Sud', 'Brésil', 'Allemagne'],['Nbr 2026 ?', '48', '32', '36'],['Ballon Or 22 ?', 'Messi', 'Mbappé', 'Modric']]);
        $f3 = Quiz::create(['title' => 'Ligue Champions', 'category_id' => $id]);
        $this->addBatch($f3->id, [['Plus titres ?', 'Real Madrid', 'Milan', 'Bayern'],['Gagnant 24 ?', 'Real Madrid', 'Dortmund', 'City'],['Hymne ?', 'Champions League', 'WC', 'Euro'],['Buteur hist. ?', 'Ronaldo', 'Messi', 'Benzema'],['Finale 24 ?', 'Londres', 'Paris', 'Istanbul'],['Liverpool ?', 'Liverpool FC', 'Everton', 'Arsenal'],['Coach Real ?', 'Ancelotti', 'Zidane', 'Pep'],['Haaland ?', 'Man City', 'Real', 'Bayern'],['Groupes ?', '8', '6', '10'],['Logo ?', 'Etoiles', 'Aigle', 'Lion']]);
    }

    private function seedAnime($id) {
        $a1 = Quiz::create(['title' => 'Naruto Shippuden', 'category_id' => $id]);
        $this->addBatch($a1->id, [['Hokage 7 ?', 'Naruto', 'Kakashi', 'Sasuke'],['Oeil Sasuke ?', 'Sharingan', 'Byaku', 'Rinne'],['Frère Itachi ?', 'Sasuke', 'Madara', 'Obito'],['Village ?', 'Konoha', 'Suna', 'Kiri'],['Démon ?', 'Kurama', 'Shukaku', 'Gyuki'],['Maître ?', 'Jiraya', 'Oro', 'Tsunade'],['Technique ?', 'Rasengan', 'Chidori', 'Katon'],['Ennemi ?', 'Akatsuki', 'Kara', 'Anbu'],['Père ?', 'Minato', 'Hiruzen', 'Tobirama'],['Rival ?', 'Sasuke', 'Gaara', 'Neji']]);
        $a2 = Quiz::create(['title' => 'One Piece World', 'category_id' => $id]);
        $this->addBatch($a2->id, [['Luffy ?', 'Capitaine', 'Sabreur', 'Cuisinier'],['Fruit ?', 'Gomu Gomu', 'Mera', 'Hito'],['Zoro ?', 'Sabreur', 'Law', 'Mihawk'],['Navire ?', 'Sunny', 'Merry', 'Oro'],['Rêve ?', 'Roi Pirates', 'Hokage', 'Blue'],['Sanji ?', 'Cuisinier', 'Brook', 'Franky'],['Chopper ?', 'Médecin', 'Nami', 'Usopp'],['Robin ?', 'Archéo', 'Nami', 'Jinbe'],['Franky ?', 'Charpentier', 'Brook', 'Luffy'],['Brook ?', 'Musicien', 'Sanji', 'Zoro']]);
        $a3 = Quiz::create(['title' => 'Dragon Ball Z', 'category_id' => $id]);
        $this->addBatch($a3->id, [['Héros ?', 'Goku', 'Vegeta', 'Gohan'],['Prince ?', 'Vegeta', 'Broly', 'Nappa'],['Ennemi ?', 'Buu', 'Cell', 'Freezer'],['Père ?', 'Bardock', 'Raditz', 'King'],['Boules ?', 'Dragon Balls', 'Z', 'Power'],['Gohan ?', 'Fils Goku', 'Trunks', 'Goten'],['Roshi ?', 'Maître', 'Kaio', 'Beerus'],['Transfo ?', 'Super Saiyan', 'Gear 4', 'Bankai'],['Kamehameha ?', 'Goku', 'Sasuke', 'Luffy'],['Beerus ?', 'Dieu', 'Whis', 'Jiren']]);
    }

    private function seedGym($id) {
        $g1 = Quiz::create(['title' => 'Nutrition', 'category_id' => $id]);
        $this->addBatch($g1->id, [['Protéines ?', 'Muscles', 'Energie', 'Dormir'],['Glucides ?', 'Riz', 'Poulet', 'Oeufs'],['Eau/jour ?', '2-3L', '1L', '10L'],['Créatine ?', 'Force', 'Dormir', 'Poids'],['Lipides ?', 'Graisses', 'Sucre', 'Sel'],['Post-workout ?', 'Prots+Glucs', 'Salade', 'Chips'],['Whey ?', 'Supplément', 'Sucre', 'Farine'],['Calorie ?', 'Energie', 'Poids', 'Muscle'],['Vitamines ?', 'Fruits/Légumes', 'Viande', 'Pain'],['Magnésium ?', 'Récupération', 'Force', 'Vitesse']]);
        $g2 = Quiz::create(['title' => 'Anatomie', 'category_id' => $id]);
        $this->addBatch($g2->id, [['Biceps ?', 'Bras', 'Jambe', 'Dos'],['Quadriceps ?', 'Cuisse', 'Bras', 'Cou'],['Pectoraux ?', 'Poitrine', 'Dos', 'Abdos'],['Abdominaux ?', 'Ventre', 'Tête', 'Pied'],['Triceps ?', 'Arrière bras', 'Mollet', 'Dos'],['Deltoïdes ?', 'Épaules', 'Main', 'Cou'],['Dorsaux ?', 'Dos', 'Bras', 'Ventre'],['Fessiers ?', 'Fesses', 'Main', 'Bras'],['Mollets ?', 'Jambes bas', 'Cou', 'Dos'],['Trapèzes ?', 'Haut dos', 'Ventre', 'Main']]);
        $g3 = Quiz::create(['title' => 'Programmes', 'category_id' => $id]);
        $this->addBatch($g3->id, [['Full Body ?', 'Tout corps', 'Bras seul', 'Jambes seul'],['Push ?', 'Pousser', 'Tirer', 'Courir'],['Pull ?', 'Tirer', 'Pousser', 'Sauter'],['Squat ?', 'Jambes', 'Bras', 'Épaules'],['Deadlift ?', 'Dos/Jambes', 'Biceps', 'Cou'],['Bench Press ?', 'Pectoraux', 'Mollet', 'Dos'],['Cardio ?', 'Cœur', 'Force', 'Muscle'],['Repos ?', 'Récupération', 'Perte temps', 'Fatigue'],['Série ?', 'Groupe reps', '1 rep', 'Pause'],['Echec ?', 'Plus de rep', 'Arrêt', 'Peur']]);
    }

    private function seedCulture($id) {
        $c1 = Quiz::create(['title' => 'Histoire', 'category_id' => $id]);
        $this->addBatch($c1->id, [['Capitale Maroc ?', 'Rabat', 'Casa', 'Tanger'],['Indép ?', '1956', '1912', '1944'],['Marche ?', '1975', '1960', '1980'],['Roi ?', 'Med VI', 'Hassan II', 'Med V'],['Fès fondée ?', '789', '1000', '1200'],['Dynastie ?', 'Alaouite', 'Idrisside', 'Saadienne'],['Quaraouiyine ?', 'Université', 'Palais', 'Souk'],['Ibn Battuta ?', 'Voyageur', 'Médecin', 'Poète'],['Drapeau ?', 'Rouge/Vert', 'Bleu', 'Noir'],['Guerre ?', '3 Glorieuses', '100 ans', 'Froide']]);
        $c2 = Quiz::create(['title' => 'Géographie', 'category_id' => $id]);
        $this->addBatch($c2->id, [['Haut mont ?', 'Toubkal', 'Atlas', 'Rif'],['Océan Maroc ?', 'Atlantique', 'Indien', 'Pacifique'],['Continent ?', 'Afrique', 'Asie', 'Europe'],['Voisin Nord ?', 'Espagne', 'Italie', 'France'],['Voisin Est ?', 'Algérie', 'Mali', 'Libye'],['Détroit ?', 'Gibraltar', 'Suez', 'Panama'],['Fleuve ?', 'Oum Er-Rbia', 'Nil', 'Sénégal'],['Ville Bleue ?', 'Chefchaouen', 'Essaouira', 'Ifrane'],['Désert ?', 'Sahara', 'Gobi', 'Atacama'],['Nil ?', 'Egypte', 'Maroc', 'Tunisie']]);
        $c3 = Quiz::create(['title' => 'Sciences', 'category_id' => $id]);
        $this->addBatch($c3->id, [['H2O ?', 'Eau', 'Sel', 'Sucre'],['Planète Rouge ?', 'Mars', 'Vénus', 'Jupiter'],['Soleil ?', 'Étoile', 'Planète', 'Lune'],['Vitesse lum ?', '300k km/s', '100k', '500k'],['Oxygène ?', 'Respiration', 'Manger', 'Dormir'],['Newton ?', 'Gravité', 'Elec', 'Vitesse'],['Einstein ?', 'Relativité', 'Microscope', 'Radio'],['Cœur ?', 'Sang', 'Penser', 'Digérer'],['Électricité ?', 'Électrons', 'Protons', 'Neutrons'],['Lune ?', 'Satellite', 'Planète', 'Etoile']]);
    }

    private function addBatch($quizId, $questions) {
        foreach ($questions as $q) {
            $question = Question::create(['question_text' => $q[0], 'quiz_id' => $quizId]);
            Answer::create(['answer_text' => $q[1], 'is_correct' => 1, 'question_id' => $question->id]);
            Answer::create(['answer_text' => $q[2], 'is_correct' => 0, 'question_id' => $question->id]);
            Answer::create(['answer_text' => $q[3], 'is_correct' => 0, 'question_id' => $question->id]);
        }
    }
}