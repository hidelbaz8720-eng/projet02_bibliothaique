<?php 
$page_title = '📋 Créer un Emprunt';
require_once 'views/header.php';
?>

<div class="page-header">
    <h1>Créer un Nouvel Emprunt</h1>
</div>

<div class="form-container">
    <?php if (!empty($erreur)): ?>
        <div class="alert alert-danger">
            <span>⚠️</span>
            <span><?= htmlspecialchars($erreur) ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=emprunts&action=ajouter">
        <div class="form-row full">
            <div class="form-group">
                <label for="code_apogee">Code Apogée de l'Étudiant *</label>
                <input type="text" id="code_apogee" name="code_apogee" required placeholder="ex: 12345678">
            </div>
        </div>

        <div class="form-row full">
            <div class="form-group">
                <label for="isbn">ISBN du Livre *</label>
                <input type="text" id="isbn" name="isbn" required placeholder="ex: 978-2-07-036024-5">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="date_emprunt">Date d'Emprunt *</label>
                <input type="date" id="date_emprunt" name="date_emprunt" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <label for="date_retour_prevue">Date de Retour Prévue *</label>
                <input type="date" id="date_retour_prevue" name="date_retour_prevue" required value="<?= date('Y-m-d', strtotime('+30 days')) ?>">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">✅ Enregistrer l'Emprunt</button>
            <a href="index.php?page=emprunts&action=liste" class="btn btn-secondary">← Retour à la liste</a>
        </div>
    </form>
</div>

<?php require_once 'views/footer.php'; ?>

