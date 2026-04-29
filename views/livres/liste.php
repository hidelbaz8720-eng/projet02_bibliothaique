<?php 
require_once 'views/header.php'; 
?>

<div class="page-header">
    <h1><?= $page_title ?></h1>
    <?php if (AuthHelper::isAdmin()): ?>
        <a href="index.php?page=livres&action=ajouter" class="btn btn-primary">➕ Ajouter un Livre</a>
    <?php endif; ?>
</div>

<?php if (empty($livres)): ?>
    <div class="card" style="text-align: center; padding: 3rem;">
        <p style="color: var(--text-light); font-size: 1.125rem;">Aucun livre n'est disponible dans le catalogue pour le moment.</p>
    </div>
<?php else: ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ISBN</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Année</th>
                    <th>Disponibilité</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $l): ?>
                <tr>
                    <td style="font-family: monospace; font-size: 0.875rem; color: var(--text-light);"><?= htmlspecialchars($l['isbn']) ?></td>
                    <td style="font-weight: 600; color: var(--secondary);"><?= htmlspecialchars($l['titre']) ?></td>
                    <td><?= htmlspecialchars($l['auteur']) ?></td>
                    <td><?= htmlspecialchars($l['annee']) ?></td>
                    <td>
                        <?php if ($l['disponible']): ?>
                            <span class="badge badge-success">Disponible</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Emprunté</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: right;">
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <?php if (AuthHelper::isAdmin()): ?>
                                <a href="index.php?page=livres&action=supprimer&isbn=<?= urlencode($l['isbn']) ?>" 
                                   class="btn btn-danger" style="padding: 0.4rem 0.75rem; font-size: 0.8125rem;"
                                   onclick="return confirm('Confirmez-vous la suppression de ce livre ?')">Supprimer</a>
                            <?php elseif ($l['disponible']): ?>
                                <a href="index.php?page=emprunts&action=emprunter&isbn=<?= urlencode($l['isbn']) ?>" 
                                   class="btn btn-success" style="padding: 0.4rem 0.75rem; font-size: 0.8125rem;">Emprunter</a>
                            <?php else: ?>
                                <span style="font-size: 0.8125rem; color: var(--text-light); font-style: italic;">Indisponible</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once 'views/footer.php'; ?>
