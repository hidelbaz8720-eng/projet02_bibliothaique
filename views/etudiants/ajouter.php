<?php 
require_once 'views/header.php'; 
?>

<div class="page-header">
    <h1><?= $page_title ?></h1>
    <a href="index.php?page=etudiants" class="btn btn-secondary">← Retour à la liste</a>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form method="POST" action="index.php?page=etudiants&action=ajouter" style="display: grid; gap: 1.5rem;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="code_apogee" style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.875rem;">Code Apogée <span style="color: var(--danger);">*</span></label>
                <input type="text" id="code_apogee" name="code_apogee" required placeholder="ex: 12345678" 
                       style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9375rem;">
            </div>
            <div class="form-group">
                <label for="nom" style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.875rem;">Nom <span style="color: var(--danger);">*</span></label>
                <input type="text" id="nom" name="nom" required placeholder="ex: Benali"
                       style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9375rem;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="prenom" style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.875rem;">Prénom <span style="color: var(--danger);">*</span></label>
                <input type="text" id="prenom" name="prenom" required placeholder="ex: Yassine"
                       style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9375rem;">
            </div>
            <div class="form-group">
                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.875rem;">Email Professionnel <span style="color: var(--danger);">*</span></label>
                <input type="email" id="email" name="email" required placeholder="ex: y.benali@univ.ma"
                       style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9375rem;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="telephone" style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.875rem;">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" placeholder="ex: +212 6XX XXX XXX"
                       style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9375rem;">
            </div>
            <div class="form-group">
                <label for="adresse" style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.875rem;">Adresse</label>
                <input type="text" id="adresse" name="adresse" placeholder="ex: Quartier des Facultés"
                       style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9375rem;">
            </div>
        </div>

        <div style="margin-top: 1rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem;">
                ✅ Enregistrer l'Étudiant
            </button>
        </div>
    </form>
</div>

<?php require_once 'views/footer.php'; ?>
