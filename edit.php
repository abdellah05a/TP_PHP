<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect('index.php?message=' . urlencode('Produit introuvable.'));
$statement = db()->prepare('SELECT id, nom, categorie, prix, stock FROM produits WHERE id = :id');
$statement->execute(['id' => $id]);
$produit = $statement->fetch();
if (!$produit) redirect('index.php?message=' . urlencode('Produit introuvable.'));

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produit = array_map('trim', ['nom' => $_POST['nom'] ?? '', 'categorie' => $_POST['categorie'] ?? '', 'prix' => $_POST['prix'] ?? '', 'stock' => $_POST['stock'] ?? '']);
    if ($produit['nom'] === '') $errors[] = 'Le nom est obligatoire.';
    if ($produit['categorie'] === '') $errors[] = 'La catégorie est obligatoire.';
    if ($produit['prix'] === '' || !is_numeric($produit['prix']) || (float) $produit['prix'] < 0) $errors[] = 'Indiquez un prix valide.';
    if (filter_var($produit['stock'], FILTER_VALIDATE_INT) === false || (int) $produit['stock'] < 0) $errors[] = 'Indiquez un stock entier positif ou nul.';
    if (!$errors) {
        $update = db()->prepare('UPDATE produits SET nom = :nom, categorie = :categorie, prix = :prix, stock = :stock WHERE id = :id');
        $update->execute([...$produit, 'id' => $id]);
        redirect('index.php?message=' . urlencode('Produit mis à jour avec succès.'));
    }
}
$pageTitle = 'Modifier un produit';
require __DIR__ . '/includes/header.php';
?>
<section class="form-heading"><p class="eyebrow">MISE À JOUR</p><h1>Modifier le produit</h1><p>Les données existantes sont préremplies. Enregistrez vos modifications.</p></section>
<?php require __DIR__ . '/includes/product-form.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
