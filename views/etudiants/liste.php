<?php 
require_once 'views/header.php'; 
?>

<div class="page-header">
    <h1><?= $page_title ?></h1>
    <a href="index.php?page=etudiants&action=ajouter" class="btn btn-primary">➕ Ajouter un Étudiant</a>
</div>

<?php if (empty($etudiants)): ?>
    <div class="card" style="text-align: center; padding: 3rem;">
        <p style="color: var(--text-light); font-size: 1.125rem;">Aucun étudiant n'est enregistré dans la base de données.</p>
    </div>
<?php else: ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Code Apogée</th>
                    <th>Nom Complet</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($etudiants as $e): ?>
                <tr>
                    <td style="font-family: monospace; font-size: 0.875rem; color: var(--text-light);"><?= htmlspecialchars($e['code_apogee']) ?></td>
                    <td style="font-weight: 600; color: var(--secondary);">
                        <?= htmlspecialchars(($e['prenom'] ?? '') . ' ' . $e['nom']) ?>
                    </td>
                    <td><?= htmlspecialchars($e['email']) ?></td>
                    <td><?= htmlspecialchars($e['telephone'] ?? '-') ?></td>
                    <td style="text-align: right;">
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="index.php?page=etudiants&action=supprimer&code=<?= urlencode($e['code_apogee']) ?>" 
                               class="btn btn-danger" style="padding: 0.4rem 0.75rem; font-size: 0.8125rem;"
                               onclick="return confirm('Confirmez-vous la suppression de cet étudiant ?')">Supprimer</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once 'views/footer.php'; ?>
