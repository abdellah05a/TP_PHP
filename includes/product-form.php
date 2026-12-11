<?php if ($errors): ?>
    <div class="alert error"><strong>Le formulaire contient des erreurs :</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<form class="product-form" method="post" novalidate>
    <label>Nom du produit<input name="nom" maxlength="100" required value="<?= e($produit['nom']) ?>"></label>
    <label>Catégorie<input name="categorie" maxlength="100" required value="<?= e($produit['categorie']) ?>"></label>
    <label>Prix (€)<input name="prix" type="number" min="0" step="0.01" required value="<?= e((string) $produit['prix']) ?>"></label>
    <label>Quantité en stock<input name="stock" type="number" min="0" step="1" required value="<?= e((string) $produit['stock']) ?>"></label>
    <div class="form-actions"><a href="index.php">Annuler</a><button class="button" type="submit">Enregistrer</button></div>
</form>
