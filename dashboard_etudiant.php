<?php
require_once 'helpers/AuthHelper.php';
AuthHelper::init();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header('Location: login.php');
    exit();
}

require_once 'config/database.php';

try {
    $db = Database::getConnexion();
    $code_apogee = $_SESSION['user_id'];
    
    // Ses emprunts en cours
    $emprunts = $db->prepare("
        SELECT e.*, l.titre, l.auteur 
        FROM emprunts e 
        JOIN livres l ON e.isbn = l.isbn 
        WHERE e.code_apogee = ? AND e.date_retour IS NULL
    ");
    $emprunts->execute([$code_apogee]);
    $mes_emprunts = $emprunts->fetchAll();
    
    // Historique
    $historique = $db->prepare("
        SELECT e.*, l.titre 
        FROM emprunts e 
        JOIN livres l ON e.isbn = l.isbn 
        WHERE e.code_apogee = ? AND e.date_retour IS NOT NULL 
        ORDER BY e.date_retour DESC LIMIT 5
    ");
    $historique->execute([$code_apogee]);
    $mon_historique = $historique->fetchAll();

} catch (Exception $e) {
    die("Erreur base de données : " . $e->getMessage());
}

$page_title = "Mon Espace Étudiant";
require_once 'views/header.php';
?>

<div class="page-header">
    <h1>Bonjour, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h1>
    <a href="index.php?page=livres&action=liste" class="btn btn-primary">📖 Parcourir le Catalogue</a>
</div>

<div class="dashboard-grid">
    <div class="card" style="grid-column: span 2;">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.25rem; font-weight: 700;">📚 Mes Emprunts en Cours</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Date Emprunt</th>
                        <th>Date Retour Prévue</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mes_emprunts)): ?>
                        <tr><td colspan="4" style="text-align: center; color: var(--text-light); padding: 2.5rem;">Vous n'avez aucun emprunt en cours.</td></tr>
                    <?php else: ?>
                        <?php foreach ($mes_emprunts as $e): ?>
                        <tr>
                            <td style="font-weight: 600;"><?= htmlspecialchars($e['titre']) ?></td>
                            <td><?= date('d/m/Y', strtotime($e['date_emprunt'])) ?></td>
                            <td>
                                <span style="color: <?= (strtotime($e['date_retour_prevue']) < time()) ? 'var(--danger)' : 'inherit' ?>;">
                                    <?= date('d/m/Y', strtotime($e['date_retour_prevue'])) ?>
                                </span>
                            </td>
                            <td><span class="badge badge-warning">En cours</span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.25rem; font-weight: 700;">⏳ Historique Récent</h2>
        <?php if (empty($mon_historique)): ?>
            <p style="color: var(--text-light); text-align: center; padding: 1.5rem;">Aucun historique disponible.</p>
        <?php else: ?>
            <ul style="list-style: none;">
                <?php foreach ($mon_historique as $h): ?>
                <li style="padding: 1rem 0; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-weight: 600; font-size: 0.9375rem;"><?= htmlspecialchars($h['titre']) ?></div>
                        <div style="font-size: 0.8125rem; color: var(--text-light);">Retourné le <?= date('d/m/Y', strtotime($h['date_retour'])) ?></div>
                    </div>
                    <span class="badge badge-success" style="padding: 0.25rem 0.5rem;">✓</span>
                </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'views/footer.php'; ?>
