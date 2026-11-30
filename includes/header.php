<?php
$base = base_url();
$categoriesMenu = db()->query('SELECT * FROM categories ORDER BY id')->fetchAll();
$f = flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($titre ?? 'Accueil') . ' – ' . SITE_NAME) ?></title>
    <link rel="stylesheet" href="<?= $base ?>assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="conteneur topbar-in">
        <a href="<?= $base ?>index.php" class="logo">⚙️ <?= SITE_NAME ?></a>
        <form action="<?= $base ?>index.php" method="get" class="recherche">
            <input type="search" name="q" placeholder="Rechercher une pièce, une marque…" value="<?= e($_GET['q'] ?? '') ?>">
            <button type="submit">🔍</button>
        </form>
        <nav class="menu">
            <?php if (user()): ?>
                <?php if (is_admin()): ?><a href="<?= $base ?>admin/index.php">🛠️ Admin</a><?php endif; ?>
                <a href="<?= $base ?>mes-commandes.php">📦 Mes commandes</a>
                <a href="<?= $base ?>deconnexion.php">Déconnexion (<?= e(user()['nom']) ?>)</a>
            <?php else: ?>
                <a href="<?= $base ?>connexion.php">Connexion</a>
                <a href="<?= $base ?>inscription.php">Inscription</a>
            <?php endif; ?>
            <a href="<?= $base ?>panier.php" class="btn-panier">🛒 Panier <span class="badge"><?= panier_nb() ?></span></a>
        </nav>
    </div>
    <div class="cat-bar">
        <div class="conteneur">
            <?php foreach ($categoriesMenu as $c): ?>
                <a href="<?= $base ?>index.php?cat=<?= $c['id'] ?>"><?= $c['icone'] ?> <?= e($c['nom']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</header>
<main class="conteneur">
<?php if ($f): ?>
    <div class="alerte <?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
<?php endif; ?>
