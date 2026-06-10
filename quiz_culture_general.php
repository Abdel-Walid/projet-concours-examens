<?php
session_start();

// Sécurité : Vérifier si le candidat est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

// -------------------------------------------------------------------------
// BANQUE DE DONNÉES : Stock massif de 100 questions de culture générale
// -------------------------------------------------------------------------
$banque_questions = [
    1 => [
        'question' => 'Quelle est la capitale du Burkina Faso ?',
        'options' => ['bobo' => 'Bobo-Dioulasso', 'ouagadougou' => 'Ouagadougou', 'koudougou' => 'Koudougou'],
        'reponse' => 'ouagadougou'
    ],
    2 => [
        'question' => 'En quelle année le Burkina Faso a-t-il obtenu son indépendance ?',
        'options' => ['1958' => '1958', '1960' => '1960', '1984' => '1984'],
        'reponse' => '1960'
    ],
    3 => [
        'question' => "Que signifie l'acronyme PHP ?",
        'options' => ['php' => 'PHP: Hypertext Preprocessor', 'personal' => 'Personal Home Page', 'preprocessor' => 'Private Hyper Text'],
        'reponse' => 'php'
    ],
    4 => [
        'question' => 'À quelle famille linguistique appartient la langue Dioula ?',
        'options' => ['gour' => 'Les langues Gour (voltaïques)', 'mande' => 'Les langues Mandé', 'afroasiatique' => 'Les langues Afro-asiatiques'],
        'reponse' => 'mande'
    ],
    5 => [
        'question' => 'Dans quelle sous-région se trouve la CEDEAO ?',
        'options' => ['afrique_centrale' => 'Afrique Centrale', 'afrique_est' => 'Afrique de l\'Est', 'afrique_ouest' => 'Afrique de l\'Ouest'],
        'reponse' => 'afrique_ouest'
    ],
    6 => [
        'question' => 'Lequel de ces fleuves ne coule pas au Burkina Faso ?',
        'options' => ['mouhoun' => 'Le Mouhoun', 'nakambe' => 'Le Nakambé', 'fleuve_rouge' => 'Le Fleuve Rouge'],
        'reponse' => 'fleuve_rouge'
    ],
    7 => [
        'question' => 'Quelle est l\'étoile la plus proche de la Terre ?',
        'options' => ['lune' => 'La Lune', 'soleil' => 'Le Soleil', 'proxima' => 'Proxima du Centaure'],
        'reponse' => 'soleil'
    ],
    8 => [
        'question' => 'Quelle est la capitale du Japon ?',
        'options' => ['seoul' => 'Séoul', 'pekin' => 'Pékin', 'tokyo' => 'Tokyo'],
        'reponse' => 'tokyo'
    ],
    9 => [
        'question' => 'Combien de faces possède un cube ?',
        'options' => ['4' => '4 faces', '6' => '6 faces', '8' => '8 faces'],
        'reponse' => '6'
    ],
    10 => [
        'question' => 'Quel est l\'élément chimique le plus abondant dans l\'univers ?',
        'options' => ['oxygene' => 'L\'Oxygène', 'hydrogene' => 'L\'Hydrogène', 'carbone' => 'Le Carbone'],
        'reponse' => 'hydrogene'
    ],
    11 => [
        'question' => 'Qui a écrit le célèbre roman mondial "Don Quichotte" ?',
        'options' => ['shakespeare' => 'William Shakespeare', 'cervantes' => 'Miguel de Cervantes', 'hugo' => 'Victor Hugo'],
        'reponse' => 'cervantes'
    ],
    12 => [
        'question' => 'Quel est le plus long fleuve du monde ?',
        'options' => ['nil' => 'Le Nil', 'amazonie' => 'L\'Amazone', 'mississippi' => 'Le Mississippi'],
        'reponse' => 'amazonie'
    ],
    13 => [
        'question' => 'Quelles sont les couleurs de base du drapeau de la France ?',
        'options' => ['vert_jaune_rouge' => 'Vert, Jaune, Rouge', 'bleu_blanc_rouge' => 'Bleu, Blanc, Rouge', 'noir_rouge_jaune' => 'Noir, Rouge, Jaune'],
        'reponse' => 'bleu_blanc_rouge'
    ],
    14 => [
        'question' => 'En quelle année s\'est terminée la Seconde Guerre mondiale ?',
        'options' => ['1918' => '1918', '1939' => '1939', '1945' => '1945'],
        'reponse' => '1945'
    ],
    15 => [
        'question' => 'Quel pays a remporté la Coupe du Monde de football en 2006 ?',
        'options' => ['france' => 'La France', 'italie' => 'L\'Italie', 'bresil' => 'Le Brésil'],
        'reponse' => 'italie'
    ],
    16 => [
        'question' => 'Dans quel continent se trouve le désert du Sahara ?',
        'options' => ['asie' => 'Asie', 'afrique' => 'Afrique', 'amerique' => 'Amérique'],
        'reponse' => 'afrique'
    ],
    17 => [
        'question' => 'Quel est le symbole chimique de l\'élément "Or" ?',
        'options' => ['ag' => 'Ag', 'au' => 'Au', 'al' => 'Al'],
        'reponse' => 'au'
    ],
    18 => [
        'question' => 'Quel animal est connu pour être le plus rapide sur terre ferme ?',
        'options' => ['lion' => 'Le Lion', 'guepard' => 'Le Guépard', 'antilope' => 'L\'Antilope'],
        'reponse' => 'guepard'
    ],
    19 => [
        'question' => 'Qui a composé "Les Quatre Saisons" ?',
        'options' => ['mozart' => 'Mozart', 'vivaldi' => 'Vivaldi', 'beethoven' => 'Beethoven'],
        'reponse' => 'vivaldi'
    ],
    20 => [
        'question' => 'Comment s\'appelle le marché boursier commun basé à Abidjan ?',
        'options' => ['bceao' => 'BCEAO', 'cac40' => 'CAC 40', 'brvm' => 'BRVM'],
        'reponse' => 'brvm'
    ],
    21 => [
        'question' => 'Quel est l\'océan le plus vaste de la planète ?',
        'options' => ['atlantique' => 'Océan Atlantique', 'indien' => 'Océan Indien', 'pacifique' => 'Océan Pacifique'],
        'reponse' => 'pacifique'
    ],
    22 => [
        'question' => 'Quel pays africain est surnommé le "Pays des Hommes Intègres" ?',
        'options' => ['mali' => 'Mali', 'burkina' => 'Burkina Faso', 'senegal' => 'Sénégal'],
        'reponse' => 'burkina'
    ],
    23 => [
        'question' => 'Quel est le plus grand continent du monde en superficie ?',
        'options' => ['afrique' => 'Afrique', 'asie' => 'Asie', 'amerique' => 'Amérique du Nord'],
        'reponse' => 'asie'
    ],
    24 => [
        'question' => 'Quel gaz les plantes absorbent-elles principalement pendant la journée ?',
        'options' => ['oxygene' => 'L\'Oxygène', 'co2' => 'Le Dioxyde de carbone (CO2)', 'azote' => 'L\'Azote'],
        'reponse' => 'co2'
    ],
    25 => [
        'question' => 'Qui est l\'auteur de la célèbre peinture "La Joconde" ?',
        'options' => ['vinci' => 'Léonard de Vinci', 'picasso' => 'Pablo Picasso', 'monet' => 'Claude Monet'],
        'reponse' => 'vinci'
    ],
    26 => [
        'question' => 'Quel est l\'organe le plus volumineux et lourd du corps humain ?',
        'options' => ['cerveau' => 'Le cerveau', 'foie' => 'Le foie', 'peau' => 'La peau'],
        'reponse' => 'peau'
    ],
    27 => [
        'question' => 'Dans quelle ville se trouve le siège de l\'Union Africaine ?',
        'options' => ['addis' => 'Addis-Abeba', 'nairobi' => 'Nairobi', 'pretoria' => 'Pretoria'],
        'reponse' => 'addis'
    ],
    28 => [
        'question' => 'Quelle est la monnaie officielle utilisée au Burkina Faso ?',
        'options' => ['naira' => 'Naira', 'cfa' => 'Franc CFA (XOF)', 'cedi' => 'Cedi'],
        'reponse' => 'cfa'
    ],
    29 => [
        'question' => 'Quel monument historique célèbre se trouve à Paris en France ?',
        'options' => ['liberte' => 'La Statue de la Liberté', 'bigben' => 'Big Ben', 'eiffel' => 'La Tour Eiffel'],
        'reponse' => 'eiffel'
    ],
    30 => [
        'question' => 'Combien de minutes y a-t-il dans une journée complète de 24 heures ?',
        'options' => ['1200' => '1200 minutes', '1440' => '1440 minutes', '3600' => '3600 minutes'],
        'reponse' => '1440'
    ],
    31 => [
        'question' => 'Quelle planète du système solaire est surnommée la planète rouge ?',
        'options' => ['venus' => 'Vénus', 'mars' => 'Mars', 'jupiter' => 'Jupiter'],
        'reponse' => 'mars'
    ],
    32 => [
        'question' => 'Quel pays a fait don de la Statue de la Liberté aux États-Unis ?',
        'options' => ['angleterre' => 'L\'Angleterre', 'france' => 'La France', 'allemagne' => 'L\'Allemagne'],
        'reponse' => 'france'
    ],
    33 => [
        'question' => 'Quel est le métal le plus léger sur Terre ?',
        'options' => ['fer' => 'Le Fer', 'aluminium' => 'L\'Aluminium', 'lithium' => 'Le Lithium'],
        'reponse' => 'lithium'
    ],
    34 => [
        'question' => 'Combien d\'os un être humain adulte possède-t-il environ ?',
        'options' => ['106' => '106 os', '206' => '206 os', '306' => '306 os'],
        'reponse' => '206'
    ],
    35 => [
        'question' => 'Dans quelle ville du Burkina Faso se déroule habituellement le SIAO ?',
        'options' => ['bobo' => 'Bobo-Dioulasso', 'ouagadougou' => 'Ouagadougou', 'koudougou' => 'Koudougou'],
        'reponse' => 'ouagadougou'
    ],
    36 => [
        'question' => 'Quelle est la principale matière première d\'exportation agricole du Burkina Faso ?',
        'options' => ['cafe' => 'Le Café', 'coton' => 'Le Coton', 'cacao' => 'Le Cacao'],
        'reponse' => 'coton'
    ],
    37 => [
        'question' => 'Quel explorateur est célèbre pour avoir découvert l\'Amérique en 1492 ?',
        'options' => ['magellan' => 'Fernand de Magellan', 'colomb' => 'Christophe Colomb', 'vasco' => 'Vasco de Gama'],
        'reponse' => 'colomb'
    ],
    38 => [
        'question' => 'Quel pays africain possède la plus grande population ?',
        'options' => ['egypte' => 'L\'Égypte', 'afrique_sud' => 'L\'Afrique du Sud', 'nigeria' => 'Le Nigeria'],
        'reponse' => 'nigeria'
    ],
    39 => [
        'question' => 'Quel écrivain a rédigé la célèbre pièce de théâtre romaine "Les Misérables" ?',
        'options' => ['moliere' => 'Molière', 'hugo' => 'Victor Hugo', 'zola' => 'Émile Zola'],
        'reponse' => 'hugo'
    ],
    40 => [
        'question' => 'Quelle est la vitesse de la lumière dans le vide ?',
        'options' => ['150k' => 'Environ 150 000 km/s', '300k' => 'Environ 300 000 km/s', '450k' => 'Environ 450 000 km/s'],
        'reponse' => '300k'
    ],
    41 => [
        'question' => 'Quelle mer sépare l\'Europe de l\'Afrique ?',
        'options' => ['rouge' => 'La mer Rouge', 'noire' => 'La mer Noire', 'mediterranee' => 'La mer Méditerranée'],
        'reponse' => 'mediterranee'
    ],
    42 => [
        'question' => 'Quel scientifique a formulé la théorie de la Relativité Générale ?',
        'options' => ['newton' => 'Isaac Newton', 'einstein' => 'Albert Einstein', 'galilee' => 'Galilée'],
        'reponse' => 'einstein'
    ],
    43 => [
        'question' => 'Quel pays a inventé la boussole et le papier ?',
        'options' => ['inde' => 'L\'Inde', 'egypte_a' => 'L\'Égypte ancienne', 'chine' => 'La Chine'],
        'reponse' => 'chine'
    ],
    44 => [
        'question' => 'Quelle institution financière sous-régionale émet le Franc CFA en Afrique de l\'Ouest ?',
        'options' => ['bceao' => 'La BCEAO', 'beac' => 'La BEAC', 'bidc' => 'La BIDC'],
        'reponse' => 'bceao'
    ],
    45 => [
        'question' => 'Quel est le nom de la chaîne de montagnes la plus haute du monde ?',
        'options' => ['alpes' => 'Les Alpes', 'andes' => 'La cordillère des Andes', 'himalaya' => 'L\'Himalaya'],
        'reponse' => 'himalaya'
    ],
    46 => [
        'question' => 'En quelle année a éclaté la Première Guerre mondiale ?',
        'options' => ['1914' => '1914', '1918' => '1918', '1939' => '1939'],
        'reponse' => '1914'
    ],
    47 => [
        'question' => 'Quel est l\'alliage métallique obtenu en mélangeant du cuivre et de l\'étain ?',
        'options' => ['bronze' => 'Le Bronze', 'laiton' => 'Le Laiton', 'acier' => 'L\'Acier'],
        'reponse' => 'bronze'
    ],
    48 => [
        'question' => 'Combien de pays composent l\'Alliance des États du Sahel (AES) ?',
        'options' => ['2' => '2 pays', '3' => '3 pays', '5' => '5 pays'],
        'reponse' => '3'
    ],
    49 => [
        'question' => 'Quel est le plus grand oiseau vivant actuellement sur la planète ?',
        'options' => ['aigle' => 'L\'Aigle royal', 'autruche' => 'L\'Autruche', 'albatros' => 'L\'Albatros'],
        'reponse' => 'autruche'
    ],
    50 => [
        'question' => 'Quel peintre espagnol est connu comme le maître du cubisme ?',
        'options' => ['dali' => 'Salvador Dalí', 'picasso' => 'Pablo Picasso', 'goya' => 'Francisco de Goya'],
        'reponse' => 'picasso'
    ],
    51 => [
        'question' => 'Quel pays abrite les célèbres pyramides de Gizeh ?',
        'options' => ['soudan' => 'Le Soudan', 'egypte' => 'L\'Égypte', 'mexique' => 'Le Mexique'],
        'reponse' => 'egypte'
    ],
    52 => [
        'question' => 'Quel est l\'élément le plus dur connu dans la nature ?',
        'options' => ['quartz' => 'Le Quartz', 'titane' => 'Le Titane', 'diamant' => 'Le Diamant'],
        'reponse' => 'diamant'
    ],
    53 => [
        'question' => 'Quel festival de cinéma de renommée panafricaine se tient à Ouagadougou ?',
        'options' => ['fespaco' => 'Le FESPACO', 'fitmo' => 'Le FITMO', 'siao_fest' => 'Le SIAO'],
        'reponse' => 'fespaco'
    ],
    54 => [
        'question' => 'Quel est l\'ancêtre historique du nom actuel "Burkina Faso" ?',
        'options' => ['dahomey' => 'Le Dahomey', 'haute_volta' => 'La Haute-Volta', 'soudan_f' => 'Le Soudan Français'],
        'reponse' => 'haute_volta'
    ],
    55 => [
        'question' => 'Quel monument imposant a été érigé à Ouagadougou dans le quartier Ouaga 2000 ?',
        'options' => ['heros' => 'Le Monument des Héros Nationaux', 'martyrs' => 'Le Monument des Martyrs', 'cineastes' => 'La Place des Cinéastes'],
        'reponse' => 'heros'
    ],
    56 => [
        'question' => 'Quelle est la formule chimique de l\'eau pure ?',
        'options' => ['co2' => 'CO2', 'h2o' => 'H2O', 'nacl' => 'NaCl'],
        'reponse' => 'h2o'
    ],
    57 => [
        'question' => 'Quelle langue officielle est historiquement partagée par le plus grand nombre d\'États d\'Afrique de l\'Ouest ?',
        'options' => ['anglais' => 'L\'Anglais', 'francais' => 'Le Français', 'portugais' => 'Le Portugais'],
        'reponse' => 'francais'
    ],
    58 => [
        'question' => 'Quel est le nom de la monnaie unique d\'Afrique de l\'Est (notamment au Kenya) ?',
        'options' => ['shilling' => 'Le Shilling', 'birr' => 'Le Birr', 'kwacha' => 'Le Kwacha'],
        'reponse' => 'shilling'
    ],
    59 => [
        'question' => 'Dans quel pays d\'Europe se trouve la célèbre Tour de Pise ?',
        'options' => ['espagne' => 'L\'Espagne', 'france' => 'La France', 'italie' => 'L\'Italie'],
        'reponse' => 'italie'
    ],
    60 => [
        'question' => 'Qui a été le leader emblématique de la révolution burkinabè en 1983 ?',
        'options' => ['lamizana' => 'Aboubakar Sangoulé Lamizana', 'sankara' => 'Thomas Sankara', 'compaore' => 'Blaise Compaoré'],
        'reponse' => 'sankara'
    ],
    61 => [
        'question' => 'Quelle planète possède les anneaux les plus visibles du système solaire ?',
        'options' => ['saturne' => 'Saturne', 'neptune' => 'Neptune', 'uranus' => 'Uranus'],
        'reponse' => 'saturne'
    ],
    62 => [
        'question' => 'Quel inventeur américain a breveté l\'ampoule électrique à incandescence ?',
        'options' => ['tesla' => 'Nikola Tesla', 'edison' => 'Thomas Edison', 'bell' => 'Alexander Graham Bell'],
        'reponse' => 'edison'
    ],
    63 => [
        'question' => 'Dans quel domaine s\'illustre un athlète qui remporte le tournoi de Roland-Garros ?',
        'options' => ['football' => 'Le Football', 'tennis' => 'Le Tennis', 'cyclisme' => 'Le Cyclisme'],
        'reponse' => 'tennis'
    ],
    64 => [
        'question' => 'Combien de pays limitrophes entourent directement le territoire du Burkina Faso ?',
        'options' => ['4' => '4 pays', '5' => '5 pays', '6' => '6 pays'],
        'reponse' => '6'
    ],
    65 => [
        'question' => 'Quelle est l\'unité de mesure officielle de la fréquence électrique ?',
        'options' => ['watt' => 'Le Watt', 'volt' => 'Le Volt', 'hertz' => 'Le Hertz'],
        'reponse' => 'hertz'
    ],
    66 => [
        'question' => 'Quel est le plus grand lac naturel d\'Afrique ?',
        'options' => ['tanganyika' => 'Le lac Tanganyika', 'victoria' => 'Le lac Victoria', 'tchad' => 'Le lac Tchad'],
        'reponse' => 'victoria'
    ],
    67 => [
        'question' => 'Quel pays européen a pour capitale la ville de Berlin ?',
        'options' => ['allemagne' => 'L\'Allemagne', 'autriche' => 'L\'Autriche', 'belgique' => 'La Belgique'],
        'reponse' => 'allemagne'
    ],
    68 => [
        'question' => 'Quel organe humain filtre le sang et produit l\'urine ?',
        'options' => ['foie' => 'Le Foie', 'reins' => 'Les Reins', 'pancreas' => 'Le Pancréas'],
        'reponse' => 'reins'
    ],
    69 => [
        'question' => 'Qui a peint le célèbre plafond de la chapelle Sixtine à Rome ?',
        'options' => ['vinci' => 'Léonard de Vinci', 'michelange' => 'Michel-Ange', 'raphael' => 'Raphaël'],
        'reponse' => 'michelange'
    ],
    70 => [
        'question' => 'Quelle ville est historiquement la deuxième plus grande ville du Burkina Faso ?',
        'options' => ['koudougou' => 'Koudougou', 'bobo' => 'Bobo-Dioulasso', 'ouahigouya' => 'Ouahigouya'],
        'reponse' => 'bobo'
    ],
    71 => [
        'question' => 'Quel est le nom du plus grand océan qui borde le continent africain à l\'est ?',
        'options' => ['atlantique' => 'L\'océan Atlantique', 'indien' => 'L\'océan Indien', 'pacifique' => 'L\'océan Pacifique'],
        'reponse' => 'indien'
    ],
    72 => [
        'question' => 'Lequel de ces systèmes d\'exploitation est un projet Open Source basé sur Linux ?',
        'options' => ['windows' => 'Windows 11', 'ubuntu' => 'Ubuntu', 'macos' => 'macOS'],
        'reponse' => 'ubuntu'
    ],
    73 => [
        'question' => 'Combien de bits forment un seul octet en informatique ?',
        'options' => ['4' => '4 bits', '8' => '8 bits', '16' => '16 bits'],
        'reponse' => '8'
    ],
    74 => [
        'question' => 'Qui a découvert la pénicilline en 1928, révolutionnant la médecine moderne ?',
        'options' => ['pasteur' => 'Louis Pasteur', 'fleming' => 'Alexander Fleming', 'curie' => 'Marie Curie'],
        'reponse' => 'fleming'
    ],
    75 => [
        'question' => 'Quelle structure de données informatique fonctionne selon le principe LIFO (Last In, First Out) ?',
        'options' => ['pile' => 'Une Pile (Stack)', 'file' => 'Une File (Queue)', 'arbre' => 'Un Arbre binaire'],
        'reponse' => 'pile'
    ],
    76 => [
        'question' => 'Quelle est la devise nationale du Burkina Faso inscrite sur ses armoiries ?',
        'options' => ['justice_progres' => 'La Patrie ou la mort, nous vaincrons !', 'unite_progres_justice' => 'Unité - Progrès - Justice', 'travail_liberte' => 'Unité - Travail - Justice'],
        'reponse' => 'unite_progres_justice'
    ],
    77 => [
        'question' => 'Quel fleuve traverse l\'Égypte avant de se jeter dans la mer Méditerranée ?',
        'options' => ['congo' => 'Le fleuve Congo', 'niger' => 'Le fleuve Niger', 'nil' => 'Le Nil'],
        'reponse' => 'nil'
    ],
    78 => [
        'question' => 'Quel composant d\'ordinateur est considéré comme son cerveau exécutif principal ?',
        'options' => ['ram' => 'La Mémoire RAM', 'cpu' => 'Le Processeur (CPU)', 'gpu' => 'La Carte Graphique'],
        'reponse' => 'cpu'
    ],
    79 => [
        'question' => 'Quelle est la capitale du Canada ?',
        'options' => ['toronto' => 'Toronto', 'montreal' => 'Montréal', 'ottawa' => 'Ottawa'],
        'reponse' => 'ottawa'
    ],
    80 => [
        'question' => 'Quel pays a remporté la toute première Coupe du Monde de football en 1930 ?',
        'options' => ['bresil' => 'Le Brésil', 'uruguay' => 'L\'Uruguay', 'argentine' => 'L\'Argentine'],
        'reponse' => 'uruguay'
    ],
    81 => [
        'question' => 'Quel gaz compose la majeure partie de l\'air de l\'atmosphère terrestre (environ 78%) ?',
        'options' => ['oxygene' => 'L\'Oxygène', 'azote' => 'L\'Azote', 'argon' => 'L\'Argon'],
        'reponse' => 'azote'
    ],
    82 => [
        'question' => 'Dans quelle ville du Burkina Faso se trouvent les célèbres cascades de Karfiguéla ?',
        'options' => ['banfora' => 'Banfora', 'gaoua' => 'Gaoua', 'dedougou' => 'Dédougou'],
        'reponse' => 'banfora'
    ],
    83 => [
        'question' => 'Quel est le nom de la couche protectrice gazeuse située dans la haute atmosphère de la Terre ?',
        'options' => ['ozone' => 'La couche d\'ozone', 'methane' => 'La couche de méthane', 'ionosphere' => 'La magnétosphère'],
        'reponse' => 'ozone'
    ],
    84 => [
        'question' => 'Quelle est la monnaie officielle du Royaume-Uni ?',
        'options' => ['euro' => 'L\'Euro', 'dollar' => 'Le Dollar', 'livre' => 'La Livre Sterling'],
        'reponse' => 'livre'
    ],
    85 => [
        'question' => 'Quel pays d\'Afrique de l\'Ouest possède le plus long littoral maritime ?',
        'options' => ['ghana' => 'Le Ghana', 'cote_ivoire' => 'La Côte d\'Ivoire', 'senegal' => 'Le Sénégal'],
        'reponse' => 'cote_ivoire'
    ],
    86 => [
        'question' => 'Quel est le plus grand pays du monde en termes de superficie totale ?',
        'options' => ['usa' => 'Les États-Unis', 'chine' => 'La Chine', 'russie' => 'La Russie'],
        'reponse' => 'russie'
    ],
    87 => [
        'question' => 'Quel écrivain burkinabè a écrit l\'œuvre célèbre "Crépuscule des temps anciens" ?',
        'options' => ['nazi_boni' => 'Nazi Boni', 'pacere' => 'Titinga Frédéric Pacéré', 'ki_zerbo' => 'Joseph Ki-Zerbo'],
        'reponse' => 'nazi_boni'
    ],
    88 => [
        'question' => 'Quelle est la capitale officielle du Mali voisin ?',
        'options' => ['niamey' => 'Niamey', 'bamako' => 'Bamako', 'conakry' => 'Conakry'],
        'reponse' => 'bamako'
    ],
    89 => [
        'question' => 'Quel est le point culminant du relief géographique du Burkina Faso ?',
        'options' => ['tenakourou' => 'Le Mont Tenakourou', 'woti' => 'Le pic de Woti', 'banfora_f' => 'La falaise de Banfora'],
        'reponse' => 'tenakourou'
    ],
    90 => [
        'question' => 'Quelle est la durée exacte du mandat d\'un délégué de promotion universitaire classique ?',
        'options' => ['1' => '1 an universitaire', '2' => '2 ans universitaires', '6_m' => '6 mois'],
        'reponse' => '1'
    ],
    91 => [
        'question' => 'Lequel de ces réseaux sociaux est principalement axé sur les relations et CV professionnels ?',
        'options' => ['facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram'],
        'reponse' => 'linkedin'
    ],
    92 => [
        'question' => 'Quel protocole réseau sécurisé est cryptographiquement utilisé pour administrer à distance une machine Linux via terminal ?',
        'options' => ['telnet' => 'Telnet', 'ssh' => 'SSH (Secure Shell)', 'ftp' => 'FTP'],
        'reponse' => 'ssh'
    ],
    93 => [
        'question' => 'Quelle structure mathématique et de programmation ordonne ses nœuds par valeurs "Enfant Gauche" et "Enfant Droite" ?',
        'options' => ['liste' => 'Une liste chaînée', 'arbre_b' => 'Un arbre binaire de recherche', 'graphe' => 'Un graphe cyclique'],
        'reponse' => 'arbre_b'
    ],
    94 => [
        'question' => 'Quel est le nom de l\'historien burkinabè de renommée internationale auteur de "Histoire de l\'Afrique noire" ?',
        'options' => ['ki_zerbo' => 'Joseph Ki-Zerbo', 'guissou' => 'Basile Guissou', 'sanon' => 'Jean-Marie Sanon'],
        'reponse' => 'ki_zerbo'
    ],
    95 => [
        'question' => 'En quelle année la Haute-Volta a-t-elle été rebaptisée officiellement "Burkina Faso" ?',
        'options' => ['1960' => '1960', '1983' => '1983', '1984' => '1984'],
        'reponse' => '1984'
    ],
    96 => [
        'question' => 'Quel oiseau légendaire et mythologique renaît toujours de ses propres cendres ?',
        'options' => ['griffon' => 'Le Griffon', 'phenix' => 'Le Phénix', 'pegase' => 'Pégase'],
        'reponse' => 'phenix'
    ],
    97 => [
        'question' => 'Quel pays d\'Afrique du Nord possède la ville touristique de Marrakech ?',
        'options' => ['algerie' => 'L\'Algérie', 'tunisie' => 'La Tunisie', 'maroc' => 'Le Maroc'],
        'reponse' => 'maroc'
    ],
    98 => [
        'question' => 'Quel vitamine essentielle est majoritairement synthétisée par l\'exposition modérée de la peau au Soleil ?',
        'options' => ['vit_c' => 'Vitamine C', 'vit_d' => 'Vitamine D', 'vit_b12' => 'Vitamine B12'],
        'reponse' => 'vit_d'
    ],
    99 => [
        'question' => 'Quelle est l\'adresse IP de passerelle par défaut classique la plus fréquente pour configurer un routeur de réseau local ?',
        'options' => ['local' => '127.0.0.1', 'dns' => '8.8.8.8', 'gateway' => '192.168.1.1'],
        'reponse' => 'gateway'
    ],
    100 => [
        'question' => 'Dans quel pays d\'Asie se trouve la célèbre structure défensive de la "Grande Muraille" ?',
        'options' => ['japon' => 'Le Japon', 'chine' => 'La Chine', 'inde' => 'L\'Inde'],
        'reponse' => 'chine'
    ]
];

$total_questions = 20;
$score = null;
$message_classement = "";

// 1. GENERATION OU RECUPERATION DES QUESTIONS ALEATOIRES
if (!isset($_SESSION['quiz_questions']) || isset($_GET['refresh'])) {
    // Sélectionner 20 clés aléatoires de manière totalement équitable parmi les 100 questions
    $cles_aleatoires = array_rand($banque_questions, $total_questions);
    shuffle($cles_aleatoires); // Mélanger pour ne pas les avoir dans l'ordre croissant des IDs
    
    $_SESSION['quiz_questions'] = [];
    foreach ($cles_aleatoires as $cle) {
        $_SESSION['quiz_questions'][$cle] = $banque_questions[$cle];
    }
}

$questions_du_test = $_SESSION['quiz_questions'];

// 2. TRAITEMENT DES REPONSES APRES SOUMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $score = 0;
    
    // Parcourir les 20 questions sélectionnées pour vérifier les réponses envoyées
    foreach ($questions_du_test as $id_q => $donnees_q) {
        $reponse_candidat = $_POST['q_' . $id_q] ?? '';
        if ($reponse_candidat === $donnees_q['reponse']) {
            $score++;
        }
    }

    // Message personnalisé selon la note finale
    if ($score === $total_questions) {
        $message_classement = "Impressionnant ! Un sans-faute parfait de 20/20. Votre culture générale est immense !";
    } elseif ($score >= 14) {
        $message_classement = "Très bon score ! Vous possédez une excellente culture générale.";
    } elseif ($score >= 10) {
        $message_classement = "Vous obtenez la moyenne ! C'est un score honorable, continuez ainsi.";
    } else {
        $message_classement = "Score insuffisant... N'hésitez pas à refaire le test pour vous améliorer !";
    }
    
    // Nettoyer la sélection pour forcer un tout nouveau tirage aléatoire au prochain accès
    unset($_SESSION['quiz_questions']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Culture Générale Dynamique (100 Questions)</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #f0f4f8; color: #1e293b; padding: 20px; }
        .quiz-container { max-width: 750px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); position: relative; }
        h1 { color: #2563eb; margin-bottom: 20px; font-size: 24px; }
        
        .timer-box { position: sticky; top: 10px; float: right; background: #fee2e2; border: 2px solid #ef4444; color: #b91c1c; padding: 10px 18px; border-radius: 8px; font-weight: bold; font-size: 18px; display: flex; align-items: center; gap: 8px; z-index: 100; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        
        .question-block { margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #f1f5f9; clear: both; }
        .question-text { font-size: 16px; font-weight: 600; margin-bottom: 12px; color: #334155; line-height: 1.5; }
        .option-label { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; cursor: pointer; font-size: 15px; color: #475569; padding: 8px; border-radius: 6px; transition: background 0.2s; }
        .option-label:hover { background: #f8fafc; }
        input[type="radio"] { width: 18px; height: 18px; accent-color: #2563eb; }
        .btn-submit { padding: 12px 24px; background: #10b981; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.2s; width: 100%; margin-top: 15px; }
        .btn-submit:hover { background: #059669; }
        .btn-back { display: inline-block; margin-top: 20px; color: #2563eb; text-decoration: none; font-weight: 600; }
        .btn-back:hover { text-decoration: underline; }
        .result-box { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 20px; border-radius: 8px; margin-bottom: 25px; text-align: center; }
        .result-box h2 { font-size: 22px; margin-bottom: 5px; }
    </style>
</head>
<body>

<div class="quiz-container">

    <?php if ($score === null): ?>
        <div class="timer-box" id="timer-container">
            ⏱️ Temps restant : <span id="countdown">05:00</span>
        </div>
    <?php endif; ?>

    <h1>📝 Quiz : Culture Générale Aléatoire (20 / 100 Questions)</h1>

    <?php if ($score !== null): ?>
        <div class="result-box">
            <h2>Votre Score : <?= $score ?> / <?= $total_questions ?></h2>
            <p><?= $message_classement ?></p>
        </div>
    <?php endif; ?>

    <form id="quizForm" action="quiz_culture_general.php" method="POST">
        
        <?php 
        $index = 1;
        foreach ($questions_du_test as $id_q => $donnees_q): 
        ?>
            <div class="question-block">
                <p class="question-text"><?= $index ?>. <?= htmlspecialchars($donnees_q['question']) ?></p>
                <?php foreach ($donnees_q['options'] as $valeur_cle => $texte_option): ?>
                    <label class="option-label">
                        <input type="radio" name="q_<?= $id_q ?>" value="<?= $valeur_cle ?>" required> 
                        <?= htmlspecialchars($texte_option) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php 
        $index++;
        endforeach; 
        ?>

        <?php if ($score === null): ?>
            <button type="submit" class="btn-submit">Soumettre mes réponses</button>
        <?php endif; ?>
    </form>
    <a href="dashboard.php" class="btn-back">← Retour au tableau de bord</a>
</div>

<?php if ($score === null): ?>
<script type="text/javascript">
    let tempsRestant = 5 * 60; 
    const affichageTimer = document.getElementById('countdown');
    const formulaire = document.getElementById('quizForm');

    const horloge = setInterval(function() {
        let minutes = Math.floor(tempsRestant / 60);
        let secondes = tempsRestant % 60;

        minutes = minutes < 10 ? '0' + minutes : minutes;
        secondes = secondes < 10 ? '0' + secondes : secondes;

        affichageTimer.textContent = minutes + ":" + secondes;

        if (tempsRestant <= 60) {
            document.getElementById('timer-container').style.background = '#fecaca';
        }

        if (tempsRestant <= 0) {
            clearInterval(horloge);
            alert("Le temps imparti de 5 minutes est écoulé ! Vos réponses vont être soumises d'office.");
            
            // Retrait des attributs requis pour permettre une soumission partielle
            const inputs = formulaire.querySelectorAll('input[required]');
            inputs.forEach(input => input.removeAttribute('required'));

            formulaire.submit();
        }

        tempsRestant--;
    }, 1000);
</script>
<?php endif; ?>

</body>
</html>