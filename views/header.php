<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../helpers/AuthHelper.php';

// Sécurité globale : Rediriger vers login si pas connecté
if (!AuthHelper::isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$isAdmin = AuthHelper::isAdmin();
$userName = $_SESSION['user_name'] ?? 'Utilisateur';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'BiblioThèque Pro' ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">📚</div>
                <span style="font-weight: 700; font-size: 1.1rem; letter-spacing: -0.025em;">BiblioThèque <span style="color: var(--primary);">Pro</span></span>
            </div>

            <nav class="sidebar-menu">
                <a href="<?= $isAdmin ? 'dashboard_admin.php' : 'dashboard_etudiant.php' ?>" class="<?= (!isset($_GET['page'])) ? 'active' : '' ?>">
                    📊 <span>Dashboard</span>
                </a>
                
                <a href="index.php?page=livres" class="<?= (isset($_GET['page']) && $_GET['page'] == 'livres') ? 'active' : '' ?>">
                    📖 <span><?= $isAdmin ? 'Livres' : 'Catalogue' ?></span>
                </a>

                <?php if ($isAdmin): ?>
                <a href="index.php?page=etudiants" class="<?= (isset($_GET['page']) && $_GET['page'] == 'etudiants') ? 'active' : '' ?>">
                    👥 <span>Étudiants</span>
                </a>
                <a href="index.php?page=emprunts" class="<?= (isset($_GET['page']) && $_GET['page'] == 'emprunts') ? 'active' : '' ?>">
                    📋 <span>Emprunts</span>
                </a>
                <?php endif; ?>
            </nav>

            <div style="margin-top: auto;">
                <a href="logout.php" class="btn btn-secondary" style="width: 100%; border: none; background: rgba(255,255,255,0.05); color: #cbd5e1; justify-content: flex-start; padding: 0.875rem 1rem;">
                    🚪 <span>Déconnexion</span>
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <!-- NAVBAR -->
            <nav class="navbar">
                <div style="font-weight: 600; color: var(--text-light);"><?= $page_title ?? 'Espace de Gestion' ?></div>
                <div class="user-profile">
                    <div class="user-avatar"><?= strtoupper(substr($userName, 0, 1)) ?></div>
                    <div>
                        <div style="font-weight: 600; color: var(--text); line-height: 1.2;"><?= htmlspecialchars($userName) ?></div>
                        <div style="font-size: 0.75rem; color: var(--text-light);"><?= $isAdmin ? 'Administrateur' : 'Étudiant' ?></div>
                    </div>
                </div>
            </nav>

            <!-- PAGE CONTENT -->
            <div class="page-content">
