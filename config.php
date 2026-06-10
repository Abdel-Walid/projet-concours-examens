<?php
$host = 'localhost';
$dbname = 'concours';
$username = 'root'; 
$password = '';     

// Liste des ports MySQL les plus courants en local (3306 standard, 3308 pour Wamp)
$ports_a_tester = ['3306', '3308'];
$pdo = null;
$connexion_reussie = false;
$dernier_message_erreur = "";

foreach ($ports_a_tester as $port) {
    try {
        // On tente la connexion avec le port actuel de la boucle
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        $pdo = new PDO($dsn, $username, $password);
        
        // Si on arrive ici, la connexion a réussi !
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec("SET NAMES utf8mb4");
        
        $connexion_reussie = true;
        break; // On arrête la boucle puisqu'on est connecté
    } catch (PDOException $e) {
        // En cas d'échec, on mémorise l'erreur et on passe au port suivant
        $dernier_message_erreur = $e->getMessage();
        continue;
    }
}

// Si après avoir testé tous les ports, aucune connexion ne fonctionne
if (!$connexion_reussie) {
    die("Erreur critique de connexion à la base de données. Détails : " . $dernier_message_erreur);
}
?>