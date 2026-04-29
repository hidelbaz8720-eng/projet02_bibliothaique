<?php
require_once __DIR__ . '/../models/Etudiant.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';

class EtudiantController {

    public function liste() {
        AuthHelper::requireAdmin();
        $page_title = "Gestion des Étudiants";
        $etudiants = Etudiant::afficherListe();
        require __DIR__ . '/../views/etudiants/liste.php';
    }

    public function ajouter() {
        AuthHelper::requireAdmin();
        $page_title = "Ajouter un Étudiant";
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $etudiant = new Etudiant(
                trim($_POST['code_apogee']),
                trim($_POST['nom']),
                trim($_POST['prenom']),
                trim($_POST['email'])
            );
            $etudiant->ajouter();
            header("Location: index.php?page=etudiants");
            exit;
        }
        require __DIR__ . '/../views/etudiants/ajouter.php';
    }

    public function supprimer() {
        AuthHelper::requireAdmin();
        $code = $_GET['code'] ?? null;
        if ($code) {
            Etudiant::supprimer($code);
        }
        header("Location: index.php?page=etudiants");
        exit;
    }
}
?>
