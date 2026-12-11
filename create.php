<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$produit = ['nom' => '', 'categorie' => '', 'prix' => '', 'stock' => '0'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produit = array_map('trim', [
        'nom' => $_POST['nom'] ?? '', 'categorie' => $_POST['categorie'] ?? '',
        'prix' => $_POST['prix'] ?? '', 'stock' => $_POST['stock'] ?? '',
    ]);
    if ($produit['nom'] === '') $errors[] = 'Le nom est obligatoire.';
    if ($produit['categorie'] === '') $errors[] = 'La catégorie est obligatoire.';
    if ($produit['prix'] === '' || !is_numeric($produit['prix']) || (float) $produit['prix'] < 0) $errors[] = 'Indiquez un prix valide.';
    if (filter_var($produit['stock'], FILTER_VALIDATE_INT) === false || (int) $produit['stock'] < 0) $errors[] = 'Indiquez un stock entier positif ou nul.';
    if (!$errors) {
        $statement = db()->prepare('INSERT INTO produits (nom, categorie, prix, stock) VALUES (:nom, :categorie, :prix, :stock)');
        $statement->execute($produit);
        redirect('index.php?message=' . urlencode('Produit ajouté avec succès.'));
    }
}
$pageTitle = 'Ajouter un produit';
require __DIR__ . '/includes/header.php';
?>
<section class="form-heading"><p class="eyebrow">NOUVEL ARTICLE</p><h1>Ajouter un produit</h1><p>Renseignez les informations de l’article à ajouter à l’inventaire.</p></section>
<?php require __DIR__ . '/includes/product-form.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
