<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';
$pageTitle = $pageTitle ?? 'Gestion des produits';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <a class="brand" href="index.php">Stock<span>Pro</span></a>
        <a class="button button-light" href="create.php">+ Ajouter un produit</a>
    </div>
</header>
<main class="container">
