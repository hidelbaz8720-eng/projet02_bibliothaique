<?php 
$page_title = '📤 Emprunter un Livre';
require_once 'views/header.php';
?>

<div class="form-container">
    <h2>Emprunter : <?= htmlspecialchars($isbn) ?></h2>
    <p style="margin-bottom: 20px; color: var(--text-light);">Veuillez choisir une date de retour prévue.</p>

    <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= $erreur ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=emprunts&action=emprunter">
        <input type="hidden" name="isbn" value="<?= htmlspecialchars($isbn) ?>">
        
        <div class="form-group">
            <label for="date_retour_prevue">Date de Retour Prévue</label>
            <input type="date" id="date_retour_prevue" name="date_retour_prevue" 
                   min="<?= date('Y-m-d', strtotime('+1 day')) ?>" 
                   value="<?= date('Y-m-d', strtotime('+14 days')) ?>" required>
            <small style="color: var(--text-light);">La durée standard est de 14 jours.</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Confirmer l'Emprunt</button>
            <a href="index.php?page=livres&action=liste" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?php require_once 'views/footer.php'; ?>
