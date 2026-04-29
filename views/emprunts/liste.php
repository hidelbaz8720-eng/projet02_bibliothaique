<?php 
$page_title = '📋 Gestion des Emprunts';
require_once 'views/header.php';
?>

<div class="page-header">
    <h1>Gestion des Emprunts</h1>
    <a href="index.php?page=emprunts&action=ajouter" class="btn btn-primary">➕ Créer un Emprunt</a>
</div>

<?php if (empty($emprunts)): ?>
    <div style="padding: 40px; text-align: center; background: white; border-radius: 12px; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
        <p style="color: var(--text-light); font-size: 1.1rem;">Aucun emprunt enregistré</p>
    </div>
<?php else: ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Étudiant</th>
                    <th>Livre (ISBN)</th>
                    <th>Date d'Emprunt</th>
                    <th>Date de Retour Prévue</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emprunts as $e): ?>
                    <?php 
                        $date_retour = new DateTime($e['date_retour_prevue']);
                        $aujourd_hui = new DateTime();
                        $en_retard = $aujourd_hui > $date_retour && is_null($e['date_retour']);
                    ?>
                    <tr>
                        <td><code style="background: #f1f5f9; padding: 4px 8px; border-radius: 4px;"><?= htmlspecialchars($e['id_emprunt'] ?? 'N/A') ?></code></td>
                        <td><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?><br><small style="color: var(--text-light);"><?= htmlspecialchars($e['code_apogee']) ?></small></td>
                        <td><?= htmlspecialchars($e['titre']) ?><br><small style="color: var(--text-light);">ISBN: <?= htmlspecialchars($e['isbn']) ?></small></td>
                        <td><?= date('d/m/Y', strtotime($e['date_emprunt'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($e['date_retour_prevue'])) ?></td>
                        <td>
                            <?php if (isset($e['date_retour']) && !is_null($e['date_retour'])): ?>
                                <span class="badge badge-success">✓ Retourné</span>
                            <?php elseif ($en_retard): ?>
                                <span class="badge badge-danger">⚠️ En Retard</span>
                            <?php else: ?>
                                <span class="badge badge-warning">📤 En Cours</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once 'views/footer.php'; ?>

