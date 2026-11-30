<?php
require __DIR__ . '/includes/functions.php';

$st = db()->prepare('SELECT p.*, c.nom AS categorie, c.icone FROM produits p JOIN categories c ON c.id = p.categorie_id WHERE p.id = ?');
$st->execute([(int) ($_GET['id'] ?? 0)]);
$p = $st->fetch();
if (!$p) {
    http_response_code(404);
    $titre = 'Produit introuvable';
    require __DIR__ . '/includes/header.php';
    echo '<p class="vide">Ce produit n\'existe pas. <a href="index.php">Retour au catalogue</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$sim = db()->prepare('SELECT p.*, c.icone FROM produits p JOIN categories c ON c.id = p.categorie_id WHERE p.categorie_id = ? AND p.id <> ? LIMIT 4');
$sim->execute([$p['categorie_id'], $p['id']]);
$similaires = $sim->fetchAll();

$titre = $p['nom'];
require __DIR__ . '/includes/header.php';
?>
<p class="fil"><a href="index.php">Accueil</a> › <a href="index.php?cat=<?= $p['categorie_id'] ?>"><?= e($p['categorie']) ?></a> › <?= e($p['nom']) ?></p>

<div class="fiche">
    <div class="fiche-img"><?= $p['icone'] ?></div>
    <div class="fiche-info">
        <span class="marque"><?= e($p['marque']) ?></span>
        <h1><?= e($p['nom']) ?></h1>
        <p class="prix gros"><?= prix($p['prix']) ?></p>
        <p><?= nl2br(e($p['description'])) ?></p>
        <?php if ($p['stock'] > 0): ?>
            <p class="dispo">✅ En stock (<?= (int) $p['stock'] ?> disponibles)</p>
            <form action="panier.php" method="post" class="ajout">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="ajouter">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <input type="number" name="quantite" value="1" min="1" max="<?= (int) $p['stock'] ?>">
                <button class="btn">Ajouter au panier 🛒</button>
            </form>
        <?php else: ?>
            <p class="rupture">❌ Rupture de stock</p>
        <?php endif; ?>
    </div>
</div>

<?php if ($similaires): ?>
<h2>Dans la même catégorie</h2>
<div class="grille">
    <?php foreach ($similaires as $s): ?>
    <article class="carte">
        <a href="produit.php?id=<?= $s['id'] ?>" class="carte-img"><?= $s['icone'] ?></a>
        <div class="carte-corps">
            <span class="marque"><?= e($s['marque']) ?></span>
            <h3><a href="produit.php?id=<?= $s['id'] ?>"><?= e($s['nom']) ?></a></h3>
            <strong class="prix"><?= prix($s['prix']) ?></strong>
        </div>
    </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
