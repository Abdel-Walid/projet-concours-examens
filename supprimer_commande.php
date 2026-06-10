<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'supprimer') {
    $id = intval($_POST['id'] ?? 0);

    if ($id > 0) {
        $bdd = null;
        // --- Tentative de connexion automatique (Port 3306 puis 3308) ---
        try {
            $bdd = new PDO('mysql:host=localhost;dbname=concours;charset=utf8', 'root', '');
            $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            try {
                $bdd = new PDO('mysql:host=localhost;port=3308;dbname=concours;charset=utf8', 'root', '');
                $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e2) {
                die("Erreur de connexion : " . $e2->getMessage());
            }
        }

        if ($bdd !== null) {
            try {
                $requete = $bdd->prepare("DELETE FROM commandes WHERE id = :id");
                $requete->execute(['id' => $id]);
                
                $_SESSION['message_succes'] = "🗑️ La commande #" . $id . " a été supprimée avec succès.";
            } catch (PDOException $e) {
                $_SESSION['message_erreur'] = "Erreur lors de la suppression : " . $e->getMessage();
            }
        }
    }
}

// Redirection instantanée vers la liste
header("Location: liste_commande.php");
exit();