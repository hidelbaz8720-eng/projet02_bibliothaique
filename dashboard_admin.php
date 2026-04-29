<?php
require_once 'helpers/AuthHelper.php';
AuthHelper::requireAdmin();

require_once 'config/database.php';

try {
    $db = Database::getConnexion();
    
    // Statistiques
    $stats_livres = $db->query("SELECT COUNT(*) FROM livres")->fetchColumn();
    $stats_etudiants = $db->query("SELECT COUNT(*) FROM etudiants WHERE actif = 1")->fetchColumn();
    $stats_emprunts_actifs = $db->query("SELECT COUNT(*) FROM emprunts WHERE date_retour IS NULL")->fetchColumn();
    
    // Emprunts récents
    $emprunts_recents = $db->query("
        SELECT e.*, l.titre, et.nom, et.prenom
        FROM emprunts e 
        JOIN livres l ON e.isbn = l.isbn 
        JOIN etudiants et ON e.code_apogee = et.code_apogee 
        ORDER BY e.date_emprunt DESC LIMIT 5
    ")->fetchAll();
    
} catch (Exception $e) {
    die("Erreur base de données : " . $e->getMessage());
}

$page_title = "Tableau de Bord Administrateur";
require_once 'views/header.php';
?>

<div class="page-header">
    <h1>Bienvenue, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h1>
    <div class="actions">
        <a href="index.php?page=emprunts&action=ajouter" class="btn btn-primary">➕ Nouvel Emprunt</a>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-header">
            <div>
                <p class="card-label" style="color: var(--text-light); font-size: 0.875rem; font-weight: 500;">Total des Livres</p>
                <h3 class="card-stat" style="font-size: 1.875rem; font-weight: 700; margin-top: 0.5rem;"><?= $stats_livres ?></h3>
            </div>
            <div class="card-icon" style="background: #e0e7ff; color: #4f46e5; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">📖</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <p class="card-label" style="color: var(--text-light); font-size: 0.875rem; font-weight: 500;">Étudiants Actifs</p>
                <h3 class="card-stat" style="font-size: 1.875rem; font-weight: 700; margin-top: 0.5rem;"><?= $stats_etudiants ?></h3>
            </div>
            <div class="card-icon" style="background: #dcfce7; color: #10b981; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">👥</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <p class="card-label" style="color: var(--text-light); font-size: 0.875rem; font-weight: 500;">Emprunts en cours</p>
                <h3 class="card-stat" style="font-size: 1.875rem; font-weight: 700; margin-top: 0.5rem;"><?= $stats_emprunts_actifs ?></h3>
            </div>
            <div class="card-icon" style="background: #fef3c7; color: #f59e0b; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">📤</div>
        </div>
    </div>
</div>

<div class="card" style="margin-top: 2rem;">
    <div class="card-header" style="margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.25rem; font-weight: 700;">📋 Emprunts Récents</h2>
        <a href="index.php?page=emprunts" class="btn btn-secondary">Voir tout</a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Livre</th>
                    <th>Étudiant</th>
                    <th>Retour Prévu</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($emprunts_recents)): ?>
                    <tr><td colspan="5" style="text-align: center; color: var(--text-light);">Aucun emprunt récent.</td></tr>
                <?php else: ?>
                    <?php foreach ($emprunts_recents as $e): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($e['date_emprunt'])) ?></td>
                        <td style="font-weight: 600;"><?= htmlspecialchars($e['titre']) ?></td>
                        <td><?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($e['date_retour_prevue'])) ?></td>
                        <td><span class="badge badge-warning">En cours</span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'views/footer.php'; ?>
