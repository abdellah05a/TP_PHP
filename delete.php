<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $statement = db()->prepare('DELETE FROM produits WHERE id = :id');
    $statement->execute(['id' => $id]);
}
redirect('index.php?message=' . urlencode('Produit supprimé avec succès.'));
