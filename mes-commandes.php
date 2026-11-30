<?php
require __DIR__ . '/includes/functions.php';
require_login();

$st = db()->prepare('SELECT * FROM commandes WHERE utilisateur_id = ? ORDER BY id DESC');
$st->execute([user()['id']]);
$commandes = $st->fetchAll();

$lignesSt = db()->prepare('SELECT l.*, p.nom FROM commande_lignes l JOIN produits p ON p.id = l.produit_id WHERE l.commande_id = ?');

$titre = 'Mes commandes';
require __DIR__ . '/includes/header.php';
?>
<h1>📦 Mes commandes</h1>
<?php if (!$commandes): ?>
    <p class="vide">Vous n'avez pas encore passé de commande.</p>
<?php endif; ?>
<?php foreach ($commandes as $c): $lignesSt->execute([$c['id']]); ?>
    <div class="bloc-commande">
        <div class="bloc-entete">
            <strong>Commande n°<?= $c['id'] ?></strong>
            <span><?= e(date('d/m/Y H:i', strtotime($c['cree_le']))) ?></span>
            <span class="statut"><?= e($c['statut']) ?></span>
            <strong><?= prix($c['total']) ?></strong>
        </div>
        <ul>
            <?php foreach ($lignesSt->fetchAll() as $l): ?>
                <li><?= $l['quantite'] ?> × <?= e($l['nom']) ?> — <?= prix($l['prix_unitaire']) ?></li>
            <?php endforeach; ?>
        </ul>
        <p class="petit">Livraison : <?= nl2br(e($c['adresse'])) ?></p>
    </div>
<?php endforeach; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
