<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si déjà connecté, rediriger vers le dashboard
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['user_role'];
    header("Location: " . ($role === 'admin' ? 'dashboard_admin.php' : 'dashboard_etudiant.php'));
    exit();
}

// Inclure la connexion à la base de données
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = $_POST['role'] ?? 'etudiant';

    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs';
    } else {
        try {
            $db = Database::getConnexion();
            
            if ($role === 'admin') {
                // Vérifier dans la table administrateurs
                $stmt = $db->prepare("SELECT id, nom, email, mot_de_passe, actif FROM administrateurs WHERE email = ? AND actif = 1");
                $stmt->execute([$email]);
                $admin = $stmt->fetch();

                if ($admin) {
                    if (password_verify($password, $admin['mot_de_passe'])) {
                        // Connexion admin réussie
                        $_SESSION['user_id'] = $admin['id'];
                        $_SESSION['user_name'] = $admin['nom'];
                        $_SESSION['user_email'] = $admin['email'];
                        $_SESSION['user_role'] = 'admin';
                        $_SESSION['login_time'] = date('Y-m-d H:i:s');
                        
                        header('Location: dashboard_admin.php');
                        exit();
                    } else {
                        $error = ' Mot de passe incorrect (Administrateur)';
                    }
                } else {
                    $error = ' Administrateur non trouvé avec cet email';
                }
            } else {
                // Vérifier dans la table etudiants
                $stmt = $db->prepare("SELECT code_apogee, nom, prenom, email, mot_de_passe, actif FROM etudiants WHERE email = ? AND actif = 1");
                $stmt->execute([$email]);
                $etudiant = $stmt->fetch();

                if ($etudiant) {
                    // Pour les étudiants, on accepte le Code Apogée OU le mot de passe s'il est défini
                    $is_apogee = ($password === $etudiant['code_apogee']);
                    $is_password = (!empty($etudiant['mot_de_passe']) && password_verify($password, $etudiant['mot_de_passe']));

                    if ($is_apogee || $is_password) {
                        // Connexion étudiant réussie
                        $_SESSION['user_id'] = $etudiant['code_apogee'];
                        $_SESSION['user_name'] = $etudiant['nom'] . ' ' . $etudiant['prenom'];
                        $_SESSION['user_email'] = $etudiant['email'];
                        $_SESSION['user_role'] = 'etudiant';
                        $_SESSION['login_time'] = date('Y-m-d H:i:s');
                        
                        header('Location: dashboard_etudiant.php');
                        exit();
                    } else {
                        $error = '❌ Code Apogée ou mot de passe incorrect';
                    }
                } else {
                    $error = '❌ Étudiant non trouvé avec cet email';
                }
            }
        } catch (Exception $e) {
            $error = '⚠️ Erreur de connexion: ' . $e->getMessage();
            error_log("Erreur login: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | BiblioThèque Pro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <!-- Côté gauche : Image/Message -->
        <div class="login-left">
            <div class="login-left-content">
                <h1>Maîtrisez votre Savoir.</h1>
                <p style="font-size: 1.2rem; opacity: 0.8; margin-bottom: 2rem;">
                    Accédez à des milliers d'ouvrages et gérez votre parcours académique en un clic.
                </p>
                <ul class="features">
                    <li>Catalogue numérique interactif</li>
                    <li>Gestion simplifiée des emprunts</li>
                    <li>Espace étudiant personnalisé</li>
                </ul>
            </div>
        </div>

        <!-- Côté droit : Formulaire -->
        <div class="login-right">
            <div class="login-form">
                <h2>Bienvenue</h2>
                <p class="subtitle">Connectez-vous pour accéder à votre espace.</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger" style="margin-bottom: 20px; padding: 12px; border-radius: 8px; background: #fee2e2; color: #991b1b; font-size: 0.9rem;">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="role">Vous êtes :</label>
                        <select id="role" name="role" required>
                            <option value="etudiant">Étudiant</option>
                            <option value="admin">Administrateur</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="email">Email professionnel</label>
                        <input type="email" id="email" name="email" placeholder="nom@exemple.com" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                        Se connecter
                    </button>

                    <div id="test-accounts" style="margin-top: 2.5rem; padding: 1.5rem; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                        <p style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; margin-bottom: 1rem;">
                            Comptes de Test
                        </p>
                        <div style="display: grid; gap: 1rem; font-size: 0.85rem;">
                            <div>
                                <strong style="color: #4f46e5;">Admin:</strong><br>
                                <code style="color: #1e293b;">admin.pro@bibliotheque.ma / pro2026</code>
                            </div>
                            <div>
                                <strong style="color: #4f46e5;">Étudiant:</strong><br>
                                <code style="color: #1e293b;">yassine.benali@univ.ma / 12345678</code>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('role').addEventListener('change', function() {
            const passwordLabel = document.querySelector('label[for="password"]');
            const passwordInput = document.getElementById('password');
            
            if (this.value === 'etudiant') {
                passwordLabel.textContent = 'Code Apogée';
                passwordInput.placeholder = 'Votre code (ex: 12345678)';
            } else {
                passwordLabel.textContent = 'Mot de passe';
                passwordInput.placeholder = '••••••••';
            }
        });

        // Trigger au chargement
        document.getElementById('role').dispatchEvent(new Event('change'));
    </script>
</body>
</html>
