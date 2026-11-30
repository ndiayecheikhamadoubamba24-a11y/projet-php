<?php
require __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if (isset($_POST['retirer'])) {
        $action = 'retirer';
        $id = (int) $_POST['retirer'];
    }
    $_SESSION['panier'] ??= [];

    if ($action === 'ajouter' && $id) {
        $st = db()->prepare('SELECT nom, stock FROM produits WHERE id = ?');
        $st->execute([$id]);
        if ($p = $st->fetch()) {
            $qte = max(1, (int) ($_POST['quantite'] ?? 1));
            $nouvelle = min(($_SESSION['panier'][$id] ?? 0) + $qte, (int) $p['stock']);
            if ($nouvelle > 0) {
                $_SESSION['panier'][$id] = $nouvelle;
                flash('« ' . $p['nom'] . ' » a été ajouté au panier.');
            }
        }
        redirect($_SERVER['HTTP_REFERER'] ?? 'panier.php');
    }
    if ($action === 'maj') {
        foreach ($_POST['quantites'] ?? [] as $pid => $q) {
            $q = (int) $q;
            if ($q <= 0) {
                unset($_SESSION['panier'][(int) $pid]);
            } else {
                $_SESSION['panier'][(int) $pid] = $q;
            }
        }
        flash('Panier mis à jour.');
    }
    if ($action === 'retirer') {
        unset($_SESSION['panier'][$id]);
        flash('Produit retiré du panier.');
    }
    if ($action === 'vider') {
        $_SESSION['panier'] = [];
        flash('Panier vidé.');
    }
    redirect('panier.php');
}

[$lignes, $total] = panier_details();
$livraison = ($total >= 100 || $total == 0) ? 0 : 9.90;
$titre = 'Mon panier';
require __DIR__ . '/includes/header.php';
?>
<h1>🛒 Mon panier</h1>

<?php if (!$lignes): ?>
    <p class="vide">Votre panier est vide. <a href="index.php">Découvrir nos produits</a></p>
<?php else: ?>
<form method="post">
    <?= csrf_field() ?>
    <!-- Bouton par défaut (touche Entrée) = mise à jour -->
    <button name="action" value="maj" style="display:none" aria-hidden="true" tabindex="-1"></button>
    <table class="tableau">
        <thead><tr><th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th>Sous-total</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($lignes as $l): $p = $l['produit']; ?>
            <tr>
                <td><a href="produit.php?id=<?= $p['id'] ?>"><?= e($p['nom']) ?></a><br><small><?= e($p['marque']) ?></small></td>
                <td><?= prix($p['prix']) ?></td>
                <td><input type="number" name="quantites[<?= $p['id'] ?>]" value="<?= $l['quantite'] ?>" min="0" max="<?= (int) $p['stock'] ?>" class="qte"></td>
                <td><?= prix($l['sous_total']) ?></td>
                <td><button class="btn-lien" name="retirer" value="<?= $p['id'] ?>" title="Retirer">✖</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="actions-panier">
        <button class="btn secondaire" name="action" value="maj">Mettre à jour</button>
        <button class="btn danger" name="action" value="vider">Vider le panier</button>
    </div>
</form>

<div class="recap">
    <p>Sous-total : <strong><?= prix($total) ?></strong></p>
    <p>Livraison : <strong><?= $livraison ? prix($livraison) : 'Offerte' ?></strong></p>
    <p class="total">Total : <strong><?= prix($total + $livraison) ?></strong></p>
    <a href="commande.php" class="btn gros">Passer la commande →</a>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
