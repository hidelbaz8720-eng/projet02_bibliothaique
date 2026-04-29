<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Livre.php';

class Emprunt {
    private $code_apogee;
    private $isbn;
    private $date_emprunt;
    private $date_retour_prevue;

    public function __construct($code_apogee, $isbn, $date_emprunt, $date_retour_prevue) {
        $this->code_apogee        = $code_apogee;
        $this->isbn               = $isbn;
        $this->date_emprunt       = $date_emprunt;
        $this->date_retour_prevue = $date_retour_prevue;
    }

    public function enregistrer() {
        $pdo = Database::getConnexion();

        if (!Livre::estDisponible($this->isbn)) {
            return false;
        }

        $stmt = $pdo->prepare(
            "INSERT INTO emprunts (code_apogee, isbn, date_emprunt, date_retour_prevue)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $this->code_apogee, $this->isbn,
            $this->date_emprunt, $this->date_retour_prevue
        ]);

        // Marquer le livre comme non disponible
        $pdo->prepare("UPDATE livres SET disponible = 0 WHERE isbn = ?")
            ->execute([$this->isbn]);

        return true;
    }

    public static function afficherListe() {
        $pdo  = Database::getConnexion();
        $stmt = $pdo->query("
            SELECT e.*, l.titre, et.nom, et.prenom
            FROM emprunts e
            JOIN livres    l  ON e.isbn        = l.isbn
            JOIN etudiants et ON e.code_apogee = et.code_apogee
            ORDER BY e.date_emprunt DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
