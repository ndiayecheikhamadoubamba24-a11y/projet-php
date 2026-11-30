<?php
require __DIR__ . '/includes/functions.php';
require_login();

[$lignes, $total] = panier_details();
if (!$lignes) {
    flash('Votre panier est vide.', 'erreur');
    redirect('panier.php');
}
$livraison = $total >= 100 ? 0 : 9.90;
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $adresse = trim($_POST['adresse'] ?? '');
    if (strlen($adresse) < 10) {
        $erreur = 'Veuillez saisir une adresse de livraison complète.';
    } else {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO commandes (utilisateur_id, adresse, total) VALUES (?, ?, ?)')
                ->execute([user()['id'], $adresse, $total + $livraison]);
            $commandeId = (int) $pdo->lastInsertId();

            $ligne = $pdo->prepare('INSERT INTO commande_lignes (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)');
            $stock = $pdo->prepare('UPDATE produits SET stock = stock - ? WHERE id = ? AND stock >= ?');
            foreach ($lignes as $l) {
                if ($l['quantite'] <= 0) {
                    continue;
                }
                $stock->execute([$l['quantite'], $l['produit']['id'], $l['quantite']]);
                if ($stock->rowCount() === 0) {
                    throw new RuntimeException('Stock insuffisant pour ' . $l['produit']['nom']);
                }
                $ligne->execute([$commandeId, $l['produit']['id'], $l['quantite'], $l['produit']['prix']]);
            }
            $pdo->commit();
            $_SESSION['panier'] = [];
            flash("Merci ! Votre commande n°$commandeId a bien été enregistrée.");
            redirect('mes-commandes.php');
        } catch (Throwable $ex) {
            $pdo->rollBack();
            $erreur = 'Impossible de valider la commande : ' . $ex->getMessage();
        }
    }
}

$titre = 'Commande';
require __DIR__ . '/includes/header.php';
?>
<h1>Finaliser ma commande</h1>
<?php if ($erreur): ?><div class="alerte erreur"><?= e($erreur) ?></div><?php endif; ?>

<div class="deux-col">
    <form method="post" class="formulaire">
        <?= csrf_field() ?>
        <label>Nom<input type="text" value="<?= e(user()['nom']) ?>" disabled></label>
        <label>Adresse de livraison
            <textarea name="adresse" rows="4" required placeholder="N°, rue, code postal, ville"><?= e($_POST['adresse'] ?? '') ?></textarea>
        </label>
        <p class="petit">💳 Paiement à la livraison.</p>
        <button class="btn gros">Confirmer la commande (<?= prix($total + $livraison) ?>)</button>
    </form>
    <div class="recap">
        <h3>Récapitulatif</h3>
        <?php foreach ($lignes as $l): ?>
            <p><?= $l['quantite'] ?> × <?= e($l['produit']['nom']) ?> <span class="droite"><?= prix($l['sous_total']) ?></span></p>
        <?php endforeach; ?>
        <p>Livraison <span class="droite"><?= $livraison ? prix($livraison) : 'Offerte' ?></span></p>
        <p class="total">Total <span class="droite"><?= prix($total + $livraison) ?></span></p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
