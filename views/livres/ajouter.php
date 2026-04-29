<?php 
$page_title = '📖 Ajouter un Livre';
require_once 'views/header.php';
?>

<div class="page-header">
    <h1>Ajouter un Nouveau Livre</h1>
</div>

<div class="form-container">
    <form method="POST" action="index.php?page=livres&action=ajouter">
        <div class="form-row">
            <div class="form-group">
                <label for="isbn">ISBN *</label>
                <input type="text" id="isbn" name="isbn" required placeholder="ex: 978-2-07-036024-5">
            </div>
            <div class="form-group">
                <label for="titre">Titre *</label>
                <input type="text" id="titre" name="titre" required placeholder="ex: Le Petit Prince">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="auteur">Auteur *</label>
                <input type="text" id="auteur" name="auteur" required placeholder="ex: Antoine de Saint-Exupéry">
            </div>
            <div class="form-group">
                <label for="annee">Année de Publication *</label>
                <input type="number" id="annee" name="annee" required min="1000" max="2099" placeholder="ex: 2020">
            </div>
        </div>

        <div class="form-row full">
            <div class="form-group">
                <label for="categorie">Catégorie *</label>
                <input type="text" id="categorie" name="categorie" required placeholder="ex: Roman, Informatique, Sciences...">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">✅ Ajouter le Livre</button>
            <a href="index.php?page=livres&action=liste" class="btn btn-secondary">← Retour à la liste</a>
        </div>
    </form>
</div>

<?php require_once 'views/footer.php'; ?>

