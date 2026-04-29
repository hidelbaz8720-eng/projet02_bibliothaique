<?php
require_once __DIR__ . '/../config/database.php';

class Livre {
    private $isbn;
    private $titre;
    private $auteur;
    private $annee;
    private $categorie;
    private $disponible;

    public function __construct($isbn, $titre, $auteur, $annee, $categorie, $disponible = 1) {
        $this->isbn      = $isbn;
        $this->titre     = $titre;
        $this->auteur    = $auteur;
        $this->annee     = $annee;
        $this->categorie = $categorie;
        $this->disponible = $disponible;
    }

    public function getIsbn()      { return $this->isbn; }
    public function getTitre()     { return $this->titre; }
    public function getAuteur()    { return $this->auteur; }
    public function getAnnee()     { return $this->annee; }
    public function getCategorie() { return $this->categorie; }
    public function isDisponible() { return $this->disponible; }

    public function ajouter() {
        $pdo  = Database::getConnexion();
        $stmt = $pdo->prepare(
            "INSERT INTO livres (isbn, titre, auteur, annee, categorie, disponible)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $this->isbn, $this->titre, $this->auteur,
            $this->annee, $this->categorie, $this->disponible
        ]);
    }

    public static function supprimer($isbn) {
        $pdo  = Database::getConnexion();
        $stmt = $pdo->prepare("DELETE FROM livres WHERE isbn = ?");
        $stmt->execute([$isbn]);
    }

    public static function afficherListe() {
        $pdo  = Database::getConnexion();
        $stmt = $pdo->query("SELECT * FROM livres");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function estDisponible($isbn) {
        $pdo  = Database::getConnexion();
        $stmt = $pdo->prepare("SELECT disponible FROM livres WHERE isbn = ?");
        $stmt->execute([$isbn]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row && $row['disponible'] == 1;
    }
}
?>
