<?php
require __DIR__ . '/includes/functions.php';

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? '';

    if (strlen($nom) < 2) $erreurs[] = 'Le nom doit contenir au moins 2 caractères.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Adresse email invalide.';
    if (strlen($mdp) < 6) $erreurs[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    if ($mdp !== ($_POST['confirmation'] ?? '')) $erreurs[] = 'Les mots de passe ne correspondent pas.';

    if (!$erreurs) {
        $st = db()->prepare('SELECT COUNT(*) FROM utilisateurs WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetchColumn() > 0) {
            $erreurs[] = 'Cette adresse email est déjà utilisée.';
        }
    }

    if (!$erreurs) {
        db()->prepare('INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)')
            ->execute([$nom, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) db()->lastInsertId(), 'nom' => $nom, 'email' => $email, 'role' => 'client'];
        flash('Compte créé avec succès. Bienvenue !');
        redirect('index.php');
    }
}

$titre = 'Inscription';
require __DIR__ . '/includes/header.php';
?>
<div class="boite-auth">
    <h1>Créer un compte</h1>
    <?php foreach ($erreurs as $er): ?><div class="alerte erreur"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" class="formulaire">
        <?= csrf_field() ?>
        <label>Nom complet<input type="text" name="nom" required value="<?= e($_POST['nom'] ?? '') ?>"></label>
        <label>Email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
        <label>Mot de passe<input type="password" name="mot_de_passe" required minlength="6"></label>
        <label>Confirmer le mot de passe<input type="password" name="confirmation" required></label>
        <button class="btn gros">Créer mon compte</button>
    </form>
    <p>Déjà inscrit ? <a href="connexion.php">Connectez-vous</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
