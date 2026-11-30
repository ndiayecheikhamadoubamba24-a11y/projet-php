<?php
require __DIR__ . '/includes/functions.php';

$erreur = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('SELECT * FROM utilisateurs WHERE email = ?');
    $st->execute([trim($_POST['email'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['mot_de_passe'] ?? '', $u['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'nom' => $u['nom'], 'email' => $u['email'], 'role' => $u['role']];
        flash('Bienvenue, ' . $u['nom'] . ' !');
        $retour = $_GET['retour'] ?? 'index.php';
        // On n'autorise que les redirections internes
        if (!str_starts_with($retour, '/') || str_starts_with($retour, '//')) {
            $retour = 'index.php';
        }
        redirect($retour);
    }
    $erreur = 'Email ou mot de passe incorrect.';
}

$titre = 'Connexion';
require __DIR__ . '/includes/header.php';
?>
<div class="boite-auth">
    <h1>Connexion</h1>
    <?php if ($erreur): ?><div class="alerte erreur"><?= e($erreur) ?></div><?php endif; ?>
    <form method="post" class="formulaire">
        <?= csrf_field() ?>
        <label>Email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
        <label>Mot de passe<input type="password" name="mot_de_passe" required></label>
        <button class="btn gros">Se connecter</button>
    </form>
    <p>Pas encore de compte ? <a href="inscription.php">Inscrivez-vous</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
