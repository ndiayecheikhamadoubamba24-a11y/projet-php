<?php
require __DIR__ . '/../includes/functions.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$p = ['nom' => '', 'marque' => '', 'description' => '', 'prix' => '', 'stock' => 0, 'categorie_id' => 0];
if ($id) {
    $st = db()->prepare('SELECT * FROM produits WHERE id = ?');
    $st->execute([$id]);
    $p = $st->fetch() ?: exit('Produit introuvable.');
}
$categories = db()->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $p = [
        'nom' => trim($_POST['nom'] ?? ''),
        'marque' => trim($_POST['marque'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'prix' => str_replace(',', '.', $_POST['prix'] ?? ''),
        'stock' => (int) ($_POST['stock'] ?? 0),
        'categorie_id' => (int) ($_POST['categorie_id'] ?? 0),
    ];
    if ($p['nom'] === '') $erreurs[] = 'Le nom est obligatoire.';
    if ($p['marque'] === '') $erreurs[] = 'La marque est obligatoire.';
    if (!is_numeric($p['prix']) || $p['prix'] <= 0) $erreurs[] = 'Le prix doit être un nombre positif.';
    if ($p['stock'] < 0) $erreurs[] = 'Le stock ne peut pas être négatif.';
    if (!in_array($p['categorie_id'], array_column($categories, 'id'))) $erreurs[] = 'Catégorie invalide.';

    if (!$erreurs) {
        $valeurs = [$p['categorie_id'], $p['nom'], $p['marque'], $p['description'], $p['prix'], $p['stock']];
        if ($id) {
            db()->prepare('UPDATE produits SET categorie_id=?, nom=?, marque=?, description=?, prix=?, stock=? WHERE id=?')
                ->execute([...$valeurs, $id]);
            flash('Produit modifié.');
        } else {
            db()->prepare('INSERT INTO produits (categorie_id, nom, marque, description, prix, stock) VALUES (?, ?, ?, ?, ?, ?)')
                ->execute($valeurs);
            flash('Produit ajouté.');
        }
        redirect('index.php');
    }
}

$titre = $id ? 'Modifier un produit' : 'Ajouter un produit';
require __DIR__ . '/../includes/header.php';
?>
<p class="fil"><a href="index.php">Administration</a> › <?= e($titre) ?></p>
<h1><?= e($titre) ?></h1>
<?php foreach ($erreurs as $er): ?><div class="alerte erreur"><?= e($er) ?></div><?php endforeach; ?>

<form method="post" class="formulaire large">
    <?= csrf_field() ?>
    <label>Nom<input type="text" name="nom" required value="<?= e($p['nom']) ?>"></label>
    <label>Marque<input type="text" name="marque" required value="<?= e($p['marque']) ?>"></label>
    <label>Catégorie
        <select name="categorie_id" required>
            <option value="">— Choisir —</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $c['id'] == $p['categorie_id'] ? 'selected' : '' ?>><?= $c['icone'] ?> <?= e($c['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <div class="deux-col">
        <label>Prix (€)<input type="text" name="prix" required value="<?= e($p['prix']) ?>"></label>
        <label>Stock<input type="number" name="stock" min="0" required value="<?= (int) $p['stock'] ?>"></label>
    </div>
    <label>Description<textarea name="description" rows="5"><?= e($p['description']) ?></textarea></label>
    <button class="btn gros"><?= $id ? 'Enregistrer' : 'Ajouter' ?></button>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
