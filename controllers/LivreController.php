<?php
require_once __DIR__ . '/../models/Livre.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';

class LivreController {

    public function liste() {
        AuthHelper::requireLogin();
        $livres = Livre::afficherListe();
        $page_title = AuthHelper::isAdmin() ? "Gestion du Catalogue" : "Catalogue des Livres";
        require __DIR__ . '/../views/livres/liste.php';
    }

    public function ajouter() {
        AuthHelper::requireAdmin();
        $page_title = "Ajouter un nouveau livre";
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $livre = new Livre(
                trim($_POST['isbn']),
                trim($_POST['titre']),
                trim($_POST['auteur']),
                (int)$_POST['annee'],
                trim($_POST['categorie'])
            );
            $livre->ajouter();
            header("Location: index.php?page=livres");
            exit;
        }
        require __DIR__ . '/../views/livres/ajouter.php';
    }

    public function supprimer() {
        AuthHelper::requireAdmin();
        Livre::supprimer($_GET['isbn']);
        header("Location: index.php?page=livres");
        exit;
    }
}
?>
