<?php
require __DIR__ . '/includes/functions.php';

$cat = (int) ($_GET['cat'] ?? 0);
$q = trim($_GET['q'] ?? '');
$tri = $_GET['tri'] ?? '';

$sql = 'SELECT p.*, c.nom AS categorie, c.icone FROM produits p JOIN categories c ON c.id = p.categorie_id WHERE 1=1';
$params = [];
if ($cat) {
    $sql .= ' AND p.categorie_id = ?';
    $params[] = $cat;
}
if ($q !== '') {
    $sql .= ' AND (p.nom LIKE ? OR p.marque LIKE ? OR p.description LIKE ?)';
    array_push($params, "%$q%", "%$q%", "%$q%");
}
$sql .= match ($tri) {
    'prix_asc' => ' ORDER BY p.prix ASC',
    'prix_desc' => ' ORDER BY p.prix DESC',
    'nom' => ' ORDER BY p.nom ASC',
    default => ' ORDER BY p.id DESC',
};
$st = db()->prepare($sql);
$st->execute($params);
$produits = $st->fetchAll();

$titre = 'Accueil';
$categorieNom = null;
if ($cat) {
    $s = db()->prepare('SELECT nom FROM categories WHERE id = ?');
    $s->execute([$cat]);
    $categorieNom = $s->fetchColumn();
    $titre = $categorieNom ?: 'Catégorie';
}

require __DIR__ . '/includes/header.php';
?>

<?php if (!$cat && $q === ''): ?>
<section class="hero">
    <h1>Montez le PC de vos rêves 🚀</h1>
    <p>Processeurs, cartes graphiques, RAM, SSD… Les meilleures pièces au meilleur prix.</p>
</section>
<?php endif; ?>

<div class="entete-liste">
    <h2>
        <?php if ($q !== ''): ?>Résultats pour « <?= e($q) ?> »
        <?php elseif ($categorieNom): ?><?= e($categorieNom) ?>
        <?php else: ?>Tous nos produits<?php endif; ?>
        <small>(<?= count($produits) ?>)</small>
    </h2>
    <form method="get" class="tri">
        <?php if ($cat): ?><input type="hidden" name="cat" value="<?= $cat ?>"><?php endif; ?>
        <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
        <select name="tri" onchange="this.form.submit()">
            <option value="">Nouveautés</option>
            <option value="prix_asc" <?= $tri === 'prix_asc' ? 'selected' : '' ?>>Prix croissant</option>
            <option value="prix_desc" <?= $tri === 'prix_desc' ? 'selected' : '' ?>>Prix décroissant</option>
            <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>Nom (A-Z)</option>
        </select>
    </form>
</div>

<?php if (!$produits): ?>
    <p class="vide">Aucun produit trouvé.</p>
<?php else: ?>
<div class="grille">
    <?php foreach ($produits as $p): ?>
    <article class="carte">
        <a href="produit.php?id=<?= $p['id'] ?>" class="carte-img"><?= $p['icone'] ?></a>
        <div class="carte-corps">
            <span class="marque"><?= e($p['marque']) ?></span>
            <h3><a href="produit.php?id=<?= $p['id'] ?>"><?= e($p['nom']) ?></a></h3>
            <p class="cat"><?= e($p['categorie']) ?></p>
            <div class="carte-pied">
                <strong class="prix"><?= prix($p['prix']) ?></strong>
                <?php if ($p['stock'] > 0): ?>
                <form action="panier.php" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="ajouter">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button class="btn">Ajouter 🛒</button>
                </form>
                <?php else: ?>
                    <span class="rupture">Rupture</span>
                <?php endif; ?>
            </div>
        </div>
    </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
