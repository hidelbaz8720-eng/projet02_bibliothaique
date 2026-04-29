<?php
require_once __DIR__ . '/../config/database.php';

class Etudiant {
    private $code_apogee;
    private $nom;
    private $prenom;
    private $email;

    public function __construct($code_apogee, $nom, $prenom, $email) {
        $this->code_apogee = $code_apogee;
        $this->nom         = $nom;
        $this->prenom      = $prenom;
        $this->email       = $email;
    }

    public function getCodeApogee() { return $this->code_apogee; }
    public function getNom()        { return $this->nom; }
    public function getPrenom()     { return $this->prenom; }
    public function getEmail()      { return $this->email; }

    public function ajouter() {
        $pdo  = Database::getConnexion();
        $stmt = $pdo->prepare(
            "INSERT INTO etudiants (code_apogee, nom, prenom, email)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$this->code_apogee, $this->nom, $this->prenom, $this->email]);
    }

    public static function afficherListe() {
        $pdo  = Database::getConnexion();
        $stmt = $pdo->query("SELECT * FROM etudiants");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function supprimer($code_apogee) {
        $pdo = Database::getConnexion();
        $stmt = $pdo->prepare("DELETE FROM etudiants WHERE code_apogee = ?");
        return $stmt->execute([$code_apogee]);
    }
}
?>
