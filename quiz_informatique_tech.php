<?php
session_start();

// Sécurité : Vérifier si le candidat est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

// -------------------------------------------------------------------------
// BANQUE DE DONNÉES : Stock de 100 questions d'informatique et technologies
// -------------------------------------------------------------------------
$banque_informatique = [
    1 => [
        'question' => 'Que signifie l\'acronyme HTTP ?',
        'options' => ['transfer' => 'Hypertext Transfer Protocol', 'text' => 'Hypertext Technical Protocol', 'high' => 'High Technology Transfer Protocol'],
        'reponse' => 'transfer'
    ],
    2 => [
        'question' => 'En PHP, quelle fonction permet de détruire une variable ou une clé de session spécifique ?',
        'options' => ['destroy' => 'session_destroy()', 'unset' => 'unset()', 'clear' => 'clearstatcache()'],
        'reponse' => 'unset'
    ],
    3 => [
        'question' => 'Quel langage de programmation est utilisé comme base principale pour développer avec le framework Flutter ?',
        'options' => ['java' => 'Java', 'kotlin' => 'Kotlin', 'dart' => 'Dart'],
        'reponse' => 'dart'
    ],
    4 => [
        'question' => 'Dans un modèle relationnel (SQL), comment appelle-t-on la clé qui lie une table à la clé primaire d\'une autre table ?',
        'options' => ['foreign' => 'Une clé étrangère (Foreign Key)', 'unique' => 'Une clé unique (Unique Key)', 'index' => 'Un index composite'],
        'reponse' => 'foreign'
    ],
    5 => [
        'question' => 'Quelle commande Linux permet de modifier les permissions d\'accès à un fichier ou un dossier ?',
        'options' => ['chown' => 'chown', 'chmod' => 'chmod', 'chperm' => 'chperm'],
        'reponse' => 'chmod'
    ],
    6 => [
        'question' => 'Quel protocole réseau est dit "non connecté" et ne garantit pas la livraison des paquets, contrairement au TCP ?',
        'options' => ['udp' => 'UDP', 'ftp' => 'FTP', 'http' => 'HTTP'],
        'reponse' => 'udp'
    ],
    7 => [
        'question' => 'En programmation orientée objet, quel concept permet à une classe enfant de s\'approprier les propriétés et méthodes d\'une classe parent ?',
        'options' => ['encaps' => 'L\'encapsulation', 'herit' => 'L\'héritage', 'polym' => 'Le polymorphisme'],
        'reponse' => 'herit'
    ],
    8 => [
        'question' => 'Quel est le port par défaut utilisé de manière sécurisée par le protocole HTTPS ?',
        'options' => ['80' => 'Port 80', '443' => 'Port 443', '8080' => 'Port 8080'],
        'reponse' => '443'
    ],
    9 => [
        'question' => 'En Java Swing, quel composant graphique standard correspond à un bouton sur lequel l\'utilisateur peut cliquer ?',
        'options' => ['label' => 'JLabel', 'text' => 'JTextField', 'button' => 'JButton'],
        'reponse' => 'button'
    ],
    10 => [
        'question' => 'Quelle est l\'extension standard d\'un script écrit pour être exécuté dans un terminal Bash sous Linux ?',
        'options' => ['.bat' => '.bat', '.sh' => '.sh', '.py' => '.py'],
        'reponse' => '.sh'
    ],
    11 => [
        'question' => 'Dans Git, quelle commande permet de cloner un dépôt distant sur sa machine locale ?',
        'options' => ['pull' => 'git pull', 'clone' => 'git clone', 'fork' => 'git fork'],
        'reponse' => 'clone'
    ],
    12 => [
        'question' => 'Que signifie l\'acronyme CSS dans le développement d\'applications ou sites web ?',
        'options' => ['computer' => 'Computer Style Sheets', 'cascading' => 'Cascading Style Sheets', 'creative' => 'Creative Style Software'],
        'reponse' => 'cascading'
    ],
    13 => [
        'question' => 'Quelle structure conditionnelle en Python remplace l\'écriture classique "else if" des autres langages ?',
        'options' => ['elseif' => 'elseif', 'elif' => 'elif', 'elsif' => 'elsif'],
        'reponse' => 'elif'
    ],
    14 => [
        'question' => 'Dans une base de données, quel composant assure l\'unicité stricte d\'une ligne au sein d\'une table ?',
        'options' => ['primary' => 'La clé primaire (Primary Key)', 'index' => 'L\'index simple', 'null' => 'L\'attribut Not Null'],
        'reponse' => 'primary'
    ],
    15 => [
        'question' => 'Que signifie le sigle WSL dans l\'écosystème du système d\'exploitation Windows ?',
        'options' => ['system' => 'Windows System Language', 'subsystem' => 'Windows Subsystem for Linux', 'server' => 'Windows Storage Link'],
        'reponse' => 'subsystem'
    ],
    16 => [
        'question' => 'Quel mot-clé en PHP (et d\'autres langages) permet de lever manuellement une exception en cas d\'erreur de traitement ?',
        'options' => ['catch' => 'catch', 'throw' => 'throw', 'try' => 'try'],
        'reponse' => 'throw'
    ],
    17 => [
        'question' => 'Quelle balise HTML5 standard est utilisée pour afficher directement une image sur une page ?',
        'options' => ['src' => '<src>', 'picture' => '<picture>', 'img' => '<img>'],
        'reponse' => 'img'
    ],
    18 => [
        'question' => 'Quel framework PHP ultra-populaire utilise une architecture MVC et le moteur de templates nommé Blade ?',
        'options' => ['symfony' => 'Symfony', 'laravel' => 'Laravel', 'codeigniter' => 'CodeIgniter'],
        'reponse' => 'laravel'
    ],
    19 => [
        'question' => 'En JavaScript, quel opérateur permet de vérifier à la fois l\'égalité de valeur ET de type (égalité stricte) ?',
        'options' => ['eq' => '==', 'eqq' => '===', 'equal' => 'equals'],
        'reponse' => 'eqq'
    ],
    20 => [
        'question' => 'Quelle méthode de cycle de vie dans un composant Statefull en Flutter est exécutée une seule et unique fois lors de son initialisation ?',
        'options' => ['build' => 'build()', 'init' => 'initState()', 'dispose' => 'dispose()'],
        'reponse' => 'init'
    ],
    21 => [
        'question' => 'Quelle commande SQL supprime définitivement la structure complète d\'une table ainsi que toutes ses données ?',
        'options' => ['delete' => 'DELETE TABLE', 'drop' => 'DROP TABLE', 'truncate' => 'TRUNCATE TABLE'],
        'reponse' => 'drop'
    ],
    22 => [
        'question' => 'Qu\'est-ce que l\'adresse loopback par défaut (localhost) au format IPv4 informatique standard ?',
        'options' => ['1' => '192.168.1.1', '2' => '127.0.0.1', '3' => '255.255.255.0'],
        'reponse' => '2'
    ],
    23 => [
        'question' => 'Quel format de données textuel léger et lisible par l\'homme, basé sur les paires clés/valeurs, est couramment employé pour échanger avec une API ?',
        'options' => ['xml' => 'XML', 'json' => 'JSON', 'html' => 'HTML'],
        'reponse' => 'json'
    ],
    24 => [
        'question' => 'Quelle commande Linux permet d\'afficher en continu le contenu d\'un fichier journal (logs) au fur et à mesure de son écriture ?',
        'options' => ['cat' => 'cat', 'less' => 'less', 'tail' => 'tail -f'],
        'reponse' => 'tail'
    ],
    25 => [
        'question' => 'Dans quel dossier système d\'une distribution Linux comme Ubuntu se trouvent généralement les fichiers de configuration globaux ?',
        'options' => ['bin' => '/bin', 'etc' => '/etc', 'var' => '/var'],
        'reponse' => 'etc'
    ],
    26 => [
        'question' => 'Dans le protocole HTTP, à quelle catégorie générique appartiennent les codes d\'état commençant par 4 (ex: 404, 403) ?',
        'options' => ['success' => 'Succès de la requête', 'client' => 'Erreur côté client', 'server' => 'Erreur interne du serveur'],
        'reponse' => 'client'
    ],
    27 => [
        'question' => 'Quel composant d\'un ordinateur conserve temporairement les données requises par les programmes en cours d\'exécution (mémoire vive) ?',
        'options' => ['rom' => 'La mémoire ROM', 'ssd' => 'Le disque SSD', 'ram' => 'La mémoire RAM'],
        'reponse' => 'ram'
    ],
    28 => [
        'question' => 'Quel outil de conteneurisation permet d\'isoler une application et ses dépendances dans un conteneur virtuel autonome ?',
        'options' => ['docker' => 'Docker', 'git' => 'Git', 'virtualbox' => 'VirtualBox'],
        'reponse' => 'docker'
    ],
    29 => [
        'question' => 'Comment déclare-t-on une variable de type tableau indexé en PHP depuis la version 5.4 ?',
        'options' => ['var' => '$t = array()', 'square' => '$t = []', 'both' => 'Les deux syntaxes sont valides'],
        'reponse' => 'both'
    ],
    30 => [
        'question' => 'Quelle distribution Linux basée sur Debian est mondialement connue pour intégrer nativement des centaines d\'outils de tests d\'intrusion et sécurité ?',
        'options' => ['fedora' => 'Fedora', 'kali' => 'Kali Linux', 'centos' => 'CentOS'],
        'reponse' => 'kali'
    ],
    31 => [
        'question' => 'Quel serveur web open-source très performant utilise une architecture asynchrone événementielle, servant souvent de proxy inverse ?',
        'options' => ['apache' => 'Apache HTTP Server', 'nginx' => 'Nginx', 'iis' => 'IIS Microsoft'],
        'reponse' => 'nginx'
    ],
    32 => [
        'question' => 'En Python, quel symbole marque l\'ouverture d\'un bloc de code (corps d\'une fonction ou boucle) à la place des accolades ?',
        'options' => ['semi' => 'Le point-virgule (;)', 'colon' => 'Les deux-points (:)', 'arrow' => 'La flèche (->)'],
        'reponse' => 'colon'
    ],
    33 => [
        'question' => 'Quel langage de requête standardisé sert à interagir, filtrer et modifier des données stockées au sein d\'un SGBDR ?',
        'options' => ['html' => 'HTML', 'sql' => 'SQL', 'xml' => 'XML'],
        'reponse' => 'sql'
    ],
    34 => [
        'question' => 'Quel protocole applicatif réseau gère la traduction automatique de noms de domaine (ex: google.com) en adresses IP compréhensibles par les machines ?',
        'options' => ['dhcp' => 'DHCP', 'dns' => 'DNS', 'ftp' => 'FTP'],
        'reponse' => 'dns'
    ],
    35 => [
        'question' => 'Quel acronyme qualifie le processus de développement unifié associant le développement logiciel (Dev) et l\'administration système (Ops) ?',
        'options' => ['scrum' => 'Scrum', 'agile' => 'Agile', 'devops' => 'DevOps'],
        'reponse' => 'devops'
    ],
    36 => [
        'question' => 'En méthodologie Scrum, quel rôle représente la voix du client final et gère la priorisation du backlog produit ?',
        'options' => ['master' => 'Scrum Master', 'owner' => 'Product Owner', 'dev' => 'Développeur principal'],
        'reponse' => 'owner'
    ],
    37 => [
        'question' => 'Quel type de faille de sécurité web (XSS) consiste à injecter du code malveillant côté navigateur dans les pages vues par d\'autres utilisateurs ?',
        'options' => ['sql' => 'Injection SQL', 'xss' => 'Cross-Site Scripting (XSS)', 'csrf' => 'Cross-Site Request Forgery (CSRF)'],
        'reponse' => 'xss'
    ],
    38 => [
        'question' => 'Quelle fonction native de PHP permet d\'encoder de façon sécurisée (hachage) un mot de passe utilisateur avant stockage ?',
        'options' => ['md5' => 'md5()', 'hash' => 'password_hash()', 'sha' => 'sha1()'],
        'reponse' => 'hash'
    ],
    39 => [
        'question' => 'En Java, comment appelle-t-on le mécanisme automatique de gestion de la mémoire qui détruit les objets non référencés ?',
        'options' => ['collector' => 'Le Garbage Collector (GC)', 'destructor' => 'Le destructeur de classe', 'alloc' => 'L\'allocateur dynamique'],
        'reponse' => 'collector'
    ],
    40 => [
        'question' => 'Quel widget de base en Flutter permet de superposer des enfants graphiques les uns au-dessus des autres à l\'écran ?',
        'options' => ['row' => 'Row', 'column' => 'Column', 'stack' => 'Stack'],
        'reponse' => 'stack'
    ],
    41 => [
        'question' => 'Quel port réseau standard est associé à l\'accès sécurisé d\'un shell à distance via le protocole SSH ?',
        'options' => ['21' => 'Port 21', '22' => 'Port 22', '23' => 'Port 23'],
        'reponse' => '22'
    ],
    42 => [
        'question' => 'Quel protocole de couche réseau attribue de manière dynamique et automatique des configurations IP aux hôtes rejoignant un réseau local ?',
        'options' => ['dns' => 'DNS', 'dhcp' => 'DHCP', 'icmp' => 'ICMP'],
        'reponse' => 'dhcp'
    ],
    43 => [
        'question' => 'Quel est l\'équivalent de la commande Linux "ls" (lister les fichiers) dans l\'invite de commandes Windows (cmd) ?',
        'options' => ['dir' => 'dir', 'ls' => 'ls', 'list' => 'list'],
        'reponse' => 'dir'
    ],
    44 => [
        'question' => 'Quelle méthode HTTP transmet des données de formulaire de façon masquée dans le corps de la requête, idéale pour créer une ressource ?',
        'options' => ['get' => 'GET', 'post' => 'POST', 'head' => 'HEAD'],
        'reponse' => 'post'
    ],
    45 => [
        'question' => 'Dans quel langage a été initialement programmé le noyau de Linux et la majeure partie des systèmes d\'exploitation ?',
        'options' => ['c' => 'Langage C', 'cpp' => 'Langage C++', 'python' => 'Python'],
        'reponse' => 'c'
    ],
    46 => [
        'question' => 'En base de données SQL, quel mot-clé permet d\'éliminer les doublons de lignes dans le résultat d\'une requête SELECT ?',
        'options' => ['unique' => 'UNIQUE', 'distinct' => 'DISTINCT', 'group' => 'GROUP BY'],
        'reponse' => 'distinct'
    ],
    47 => [
        'question' => 'Quelle technologie de stockage sur disque informatique non mécanique s\'est imposée face aux disques durs magnétiques HDD classiques ?',
        'options' => ['ssd' => 'SSD', 'floppy' => 'Disquette', 'cdrom' => 'CD-ROM'],
        'reponse' => 'ssd'
    ],
    48 => [
        'question' => 'Quel outil de gestion des dépendances est le gestionnaire de paquets de référence pour le langage PHP ?',
        'options' => ['npm' => 'npm', 'pip' => 'pip', 'composer' => 'Composer'],
        'reponse' => 'composer'
    ],
    49 => [
        'question' => 'Dans un modèle OSI à 7 couches, à quelle couche physique ou logique se situe le protocole de routage IP ?',
        'options' => ['transport' => 'Couche Transport (4)', 'network' => 'Couche Réseau (3)', 'data' => 'Couche Liaison de données (2)'],
        'reponse' => 'network'
    ],
    50 => [
        'question' => 'Quelle méthode de tri algorithmique élémentaire consiste à comparer et échanger les éléments adjacents s\'ils sont dans le mauvais ordre ?',
        'options' => ['bubble' => 'Le tri à bulles (Bubble Sort)', 'quick' => 'Le tri rapide (QuickSort)', 'merge' => 'Le tri par fusion'],
        'reponse' => 'bubble'
    ],
    51 => [
        'question' => 'Quelle commande Bash permet de créer instantanément un nouveau dossier vide dans l\'arborescence Linux ?',
        'options' => ['touch' => 'touch', 'mkdir' => 'mkdir', 'rmdir' => 'rmdir'],
        'reponse' => 'mkdir'
    ],
    52 => [
        'question' => 'En Python, comment crée-t-on une liste de valeurs immuable (qui ne peut plus être modifiée après sa création) ?',
        'options' => ['list' => 'Une liste [ ]', 'tuple' => 'Un tuple ( )', 'dict' => 'Un dictionnaire { }'],
        'reponse' => 'tuple'
    ],
    53 => [
        'question' => 'Quel outil de développement intégré (IDE) édité par JetBrains est mondialement plébiscité pour coder spécifiquement en Java ?',
        'options' => ['vscode' => 'Visual Studio Code', 'intellij' => 'IntelliJ IDEA', 'eclipse' => 'Eclipse'],
        'reponse' => 'intellij'
    ],
    54 => [
        'question' => 'Que signifie le modèle architectural d\'API connu sous l\'acronyme REST ?',
        'options' => ['representational' => 'Representational State Transfer', 'remote' => 'Remote Error State Token', 'routing' => 'Routing Entry Standard Transfer'],
        'reponse' => 'representational'
    ],
    55 => [
        'question' => 'Quelle super-globale PHP contient toutes les variables de session actives d\'un utilisateur connecté ?',
        'options' => ['get' => '$_GET', 'post' => '$_POST', 'session' => '$_SESSION'],
        'reponse' => 'session'
    ],
    56 => [
        'question' => 'En Flutter, quel widget sert de base visuelle structurelle pour implémenter une barre d\'application supérieure, un tiroir de navigation et le corps de page ?',
        'options' => ['material' => 'MaterialApp', 'scaffold' => 'Scaffold', 'container' => 'Container'],
        'reponse' => 'scaffold'
    ],
    57 => [
        'question' => 'Quel système de gestion de bases de données relationnelles open-source est historiquement le plus couplé avec l\'écosystème PHP (stack LAMP) ?',
        'options' => ['oracle' => 'Oracle Database', 'mysql' => 'MySQL / MariaDB', 'mongodb' => 'MongoDB'],
        'reponse' => 'mysql'
    ],
    58 => [
        'question' => 'Quelle est l\'adresse IP d\'un masque de sous-réseau de classe C par défaut en notation décimale informatique ?',
        'options' => ['1' => '255.0.0.0', '2' => '255.255.0.0', '3' => '255.255.255.0'],
        'reponse' => '3'
    ],
    59 => [
        'question' => 'En programmation, quelle structure de contrôle permet de répéter l\'exécution d\'un bloc TANT QU\'UNE condition évaluée reste vraie ?',
        'options' => ['for' => 'La boucle for', 'while' => 'La boucle while', 'switch' => 'Le switch case'],
        'reponse' => 'while'
    ],
    60 => [
        'question' => 'Quel outil en ligne de commande de Git permet de figer l\'état actuel de sa zone d\'indexation locale en lui attribuant un message explicatif ?',
        'options' => ['push' => 'git push', 'commit' => 'git commit', 'add' => 'git add'],
        'reponse' => 'commit'
    ],
    61 => [
        'question' => 'En développement CSS, quelle propriété gère directement l\'espacement interne à l\'intérieur des bordures d\'un élément conteneur ?',
        'options' => ['margin' => 'margin', 'padding' => 'padding', 'border' => 'border-width'],
        'reponse' => 'padding'
    ],
    62 => [
        'question' => 'Quelle commande Linux affiche l\'identifiant de l\'utilisateur actuellement connecté dans la session du terminal ?',
        'options' => ['pwd' => 'pwd', 'whoami' => 'whoami', 'id' => 'id -g'],
        'reponse' => 'whoami'
    ],
    63 => [
        'question' => 'Quel protocole réseau sécurisé gère le transfert de fichiers chiffré au-dessus du protocole SSH ?',
        'options' => ['ftp' => 'FTP', 'sftp' => 'SFTP', 'http' => 'HTTP'],
        'reponse' => 'sftp'
    ],
    64 => [
        'question' => 'Quel mot-clé en Java ou C++ caractérise une méthode ou variable globale accessible sans nécessiter l\'instanciation préalable de la classe ?',
        'options' => ['final' => 'final', 'static' => 'static', 'public' => 'public'],
        'reponse' => 'static'
    ],
    65 => [
        'question' => 'Quel type de base de données (NoSQL) n\'exploite pas de tables relationnelles mais stocke ses données sous forme de documents JSON flexibles ?',
        'options' => ['postgres' => 'PostgreSQL', 'mongodb' => 'MongoDB', 'sqlite' => 'SQLite'],
        'reponse' => 'mongodb'
    ],
    66 => [
        'question' => 'En PHP, quel symbole précède obligatoirement le nom de toute variable déclarée au sein du code ?',
        'options' => ['at' => '@', 'hash' => '#', 'dollar' => '$'],
        'reponse' => '$'
    ],
    67 => [
        'question' => 'Dans l\'architecture MVC, quel composant reçoit les requêtes utilisateur, valide les données et orchestre les changements de modèle ?',
        'options' => ['model' => 'Le Modèle (Model)', 'view' => 'La Vue (View)', 'controller' => 'Le Contrôleur (Controller)'],
        'reponse' => 'controller'
    ],
    68 => [
        'question' => 'Quel framework UI multiplateforme, créé par Google, permet de compiler nativement vers Android, iOS, le Web et le Bureau depuis une seule base de code ?',
        'options' => ['react' => 'React Native', 'flutter' => 'Flutter', 'ionic' => 'Ionic'],
        'reponse' => 'flutter'
    ],
    69 => [
        'question' => 'Quelle commande Git permet d\'envoyer tous ses commits locaux validés vers un serveur ou dépôt de stockage distant (ex: GitHub) ?',
        'options' => ['push' => 'git push', 'pull' => 'git pull', 'fetch' => 'git fetch'],
        'reponse' => 'push'
    ],
    70 => [
        'question' => 'Quel protocole de chiffrement moderne remplace l\'ancien protocole SSL pour sécuriser les communications web ?',
        'options' => ['tls' => 'TLS', 'ssh' => 'SSH', 'wpa' => 'WPA3'],
        'reponse' => 'tls'
    ],
    71 => [
        'question' => 'Comment appelle-t-on un programme malveillant qui chiffre les données d\'une victime et exige un paiement financier pour les restituer ?',
        'options' => ['spyware' => 'Un Spyware', 'ransom' => 'Un Ransomware (Rançongiciel)', 'trojan' => 'Un Cheval de Troie'],
        'reponse' => 'ransom'
    ],
    72 => [
        'question' => 'En JavaScript, quel mot-clé moderne permet de déclarer une variable dont la portée est restreinte au bloc courant et réassignable ?',
        'options' => ['var' => 'var', 'let' => 'let', 'const' => 'const'],
        'reponse' => 'let'
    ],
    73 => [
        'question' => 'Quelle clause SQL permet de filtrer les lignes retournées par un regroupement de données effectué via GROUP BY ?',
        'options' => ['where' => 'WHERE', 'having' => 'HAVING', 'on' => 'ON'],
        'reponse' => 'having'
    ],
    74 => [
        'question' => 'Dans les méthodologies de gestion de projet agiles, de combien de semaines est généralement composée la durée d\'un Sprint ?',
        'options' => ['1_4' => 'Entre 1 et 4 semaines', '12' => '12 semaines', '6_m' => '6 mois'],
        'reponse' => '1_4'
    ],
    75 => [
        'question' => 'Quel utilitaire Linux en ligne de commande permet de tester l\'accessibilité d\'une autre machine réseau en lui envoyant des paquets ICMP Echo ?',
        'options' => ['ifconfig' => 'ifconfig', 'ping' => 'ping', 'traceroute' => 'traceroute'],
        'reponse' => 'ping'
    ],
    76 => [
        'question' => 'Quel langage de script web s\'exécute nativement du côté navigateur de l\'utilisateur pour rendre une page dynamique et interactive ?',
        'options' => ['php' => 'PHP', 'js' => 'JavaScript', 'python' => 'Python'],
        'reponse' => 'js'
    ],
    77 => [
        'question' => 'En Java, quel mot-clé applique-t-on pour indiquer qu\'une sous-classe hérite ou étend explicitement le comportement d\'une classe mère ?',
        'options' => ['implements' => 'implements', 'extends' => 'extends', 'inherits' => 'inherits'],
        'reponse' => 'extends'
    ],
    78 => [
        'question' => 'Dans l\'écosystème Flutter, quelle commande en terminal permet d\'analyser et de vérifier la bonne configuration des outils SDK et IDE installés ?',
        'options' => ['run' => 'flutter run', 'doctor' => 'flutter doctor', 'clean' => 'flutter clean'],
        'reponse' => 'doctor'
    ],
    79 => [
        'question' => 'Quelle extension de fichier correspond à une feuille de calcul Excel classique moderne ?',
        'options' => ['.docx' => '.docx', '.xlsx' => '.xlsx', '.pptx' => '.pptx'],
        'reponse' => '.xlsx'
    ],
    80 => [
        'question' => 'Quel système de fichiers par défaut moderne est utilisé par le système d\'exploitation Windows pour gérer ses partitions de stockage ?',
        'options' => ['ext4' => 'EXT4', 'fat32' => 'FAT32', 'ntfs' => 'NTFS'],
        'reponse' => 'ntfs'
    ],
    81 => [
        'question' => 'En PHP, quelle fonction intégrée permet de compter le nombre d\'éléments stockés au sein d\'une variable de type tableau ?',
        'options' => ['length' => 'length()', 'count' => 'count()', 'size' => 'sizeof()'],
        'reponse' => 'count'
    ],
    82 => [
        'question' => 'Dans une architecture réseau, quel équipement de la couche 2 du modèle OSI interconnecte les équipements d\'un même réseau local en commutant les trames ?',
        'options' => ['router' => 'Le Routeur', 'switch' => 'Le Commutateur (Switch)', 'hub' => 'Le Concentrateur (Hub)'],
        'reponse' => 'switch'
    ],
    83 => [
        'question' => 'Quel protocole de sécurité moderne et standardisé chiffre l\'accès aux réseaux locaux sans-fil Wi-Fi résidentiels et professionnels ?',
        'options' => ['wep' => 'WEP', 'wpa' => 'WPA3 / WPA2', 'https' => 'HTTPS'],
        'reponse' => 'wpa'
    ],
    84 => [
        'question' => 'Quel caractère spécial Bash sert à rediriger la sortie d\'une commande pour écraser le contenu d\'un fichier texte ?',
        'options' => ['pipe' => 'Le pipe (|)', 'gt' => 'Le chevron simple (>)', 'ggt' => 'Le chevron double (>>)'],
        'reponse' => 'gt'
    ],
    85 => [
        'question' => 'Quel acronyme informatique qualifie le composant d\'une carte graphique dédié aux calculs d\'images et rendus visuels ?',
        'options' => ['cpu' => 'CPU', 'gpu' => 'GPU', 'bios' => 'BIOS'],
        'reponse' => 'gpu'
    ],
    86 => [
        'question' => 'Dans Git, quelle commande fusionne les modifications d\'un dépôt distant directement dans la branche locale courante (télécharge et applique) ?',
        'options' => ['push' => 'git push', 'pull' => 'git pull', 'commit' => 'git commit'],
        'reponse' => 'pull'
    ],
    87 => [
        'question' => 'Dans le langage Python, quelle fonction de base permet d\'afficher une chaîne de caractères ou le contenu d\'une variable à l\'écran ?',
        'options' => ['echo' => 'echo()', 'print' => 'print()', 'system' => 'System.out.println()'],
        'reponse' => 'print'
    ],
    88 => [
        'question' => 'En modélisation de base de données relationnelle, quelle propriété (faisant partie d\'ACID) garantit qu\'une transaction s\'exécute entièrement ou pas du tout ?',
        'options' => ['atom' => 'L\'Atomicité', 'coher' => 'La Cohérence', 'isol' => 'L\'Isolation'],
        'reponse' => 'atom'
    ],
    89 => [
        'question' => 'En programmation de scripts Bash, quelle structure syntaxique ferme logiquement un bloc conditionnel ouvert par le mot-clé "if" ?',
        'options' => ['endif' => 'endif', 'fi' => 'fi', 'done' => 'done'],
        'reponse' => 'fi'
    ],
    90 => [
        'question' => 'Quel outil de terminal interactif populaire permet de cloner, compiler et d\'exécuter des projets complets Flutter en local ?',
        'options' => ['cli' => 'Flutter CLI (Ligne de commande)', 'sdk' => 'Android Studio uniquement', 'web' => 'Le navigateur uniquement'],
        'reponse' => 'cli'
    ],
    91 => [
        'question' => 'Dans le protocole de routage internet IPv6, de combien de bits est composée une adresse réseau ?',
        'options' => ['32' => '32 bits', '64' => '64 bits', '128' => '128 bits'],
        'reponse' => '128'
    ],
    92 => [
        'question' => 'Quel composant logiciel bas niveau initialisé sur la carte mère d\'un ordinateur effectue les diagnostics matériels au démarrage (POST) ?',
        'options' => ['kernel' => 'Le noyau', 'bios' => 'Le BIOS / UEFI', 'driver' => 'Le pilote graphique'],
        'reponse' => 'bios'
    ],
    93 => [
        'question' => 'Dans un dictionnaire en Python, comment accède-t-on de manière protectrice à une valeur sans planter si la clé n\'existe pas ?',
        'options' => ['get' => 'la_methode .get()', 'pop' => 'la_methode .pop()', 'index' => 'L\'indexation [ ]'],
        'reponse' => 'get'
    ],
    94 => [
        'question' => 'Quel outil ou protocole standardisé sécurise la transmission d\'e-mails entre serveurs de messagerie distants sur internet ?',
        'options' => ['smtp' => 'SMTP (avec TLS)', 'ftp' => 'FTP', 'http' => 'HTTP'],
        'reponse' => 'smtp'
    ],
    95 => [
        'question' => 'Dans les Unified Process (UP) de génie logiciel, quel diagramme représente de façon statique la structure interne globale d\'un système en montrant ses classes et liaisons ?',
        'options' => ['usecase' => 'Le diagramme de cas d\'utilisation', 'sequence' => 'Le diagramme de séquence', 'class' => 'Le diagramme de classes'],
        'reponse' => 'class'
    ],
    96 => [
        'question' => 'Quel framework CSS utilitaire en ligne permet de designer rapidement des interfaces web sur-mesure à l\'aide de classes prédéfinies comme "flex", "bg-blue-500" ?',
        'options' => ['bootstrap' => 'Bootstrap', 'tailwind' => 'Tailwind CSS', 'bulma' => 'Bulma'],
        'reponse' => 'tailwind'
    ],
    97 => [
        'question' => 'Quelle méthode HTTP est spécifiquement préconisée pour mettre à jour partiellement les données d\'une ressource existante sur une API REST ?',
        'options' => ['put' => 'PUT', 'patch' => 'PATCH', 'delete' => 'DELETE'],
        'reponse' => 'patch'
    ],
    98 => [
        'question' => 'En PHP, quel opérateur logique correspond à l\'évaluation d\'un "ET" exclusif (vrai si un seul des deux opérandes est vrai) ?',
        'options' => ['and' => '&&', 'or' => '||', 'xor' => 'xor'],
        'reponse' => 'xor'
    ],
    99 => [
        'question' => 'Quel port par défaut est associé à un serveur de base de données MySQL ou MariaDB ?',
        'options' => ['80' => '80', '3306' => '3306', '5432' => '5432'],
        'reponse' => '3306'
    ],
    100 => [
        'question' => 'Dans Git, quelle commande permet d\'annuler temporairement des modifications locales non validées pour retrouver un répertoire de travail propre sans faire de commit ?',
        'options' => ['stash' => 'git stash', 'reset' => 'git reset --hard', 'both' => 'Les deux approches sont valides'],
        'reponse' => 'both'
    ]
];

$total_questions = 20;
$score = null;
$message_classement = "";

// 1. GENERATION OU RECUPERATION DES QUESTIONS ALEATOIRES
if (!isset($_SESSION['informatique_questions']) || isset($_GET['refresh'])) {
    // Sélectionner 20 clés aléatoires parmi les 100 questions techniques
    $cles_aleatoires = array_rand($banque_informatique, $total_questions);
    shuffle($cles_aleatoires); // Mélanger l'ordre d'affichage
    
    $_SESSION['informatique_questions'] = [];
    foreach ($cles_aleatoires as $cle) {
        $_SESSION['informatique_questions'][$cle] = $banque_informatique[$cle];
    }
}

$questions_du_test = $_SESSION['informatique_questions'];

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

    // Messages personnalisés selon la note en informatique
    if ($score === $total_questions) {
        $message_classement = "Parfait ! 20/20. Vous maîtrisez parfaitement l'architecture, le code et l'administration système !";
    } elseif ($score >= 14) {
        $message_classement = "Excellent niveau technique ! Vos compétences en informatique sont très solides.";
    } elseif ($score >= 10) {
        $message_classement = "Moyenne validée ! Vous avez de bonnes bases, continuez à pratiquer.";
    } else {
        $message_classement = "Score insuffisant... Revoyez vos cours théoriques et pratiques de programmation et réseau.";
    }
    
    // Nettoyer la session pour forcer un nouveau tirage aléatoire au prochain passage
    unset($_SESSION['informatique_questions']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Informatique & Technologies (100 Questions)</title>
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
        .btn-submit { padding: 12px 24px; background: #2563eb; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.2s; width: 100%; margin-top: 15px; }
        .btn-submit:hover { background: #1d4ed8; }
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
            ⏱️ Temps : <span id="countdown">05:00</span>
        </div>
    <?php endif; ?>

    <h1>💻 Quiz : Informatique & Technologies (20 / 100 Questions)</h1>

    <?php if ($score !== null): ?>
        <div class="result-box">
            <h2>Votre Note : <?= $score ?> / <?= $total_questions ?></h2>
            <p><?= $message_classement ?></p>
        </div>
    <?php endif; ?>

    <form id="techForm" action="quiz_informatique_tech.php" method="POST">
        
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
            <button type="submit" class="btn-submit">Soumettre mes réponses techniques</button>
        <?php endif; ?>
    </form>
    <a href="dashboard.php" class="btn-back">← Retour au tableau de bord</a>
</div>

<?php if ($score === null): ?>
<script type="text/javascript">
    let tempsRestant = 5 * 60; 
    const affichageTimer = document.getElementById('countdown');
    const formulaire = document.getElementById('techForm');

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
            alert("Le temps est écoulé ! Vos réponses techniques vont être soumises automatiquement.");
            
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