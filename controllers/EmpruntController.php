<?php
require_once __DIR__ . '/../models/Emprunt.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';

class EmpruntController {

    public function liste() {
        AuthHelper::requireAdmin();
        $emprunts = Emprunt::afficherListe();
        require __DIR__ . '/../views/emprunts/liste.php';
    }

    public function ajouter() {
        AuthHelper::requireAdmin();
        $erreur = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $emprunt = new Emprunt(
                trim($_POST['code_apogee']),
                trim($_POST['isbn']),
                $_POST['date_emprunt'],
                $_POST['date_retour_prevue']
            );
            $result = $emprunt->enregistrer();
            if (!$result) {
                $erreur = "Ce livre est deja emprunte. Veuillez choisir un autre livre.";
                require __DIR__ . '/../views/emprunts/ajouter.php';
                return;
            }
            header("Location: index.php?page=emprunts");
            exit;
        }
        require __DIR__ . '/../views/emprunts/ajouter.php';
    }

    public function emprunter() {
        AuthHelper::requireLogin();

        $isbn = $_GET['isbn'] ?? '';
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $emprunt = new Emprunt(
                $_SESSION['user_id'], // Code apogee de la session
                $_POST['isbn'],
                date('Y-m-d'), // Date du jour
                $_POST['date_retour_prevue']
            );
            
            if ($emprunt->enregistrer()) {
                header("Location: " . (AuthHelper::isAdmin() ? 'dashboard_admin.php' : 'dashboard_etudiant.php'));
                exit;
            } else {
                $erreur = "Erreur lors de l'emprunt. Le livre n'est peut-être plus disponible.";
            }
        }

        require __DIR__ . '/../views/emprunts/emprunter_etudiant.php';
    }
}
?>
