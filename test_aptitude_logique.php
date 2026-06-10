<?php
session_start();

// Sécurité : Vérifier si le candidat est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

// -------------------------------------------------------------------------
// BANQUE DE DONNÉES : Stock massif de 100 questions d'aptitude logique
// -------------------------------------------------------------------------
$banque_logique = [
    1 => [
        'question' => 'Complétez la suite numérique : 2, 4, 8, 16, ...',
        'options' => ['20' => '20', '24' => '24', '32' => '32'],
        'reponse' => '32'
    ],
    2 => [
        'question' => 'Si un avion s\'écrase exactement sur la frontière entre le Burkina Faso et le Mali, où enterre-t-on les survivants ?',
        'options' => ['burkina' => 'Au Burkina Faso', 'mali' => 'Au Mali', 'nulle_part' => 'On n\'enterre pas les survivants'],
        'reponse' => 'nulle_part'
    ],
    3 => [
        'question' => 'Certains mois ont 31 jours, d\'autres en ont 30. Combien de mois ont 28 jours ?',
        'options' => ['1' => 'Seulement 1 (Février)', '12' => 'Les 12 mois', '6' => 'Aucun'],
        'reponse' => '12'
    ],
    4 => [
        'question' => 'Complétez la suite : 1, 1, 2, 3, 5, 8, ... (Suite de Fibonacci)',
        'options' => ['10' => '10', '12' => '12', '13' => '13'],
        'reponse' => '13'
    ],
    5 => [
        'question' => 'Le père de Renee a 5 filles : Lala, Lele, Lili, Lolo. Quel est le nom de la 5ème fille ?',
        'options' => ['lulu' => 'Lulu', 'renee' => 'Renee', 'lyly' => 'Lyly'],
        'reponse' => 'renee'
    ],
    6 => [
        'question' => 'Une montre digitale affiche 11:11. Combien de temps faut-il attendre au minimum pour que tous les chiffres soient à nouveau identiques ?',
        'options' => ['1_h' => '1 heure', '1_h_11' => '1 heure et 11 minutes', '11_h_11' => '11 heures et 11 minutes'],
        'reponse' => '1_h_11'
    ],
    7 => [
        'question' => 'Si 3 chats attrapent 3 rats en 3 minutes, combien de temps faut-il à 100 chats pour attraper 100 rats ?',
        'options' => ['3' => '3 minutes', '100' => '100 minutes', '300' => '300 minutes'],
        'reponse' => '3'
    ],
    8 => [
        'question' => 'Un fermier a 17 moutons. Une maladie survient et tous meurent sauf 9. Combien de moutons vivants lui reste-t-il ?',
        'options' => ['8' => '8 moutons', '9' => '9 moutons', '17' => '17 moutons'],
        'reponse' => '9'
    ],
    9 => [
        'question' => 'Je commence par la lettre E, je finis par la lettre E, et je ne contiens pourtant qu\'une seule lettre. Qui suis-je ?',
        'options' => ['enveloppe' => 'Une Enveloppe', 'eponge' => 'Une Éponge', 'ecole' => 'Une École'],
        'reponse' => 'enveloppe'
    ],
    10 => [
        'question' => 'Un bâton et un bonbon coûtent ensemble 110 FCFA. Le bâton coûte 100 FCFA de plus que le bonbon. Combien coûte le bonbon ?',
        'options' => ['10' => '10 FCFA', '5' => '5 FCFA', '15' => '15 FCFA'],
        'reponse' => '5'
    ],
    11 => [
        'question' => 'Trouvez le nombre manquant : 3, 5, 9, 17, ...',
        'options' => ['25' => '25', '33' => '33', '35' => '35'],
        'reponse' => '33'
    ],
    12 => [
        'question' => 'Avant que le Mont Everest ne soit découvert, quel était le plus haut sommet du monde ?',
        'options' => ['kilimandjaro' => 'Le Kilimandjaro', 'everest' => 'Le Mont Everest', 'k2' => 'Le K2'],
        'reponse' => 'everest'
    ],
    13 => [
        'question' => 'Si un médecin vous donne 3 pilules et vous dit d\'en prendre une toutes les demi-heures, combien de temps durera le traitement ?',
        'options' => ['30_m' => '30 minutes', '1_h' => '1 heure', '1_h_30' => '1 heure et demi'],
        'reponse' => '1_h'
    ],
    14 => [
        'question' => 'Combien de fois peut-on soustraire le nombre 5 du nombre 25 ?',
        'options' => ['5' => '5 fois', '1' => '1 seule fois', 'infini' => 'Une infinité de fois'],
        'reponse' => '1'
    ],
    15 => [
        'question' => 'Si le frère de votre unique sœur est le père de mon fils, quel est mon lien de parenté avec vous si je suis un homme ?',
        'options' => ['pere' => 'Je suis votre père', 'frere' => 'Je suis votre frère (ou vous-même)', 'oncle' => 'Je suis votre oncle'],
        'reponse' => 'frere'
    ],
    16 => [
        'question' => 'Dans une course à pied, vous doublez le deuxième juste avant la ligne d\'arrivée. À quelle place finissez-vous ?',
        'options' => ['1' => '1er', '2' => '2ème', '3' => '3ème'],
        'reponse' => '2'
    ],
    17 => [
        'question' => 'Une brique pèse 1 kg plus le poids d\'une demi-brique. Combien pèse la brique entière ?',
        'options' => ['1.5' => '1,5 kg', '2' => '2 kg', '3' => '3 kg'],
        'reponse' => '2'
    ],
    18 => [
        'question' => 'Quelle lettre logique complète la suite : A, C, E, G, ... ?',
        'options' => ['h' => 'H', 'i' => 'I', 'j' => 'J'],
        'reponse' => 'i'
    ],
    19 => [
        'question' => 'Une boîte contient deux boîtes, qui contiennent chacune deux boîtes. Combien y a-t-il de boîtes en tout ?',
        'options' => ['5' => '5 boîtes', '6' => '6 boîtes', '7' => '7 boîtes'],
        'reponse' => '7'
    ],
    20 => [
        'question' => 'Si vous brûlez deux bougies sur cinq, combien vous en reste-t-il ?',
        'options' => ['2' => '2 bougies', '3' => '3 bougies', '5' => '5 bougies'],
        'reponse' => '5'
    ],
    21 => [
        'question' => 'Complétez l\'analogie : Le conducteur est à la voiture ce que le pilote est à ...',
        'options' => ['mer' => 'La mer', 'avion' => 'L\'avion', 'rail' => 'Le rail'],
        'reponse' => 'avion'
    ],
    22 => [
        'question' => 'Quel chiffre logique complète la série : 10, 20, 15, 30, 25, ... ?',
        'options' => ['35' => '35', '50' => '50', '40' => '40'],
        'reponse' => '50'
    ],
    23 => [
        'question' => 'Si hier était mardi, quel jour serons-nous le lendemain de demain ?',
        'options' => ['vendredi' => 'Vendredi', 'samedi' => 'Samedi', 'jeudi' => 'Jeudi'],
        'reponse' => 'vendredi'
    ],
    24 => [
        'question' => 'Plus j\'ai chaud, plus je suis frais. Qui suis-je ?',
        'options' => ['glace' => 'La glace', 'pain' => 'Le pain', 'eau' => 'L\'eau'],
        'reponse' => 'pain'
    ],
    25 => [
        'question' => 'Un nénuphar double de taille chaque jour dans un étang. Il met 30 jours à couvrir tout l\'étang. Combien de jours lui faut-il pour en couvrir la moitié ?',
        'options' => ['15' => '15 jours', '29' => '29 jours', '28' => '28 jours'],
        'reponse' => '29'
    ],
    26 => [
        'question' => 'Quel mot de 3 lettres s\'écrit avec les lettres de "RAM" mais désigne un bras en anglais ?',
        'options' => ['mar' => 'MAR', 'arm' => 'ARM', 'mra' => 'MRA'],
        'reponse' => 'arm'
    ],
    27 => [
        'question' => 'Un train électrique roule vers le Nord à 100 km/h. Le vent souffle vers l\'Ouest. De quel côté se dirige la fumée du train ?',
        'options' => ['sud' => 'Vers le Sud', 'ouest' => 'Vers l\'Ouest', 'nulle_part' => 'Il n\'y a pas de fumée'],
        'reponse' => 'nulle_part'
    ],
    28 => [
        'question' => 'Combien de carrés contient un échiquier classique de 1x1 cases ?',
        'options' => ['0' => '0', '1' => '1', '2' => '2'],
        'reponse' => '1'
    ],
    29 => [
        'question' => 'Si deux peintres peignent deux pièces en deux heures, combien de peintres faut-il pour peindre 18 pièces en 18 heures ?',
        'options' => ['2' => '2 peintres', '18' => '18 peintres', '9' => '9 peintres'],
        'reponse' => '2'
    ],
    30 => [
        'question' => 'Qu\'est-ce qui est plus grand que Dieu, plus méchant que le diable, les pauvres en ont, les riches en ont besoin et si on le mange, on meurt ?',
        'options' => ['argent' => 'L\'argent', 'rien' => 'Rien', 'amour' => 'L\'amour'],
        'reponse' => 'rien'
    ],
    31 => [
        'question' => 'Trouvez l\'intrus logique parmi ces mots : Autruche, Pingouin, Moineau, Poule.',
        'options' => ['moineau' => 'Moineau (il vole)', 'autruche' => 'Autruche', 'pingouin' => 'Pingouin'],
        'reponse' => 'moineau'
    ],
    32 => [
        'question' => 'Si vous me possédez, vous voulez me partager. Si vous me partagez, je n\'existe plus. Que suis-je ?',
        'options' => ['secret' => 'Un secret', 'tresor' => 'Un trésor', 'sourire' => 'Un sourire'],
        'reponse' => 'secret'
    ],
    33 => [
        'question' => 'Quel chiffre complète la suite suivante : 1, 3, 7, 15, 31, ... ?',
        'options' => ['45' => '45', '63' => '63', '62' => '62'],
        'reponse' => '63'
    ],
    34 => [
        'question' => 'Quelle est la moitié de 2 + 2 ?',
        'options' => ['2' => '2', '3' => '3', '1.5' => '1,5'],
        'reponse' => '3'
    ],
    35 => [
        'question' => 'La maman de Toto a trois enfants : Pip, Pop et ...',
        'options' => ['pap' => 'Pap', 'toto' => 'Toto', 'pup' => 'Pup'],
        'reponse' => 'toto'
    ],
    36 => [
        'question' => 'Si vous lancez un dé à 6 faces trois fois de suite et obtenez un 6 à chaque fois, quelle est la probabilité d\'obtenir un 6 au quatrième lancer ?',
        'options' => ['1/6' => '1/6', '1/24' => '1/24', '1/216' => '1/216'],
        'reponse' => '1/6'
    ],
    37 => [
        'question' => 'Une corde est suspendue le long d\'un navire. À marée basse, 4 nœuds sont visibles hors de l\'eau. La mer monte de 1 mètre par heure. Après 3 heures, combien de nœuds sont hors de l\'eau ?',
        'options' => ['1' => '1 nœud', '4' => '4 nœuds (le navire flotte)', '7' => '7 nœuds'],
        'reponse' => '4'
    ],
    38 => [
        'question' => 'Quel terme rompt la logique : Lundi, Mars, Mercredi, Vendredi ?',
        'options' => ['mars' => 'Mars (un mois)', 'mercredi' => 'Mercredi', 'lundi' => 'Lundi'],
        'reponse' => 'mars'
    ],
    39 => [
        'question' => 'Quelle note logique complète la suite : Do, Ré, Mi, Fa, Sol, ... ?',
        'options' => ['la' => 'La', 'si' => 'Si', 'do2' => 'Do'],
        'reponse' => 'la'
    ],
    40 => [
        'question' => 'Si un arbre double de hauteur chaque année jusqu\'à atteindre sa taille maximale à 10 ans, à quel âge avait-il atteint le quart de sa taille ?',
        'options' => ['5' => '5 ans', '8' => '8 ans', '2.5' => '2,5 ans'],
        'reponse' => '8'
    ],
    41 => [
        'question' => 'Je suis léger comme une plume, mais l\'homme le plus fort du monde ne peut pas me retenir plus de quelques minutes. Qui suis-je ?',
        'options' => ['air' => 'Le souffle / l\'air', 'eau' => 'L\'eau', 'pensee' => 'La pensée'],
        'reponse' => 'air'
    ],
    42 => [
        'question' => 'Complétez la suite graphique abstraite : 100, 95, 85, 70, ...',
        'options' => ['55' => '55', '50' => '50', '45' => '45'],
        'reponse' => '50'
    ],
    43 => [
        'question' => 'Combien de fois le chiffre 9 apparaît-il dans les nombres de 1 à 100 ?',
        'options' => ['10' => '10 fois', '19' => '19 fois', '20' => '20 fois'],
        'reponse' => '20'
    ],
    44 => [
        'question' => 'Si un poisson pèse 100 grammes plus la moitié de son propre poids, combien pèse-t-il ?',
        'options' => ['150' => '150 grammes', '200' => '200 grammes', '300' => '300 grammes'],
        'reponse' => '200'
    ],
    45 => [
        'question' => 'Quel est le résultat logique du calcul : 10 + 10 x 0 ?',
        'options' => ['0' => '0', '10' => '10', '20' => '20'],
        'reponse' => '10'
    ],
    46 => [
        'question' => 'Plus j\'ai de gardiens, moins je suis surveillé. Moins j\'ai de gardiens, plus je suis en sécurité. Que suis-je ?',
        'options' => ['secret' => 'Un secret', 'pont' => 'Un pont', 'prison' => 'Une prison'],
        'reponse' => 'secret'
    ],
    47 => [
        'question' => 'Si 5 machines produisent 5 gadgets en 5 minutes, combien de temps faut-il à 100 machines pour faire 100 gadgets ?',
        'options' => ['5' => '5 minutes', '50' => '50 minutes', '100' => '100 minutes'],
        'reponse' => '5'
    ],
    48 => [
        'question' => 'Qu\'est-ce qui monte et descend tout en restant au même endroit ?',
        'options' => ['escalier' => 'L\'escalier', 'ascenseur' => 'L\'ascenseur', 'temperature' => 'La température'],
        'reponse' => 'escalier'
    ],
    49 => [
        'question' => 'Si un dictionnaire comporte 1000 pages, quelle est la page centrale exacte ?',
        'options' => ['500' => 'Il n\'y en a pas de seule', '500_501' => 'Les pages 500 et 501', '499' => 'La page 499'],
        'reponse' => '500_501'
    ],
    50 => [
        'question' => 'Complétez la suite de lettres : O, T, T, F, F, S, S, ... (Indice : One, Two, Three...)',
        'options' => ['e' => 'E (Eight)', 'n' => 'N', 't' => 'T'],
        'reponse' => 'e'
    ],
    51 => [
        'question' => 'Un homme se tient devant un portrait et dit : "Je n\'ai pas de frère, mais le fils de cet homme est le fils de mon père". Qui est sur le portrait ?',
        'options' => ['lui' => 'Lui-même', 'son_fils' => 'Son fils', 'son_pere' => 'Son père'],
        'reponse' => 'lui'
    ],
    52 => [
        'question' => 'Combien de rainures y a-t-il sur un disque vinyle musical classique par face ?',
        'options' => ['1' => '1 seule rainure en spirale', '100' => 'Une centaine', 'infini' => 'Autant que de chansons'],
        'reponse' => '1'
    ],
    53 => [
        'question' => 'Trouvez le nombre logique : 2, 6, 12, 20, 30, ...',
        'options' => ['40' => '40', '42' => '42', '45' => '45'],
        'reponse' => '42'
    ],
    54 => [
        'question' => 'Qu\'est-ce qui possède deux aiguilles mais qui ne pique jamais ?',
        'options' => ['montre' => 'Une montre', 'sapin' => 'Un sapin', 'herisson' => 'Un hérisson'],
        'reponse' => 'montre'
    ],
    55 => [
        'question' => 'Si vous divisez 30 par 0,5 et ajoutez 10, quel nombre obtenez-vous ?',
        'options' => ['25' => '25', '70' => '70', '40' => '40'],
        'reponse' => '70'
    ],
    56 => [
        'question' => 'Deux pères et deux fils vont à la chasse. Ils attrapent trois lapins. Chacun en reçoit un entier. Comment est-ce possible ?',
        'options' => ['3_p' => 'Ils ne sont que 3 personnes (Grand-père, Père, Fils)', 'magie' => 'C\'est impossible', 'perdu' => 'Un lapin s\'est divisé'],
        'reponse' => '3_p'
    ],
    57 => [
        'question' => 'Quelle lettre de l\'alphabet suit logiquement l\'ordre suivant : U, D, T, Q, C, S, S, ... ? (Un, Deux, Trois...)',
        'options' => ['o' => 'O (Huit)', 'h' => 'H (Huit)', 'n' => 'N'],
        'reponse' => 'h'
    ],
    58 => [
        'question' => 'Qu\'est-ce qui est noir quand on l\'achète, rouge quand on l\'utilise et gris quand on le jette ?',
        'options' => ['charbon' => 'Le charbon', 'pneu' => 'Un pneu', 'papier' => 'Le papier'],
        'reponse' => 'charbon'
    ],
    59 => [
        'question' => 'Quel est le mot intrus d\'un point de vue grammatical : Engin, Radar, Sagace, Kayak ?',
        'options' => ['engin' => 'Engin (les autres sont des palindromes)', 'radar' => 'Radar', 'kayak' => 'Kayak'],
        'reponse' => 'engin'
    ],
    60 => [
        'question' => 'Si 4 personnes se serrent la main mutuellement une fois pour se saluer, combien de poignées de main sont échangées au total ?',
        'options' => ['4' => '4', '6' => '6', '8' => '8'],
        'reponse' => '6'
    ],
    61 => [
        'question' => 'Complétez logiquement la suite : 1, 4, 9, 16, 25, ...',
        'options' => ['30' => '30', '36' => '36', '49' => '49'],
        'reponse' => '36'
    ],
    62 => [
        'question' => 'Un homme noir habillé tout en noir marche sur une route noire. Les lampadaires sont éteints. Une voiture arrive phares éteints mais l\'évite. Pourquoi ?',
        'options' => ['jour' => 'Il fait plein jour', 'magie' => 'C\'est un miracle', 'entendu' => 'Il l\'a entendu crier'],
        'reponse' => 'jour'
    ],
    63 => [
        'question' => 'Je ne marche pas, je n\'ai pas d\'ailes, mais je peux me déplacer et je disparais si on me touche. Qui suis-je ?',
        'options' => ['bulle' => 'Une bulle de savon', 'nuage' => 'Un nuage', 'escargot' => 'Un escargot'],
        'reponse' => 'bulle'
    ],
    64 => [
        'question' => 'Trouvez le terme suivant : 80, 40, 20, 10, ...',
        'options' => ['5' => '5', '2.5' => '2,5', '0' => '0'],
        'reponse' => '5'
    ],
    65 => [
        'question' => 'Qu\'est-ce qui se trouve une fois dans la minute, deux fois dans le moment et jamais dans le siècle ?',
        'options' => ['m' => 'La lettre M', 'temps' => 'Le temps', 'seconde' => 'La seconde'],
        'reponse' => 'm'
    ],
    66 => [
        'question' => 'Combien d\'animaux de chaque espèce Moïse a-t-il emmené dans son arche ?',
        'options' => ['2' => '2', '0' => 'Aucun (C\'est Noé, pas Moïse)', '1' => '1'],
        'reponse' => '0'
    ],
    67 => [
        'question' => 'Si dix personnes mettent dix heures pour creuser un trou, combien de temps mettent cinq personnes pour creuser un DEMI-trou ?',
        'options' => ['5' => '5 heures', '0' => 'Un demi-trou n\'existe pas', '2.5' => '2,5 heures'],
        'reponse' => '0'
    ],
    68 => [
        'question' => 'Quelle lettre rompt la série logique : A, E, I, L, O, U ?',
        'options' => ['l' => 'L (Ce n\'est pas une voyelle)', 'i' => 'I', 'u' => 'U'],
        'reponse' => 'l'
    ],
    69 => [
        'question' => 'Trouvez le nombre suivant : 1, 8, 27, 64, ... (Nombres au cube)',
        'options' => ['100' => '100', '125' => '125', '81' => '81'],
        'reponse' => '125'
    ],
    70 => [
        'question' => 'Je cours mais je n\'ai pas de jambes. J\'ai un lit mais je ne dors jamais. Qui suis-je ?',
        'options' => ['riviere' => 'Une rivière', 'vent' => 'Le vent', 'horloge' => 'Une horloge'],
        'reponse' => 'riviere'
    ],
    71 => [
        'question' => 'Quel chiffre logique remplace le point d\'interrogation : 123, 234, 345, ?',
        'options' => ['456' => '456', '567' => '567', '444' => '444'],
        'reponse' => '456'
    ],
    72 => [
        'question' => 'Si trois personnes mangent trois gâteaux en trois jours, combien de gâteaux une personne mangera-t-elle en six jours ?',
        'options' => ['2' => '2 gâteaux', '6' => '6 gâteaux', '1' => '1 gâteau'],
        'reponse' => '2'
    ],
    73 => [
        'question' => 'Je grandis si on me donne à manger, mais je meurs si on me donne à boire. Qui suis-je ?',
        'options' => ['feu' => 'Le feu', 'plante' => 'La plante', 'enfant' => 'L\'enfant'],
        'reponse' => 'feu'
    ],
    74 => [
        'question' => 'Trouvez la logique : 7 = 42, 6 = 30, 5 = 20, 4 = ?',
        'options' => ['12' => '12 (N x (N-1))', '16' => '16', '10' => '10'],
        'reponse' => '12'
    ],
    75 => [
        'question' => 'Qu\'est-ce qui appartient à l\'utilisateur mais que les autres utilisent tout le temps ?',
        'options' => ['nom' => 'Son prénom / nom', 'telephone' => 'Son téléphone', 'argent' => 'Son argent'],
        'reponse' => 'nom'
    ],
    76 => [
        'question' => 'Un sac de ciment pèse 50 kg. Un sac de plumes pèse 50 kg. Lequel est le plus lourd ?',
        'options' => ['ciment' => 'Le sac de ciment', 'plumes' => 'Le sac de plumes', 'egal' => 'Ils ont le même poids'],
        'reponse' => 'egal'
    ],
    77 => [
        'question' => 'Complétez la suite : 10, 11, 13, 16, 20, ...',
        'options' => ['24' => '24', '25' => '25', '26' => '26'],
        'reponse' => '25'
    ],
    78 => [
        'question' => 'Si un enfant est né à New York, mais déménage à Ouagadougou à 2 ans, où ses dents ont-elles commencé à pousser ?',
        'options' => ['ny' => 'À New York', 'ouaga' => 'À Ouagadougou', 'bouche' => 'Dans sa bouche'],
        'reponse' => 'bouche'
    ],
    79 => [
        'question' => 'Quel mot complète cette suite : Note, Tarte, Étoile, Éléphant... (Indice : Dernière lettre)',
        'options' => ['table' => 'Table', 'tortue' => 'Tortue', 'travail' => 'Travail'],
        'reponse' => 'travail'
    ],
    80 => [
        'question' => 'Combien de carrés de 2x2 cases peut-on former au maximum sur une grille totale de 3x3 cases ?',
        'options' => ['2' => '2 carrés', '4' => '4 carrés', '1' => '1 carré'],
        'reponse' => '4'
    ],
    81 => [
        'question' => 'Si un père a 40 ans et son fils a 10 ans, dans combien d\'années l\'âge du père sera-t-il le double de celui de son fils ?',
        'options' => ['15' => '15 ans', '20' => '20 ans', '10' => '10 ans'],
        'reponse' => '20'
    ],
    82 => [
        'question' => 'Trouvez le nombre logique manquant : 99, 88, 77, 66, ...',
        'options' => ['55' => '55', '44' => '44', '50' => '50'],
        'reponse' => '55'
    ],
    83 => [
        'question' => 'Si un escalier mécanique descend, pouvez-vous monter plus vite en courant dessus dans le sens de la descente ?',
        'options' => ['oui' => 'Oui', 'non' => 'Non, on descend plus vite', 'immobile' => 'On reste sur place'],
        'reponse' => 'non'
    ],
    84 => [
        'question' => 'Quelle forme géométrique régulière n\'a ni début ni fin ?',
        'options' => ['carre' => 'Le carré', 'triangle' => 'Le triangle', 'cercle' => 'Le cercle'],
        'reponse' => 'cercle'
    ],
    85 => [
        'question' => 'Quel est l\'intrus : Chien, Chat, Vache, Dauphin ?',
        'options' => ['vache' => 'Vache', 'dauphin' => 'Dauphin (il vit sous l\'eau)', 'chien' => 'Chien'],
        'reponse' => 'dauphin'
    ],
    86 => [
        'question' => 'Trouvez la suite logique : 1, 3, 9, 27, ...',
        'options' => ['54' => '54', '81' => '81', '60' => '60'],
        'reponse' => '81'
    ],
    87 => [
        'question' => 'Je ne parle pas mais je réponds quand on m\'appelle. Qui suis-je ?',
        'options' => ['echo' => 'L\'écho', 'telephone' => 'Le téléphone', 'chien' => 'Le chien'],
        'reponse' => 'echo'
    ],
    88 => [
        'question' => 'Si 0 = 0, 1 = 0, 2 = 0, 8 = 2, 6 = 1, 9 = 1. Combien vaut 88 ? (Comptez les boucles des chiffres)',
        'options' => ['2' => '2', '4' => '4', '0' => '0'],
        'reponse' => '4'
    ],
    89 => [
        'question' => 'Quel nombre complète la suite : 121, 100, 81, 64, ... (Carrés par ordre décroissant)',
        'options' => ['49' => '49', '50' => '50', '36' => '36'],
        'reponse' => '49'
    ],
    90 => [
        'question' => 'Si vous êtes dans une pièce sombre avec une allumette, une lampe à huile, une bougie et un feu de bois. Qu\'allumez-vous en premier ?',
        'options' => ['bougie' => 'La bougie', 'allumette' => 'L\'allumette', 'lampe' => 'La lampe à huile'],
        'reponse' => 'allumette'
    ],
    91 => [
        'question' => 'Quel mot complète l\'analogie : Jour est à Nuit ce que Blanc est à ...',
        'options' => ['noir' => 'Noir', 'rouge' => 'Rouge', 'clair' => 'Clair'],
        'reponse' => 'noir'
    ],
    92 => [
        'question' => 'Trouvez le nombre suivant : 2, 3, 5, 7, 11, 13, ... (Nombres premiers)',
        'options' => ['15' => '15', '17' => '17', '19' => '19'],
        'reponse' => '17'
    ],
    93 => [
        'question' => 'Quelle est l\'étape manquante : Réveil, Douche, Petit-déjeuner, Domicile, ... , Travail.',
        'options' => ['sommeil' => 'Sommeil', 'transport' => 'Transport / Trajet', 'repas' => 'Repas'],
        'reponse' => 'transport'
    ],
    94 => [
        'question' => 'Si un coq pond un œuf sur le toit d\'une église, de quel côté l\'œuf va-t-il tomber ?',
        'options' => ['gauche' => 'À gauche', 'droite' => 'À droite', 'aucun' => 'Un coq ne pond pas d\'œuf'],
        'reponse' => 'aucun'
    ],
    95 => [
        'question' => 'Un conteneur plein pèse 20 tonnes. À moitié vide, il pèse 11 tonnes. Combien pèse le conteneur lorsqu\'il est totalement vide ?',
        'options' => ['1' => '1 tonne', '2' => '2 tonnes', '10' => '10 tonnes'],
        'reponse' => '2'
    ],
    96 => [
        'question' => 'Quelle lettre complète la suite logique : Z, X, V, T, ... ?',
        'options' => ['r' => 'R', 's' => 'S', 'q' => 'Q'],
        'reponse' => 'r'
    ],
    97 => [
        'question' => 'Si trois crayons coûtent 150 FCFA, combien coûtent neuf crayons ?',
        'options' => ['300' => '300 FCFA', '450' => '450 FCFA', '600' => '600 FCFA'],
        'reponse' => '450'
    ],
    98 => [
        'question' => 'Je porte des lunettes mais je ne vois absolument rien. Qui suis-je ?',
        'options' => ['nez' => 'Le nez', 'aveugle' => 'Un aveugle', 'savant' => 'Un savant'],
        'reponse' => 'nez'
    ],
    99 => [
        'question' => 'Trouvez le nombre final : 5, 15, 45, ...',
        'options' => ['90' => '90', '135' => '135', '100' => '100'],
        'reponse' => '135'
    ],
    100 => [
        'question' => 'Quelle est la couleur du cheval blanc d\'Henri IV ?',
        'options' => ['noir' => 'Noir', 'blanc' => 'Blanc', 'marron' => 'Marron'],
        'reponse' => 'blanc'
    ]
];

$total_questions = 20;
$score = null;
$message_classement = "";

// 1. GENERATION OU RECUPERATION DES QUESTIONS ALEATOIRES
if (!isset($_SESSION['logique_questions']) || isset($_GET['refresh'])) {
    // Sélectionner 20 clés aléatoires parmi les 100 questions logiques
    $cles_aleatoires = array_rand($banque_logique, $total_questions);
    shuffle($cles_aleatoires); // Mélanger l'ordre d'affichage
    
    $_SESSION['logique_questions'] = [];
    foreach ($cles_aleatoires as $cle) {
        $_SESSION['logique_questions'][$cle] = $banque_logique[$cle];
    }
}

$questions_du_test = $_SESSION['logique_questions'];

// 2. TRAITEMENT DES REPONSES APRES SOUMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $score = 0;
    
    // Parcourir les 20 questions affichées pour valider les réponses envoyées en POST
    foreach ($questions_du_test as $id_q => $donnees_q) {
        $reponse_candidat = $_POST['q_' . $id_q] ?? '';
        if ($reponse_candidat === $donnees_q['reponse']) {
            $score++;
        }
    }

    // Messages personnalisés selon la note
    if ($score === $total_questions) {
        $message_classement = "Incroyable ! 20/20. Votre esprit logique et votre vivacité d'esprit sont irréprochables !";
    } elseif ($score >= 14) {
        $message_classement = "Excellent score ! Vous avez un très bon sens de la déduction logique.";
    } elseif ($score >= 10) {
        $message_classement = "Vous atteignez la moyenne ! Bon raisonnement global, mais attention aux pièges.";
    } else {
        $message_classement = "Score faible... Entraînez-vous à analyser les énoncés avant de répondre !";
    }
    
    // Nettoyer la session pour forcer un nouveau tirage aléatoire au prochain passage
    unset($_SESSION['logique_questions']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test d'Aptitude Logique (100 Questions)</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #f0f4f8; color: #1e293b; padding: 20px; }
        .quiz-container { max-width: 750px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); position: relative; }
        h1 { color: #059669; margin-bottom: 20px; font-size: 24px; }
        
        .timer-box { position: sticky; top: 10px; float: right; background: #fee2e2; border: 2px solid #ef4444; color: #b91c1c; padding: 10px 18px; border-radius: 8px; font-weight: bold; font-size: 18px; display: flex; align-items: center; gap: 8px; z-index: 100; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        
        .question-block { margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #f1f5f9; clear: both; }
        .question-text { font-size: 16px; font-weight: 600; margin-bottom: 12px; color: #334155; line-height: 1.5; }
        .option-label { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; cursor: pointer; font-size: 15px; color: #475569; padding: 8px; border-radius: 6px; transition: background 0.2s; }
        .option-label:hover { background: #f8fafc; }
        input[type="radio"] { width: 18px; height: 18px; accent-color: #059669; }
        .btn-submit { padding: 12px 24px; background: #059669; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.2s; width: 100%; margin-top: 15px; }
        .btn-submit:hover { background: #047857; }
        .btn-back { display: inline-block; margin-top: 20px; color: #059669; text-decoration: none; font-weight: 600; }
        .btn-back:hover { text-decoration: underline; }
        .result-box { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 20px; border-radius: 8px; margin-bottom: 25px; text-align: center; }
        .result-box h2 { font-size: 22px; margin-bottom: 5px; }
    </style>
</head>
<body>

<div class="quiz-container">

    <?php if ($score === null): ?>
        <div class="timer-box" id="timer-container">
            ⏱️ Temps : <span id="countdown">05:00</span>
        </div>
    <?php endif; ?>

    <h1>🧩 Test d'Aptitude Logique (20 / 100 Questions)</h1>

    <?php if ($score !== null): ?>
        <div class="result-box">
            <h2>Votre Note : <?= $score ?> / <?= $total_questions ?></h2>
            <p><?= $message_classement ?></p>
        </div>
    <?php endif; ?>

    <form id="logicForm" action="test_aptitude_logique.php" method="POST">
        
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
            <button type="submit" class="btn-submit">Valider mes réponses logiques</button>
        <?php endif; ?>
    </form>
    <a href="dashboard.php" class="btn-back">← Retour au tableau de bord</a>
</div>

<?php if ($score === null): ?>
<script type="text/javascript">
    let tempsRestant = 5 * 60; 
    const affichageTimer = document.getElementById('countdown');
    const formulaire = document.getElementById('logicForm');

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
            alert("Le temps de 5 minutes est écoulé ! Soumission automatique.");
            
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