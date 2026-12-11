<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$search = trim($_GET['q'] ?? '');
$sort = $_GET['sort'] ?? 'nom';
$direction = $_GET['dir'] ?? 'asc';
$allowedSorts = ['nom', 'categorie', 'prix', 'stock'];
$sort = in_array($sort, $allowedSorts, true) ? $sort : 'nom';
$direction = $direction === 'desc' ? 'DESC' : 'ASC';

$sql = 'SELECT id, nom, categorie, prix, stock FROM produits';
$params = [];
if ($search !== '') {
    $sql .= ' WHERE nom LIKE :search_nom OR categorie LIKE :search_categorie';
    $searchTerm = '%' . $search . '%';
    $params['search_nom'] = $searchTerm;
    $params['search_categorie'] = $searchTerm;
}
$sql .= " ORDER BY $sort $direction";
$statement = db()->prepare($sql);
$statement->execute($params);
$produits = $statement->fetchAll();

function sortLink(string $column, string $label, string $activeSort, string $activeDirection, string $search): string
{
    $nextDirection = $activeSort === $column && $activeDirection === 'ASC' ? 'desc' : 'asc';
    $query = http_build_query(['q' => $search, 'sort' => $column, 'dir' => $nextDirection]);
    $arrow = $activeSort === $column ? ($activeDirection === 'ASC' ? ' ↑' : ' ↓') : '';
    return '<a href="?' . e($query) . '">' . e($label) . $arrow . '</a>';
}

$pageTitle = 'Produits';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div><p class="eyebrow">INVENTAIRE</p><h1>Vos produits</h1><p>Recherchez, mettez à jour et suivez votre stock.</p></div>
    <div class="stat"><strong><?= count($produits) ?></strong><span>résultat<?= count($produits) > 1 ? 's' : '' ?></span></div>
</section>

<?php if (isset($_GET['message'])): ?>
    <p class="alert success"><?= e($_GET['message']) ?></p>
<?php endif; ?>

<form class="search" method="get">
    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Rechercher par nom ou catégorie">
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="dir" value="<?= e(strtolower($direction)) ?>">
    <button class="button" type="submit">Rechercher</button>
    <?php if ($search !== ''): ?><a href="index.php">Réinitialiser</a><?php endif; ?>
</form>

<div class="table-card">
    <table>
        <thead><tr>
            <th><?= sortLink('nom', 'Produit', $sort, $direction, $search) ?></th>
            <th><?= sortLink('categorie', 'Catégorie', $sort, $direction, $search) ?></th>
            <th><?= sortLink('prix', 'Prix', $sort, $direction, $search) ?></th>
            <th><?= sortLink('stock', 'Stock', $sort, $direction, $search) ?></th>
            <th>Actions</th>
        </tr></thead>
        <tbody>
        <?php foreach ($produits as $produit): ?>
            <tr>
                <td><strong><?= e($produit['nom']) ?></strong></td><td><?= e($produit['categorie']) ?></td>
                <td><?= number_format((float) $produit['prix'], 2, ',', ' ') ?> €</td>
                <td><span class="badge <?= (int) $produit['stock'] === 0 ? 'empty' : '' ?>"><?= (int) $produit['stock'] ?></span></td>
                <td class="actions"><a href="edit.php?id=<?= (int) $produit['id'] ?>">Modifier</a>
                    <form method="post" action="delete.php" onsubmit="return confirm('Supprimer définitivement ce produit ?');">
                        <input type="hidden" name="id" value="<?= (int) $produit['id'] ?>"><button class="link-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$produits): ?><tr><td colspan="5" class="empty-row">Aucun produit ne correspond à votre recherche.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
