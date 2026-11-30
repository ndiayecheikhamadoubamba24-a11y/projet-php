<?php
require __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['supprimer'])) {
        $id = (int) $_POST['supprimer'];
        $n = db()->prepare('SELECT COUNT(*) FROM commande_lignes WHERE produit_id = ?');
        $n->execute([$id]);
        if ($n->fetchColumn() > 0) {
            flash('Impossible de supprimer : ce produit figure dans des commandes. Mettez son stock à 0.', 'erreur');
        } else {
            db()->prepare('DELETE FROM produits WHERE id = ?')->execute([$id]);
            flash('Produit supprimé.');
        }
    }
    if (isset($_POST['statut'], $_POST['commande_id'])) {
        $statuts = ['En préparation', 'Expédiée', 'Livrée', 'Annulée'];
        if (in_array($_POST['statut'], $statuts, true)) {
            db()->prepare('UPDATE commandes SET statut = ? WHERE id = ?')->execute([$_POST['statut'], (int) $_POST['commande_id']]);
            flash('Statut de la commande mis à jour.');
        }
    }
    redirect('index.php');
}

$stats = [
    'produits' => db()->query('SELECT COUNT(*) FROM produits')->fetchColumn(),
    'commandes' => db()->query('SELECT COUNT(*) FROM commandes')->fetchColumn(),
    'clients' => db()->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'client'")->fetchColumn(),
    'ca' => db()->query("SELECT COALESCE(SUM(total), 0) FROM commandes WHERE statut <> 'Annulée'")->fetchColumn(),
];
$produits = db()->query('SELECT p.*, c.nom AS categorie FROM produits p JOIN categories c ON c.id = p.categorie_id ORDER BY p.id DESC')->fetchAll();
$commandes = db()->query('SELECT c.*, u.nom AS client FROM commandes c JOIN utilisateurs u ON u.id = c.utilisateur_id ORDER BY c.id DESC LIMIT 20')->fetchAll();

$titre = 'Administration';
require __DIR__ . '/../includes/header.php';
?>
<h1>🛠️ Administration</h1>

<div class="stats">
    <div><span><?= $stats['produits'] ?></span>Produits</div>
    <div><span><?= $stats['commandes'] ?></span>Commandes</div>
    <div><span><?= $stats['clients'] ?></span>Clients</div>
    <div><span><?= prix($stats['ca']) ?></span>Chiffre d'affaires</div>
</div>

<h2>Dernières commandes</h2>
<?php if (!$commandes): ?><p class="vide">Aucune commande pour le moment.</p><?php else: ?>
<table class="tableau">
    <thead><tr><th>N°</th><th>Client</th><th>Date</th><th>Total</th><th>Statut</th></tr></thead>
    <tbody>
    <?php foreach ($commandes as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= e($c['client']) ?></td>
            <td><?= e(date('d/m/Y H:i', strtotime($c['cree_le']))) ?></td>
            <td><?= prix($c['total']) ?></td>
            <td>
                <form method="post" class="en-ligne">
                    <?= csrf_field() ?>
                    <input type="hidden" name="commande_id" value="<?= $c['id'] ?>">
                    <select name="statut" onchange="this.form.submit()">
                        <?php foreach (['En préparation', 'Expédiée', 'Livrée', 'Annulée'] as $s): ?>
                            <option <?= $s === $c['statut'] ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<div class="entete-liste">
    <h2>Produits</h2>
    <a href="produit.php" class="btn">+ Ajouter un produit</a>
</div>
<table class="tableau">
    <thead><tr><th>ID</th><th>Nom</th><th>Marque</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($produits as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= e($p['nom']) ?></td>
            <td><?= e($p['marque']) ?></td>
            <td><?= e($p['categorie']) ?></td>
            <td><?= prix($p['prix']) ?></td>
            <td class="<?= $p['stock'] < 5 ? 'rupture' : '' ?>"><?= (int) $p['stock'] ?></td>
            <td class="actions">
                <a href="produit.php?id=<?= $p['id'] ?>" class="btn petit-btn">Modifier</a>
                <form method="post" class="en-ligne" onsubmit="return confirm('Supprimer ce produit ?')">
                    <?= csrf_field() ?>
                    <button class="btn danger petit-btn" name="supprimer" value="<?= $p['id'] ?>">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../includes/footer.php'; ?>
