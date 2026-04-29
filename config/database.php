<?php
class Database {
    private static $pdo = null;

    public static function getConnexion() {
        if (self::$pdo === null) {
            try {
                // Paramètres de connexion
                $user = 'root';
                $password = 'root';
                $db = 'bibliotheque';
                $host = '127.0.0.1';
                $port = 3307;
                $charset = 'utf8mb4';
                
                // DSN pour la connexion
                $dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";
                
                // Options PDO pour plus de robustesse
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                
                // Création de la connexion
                self::$pdo = new PDO($dsn, $user, $password, $options);
                
                // Test de connexion
                self::$pdo->query("SELECT 1");
                
                error_log("Connexion réussie à la base de données '{$db}' sur {$host}:{$port}");
                
            } catch (PDOException $e) {
                error_log("Erreur PDO : " . $e->getMessage());
                die(" Erreur de connexion à la base de données : " . htmlspecialchars($e->getMessage()));
            } catch (Exception $e) {
                error_log("Erreur générale : " . $e->getMessage());
                die("Erreur système : " . htmlspecialchars($e->getMessage()));
            }
        }
        return self::$pdo;
    }
    
    /**
     * Fonction pour tester la connexion
     */
    public static function testConnexion() {
        try {
            $pdo = self::getConnexion();
            $result = $pdo->query("SELECT 1 AS test")->fetch();
            return $result['test'] === '1';
        } catch (Exception $e) {
            return false;
        }
    }
}
?>
