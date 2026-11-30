<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';

/** Échappe une valeur pour l'affichage HTML. */
function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function prix($montant): string
{
    return number_format((float) $montant, 2, ',', ' ') . ' €';
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(?string $message = null, string $type = 'succes')
{
    if ($message !== null) {
        $_SESSION['flash'] = ['msg' => $message, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// ---------- Sécurité CSRF ----------
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_check(): void
{
    if (!hash_equals(csrf_token(), $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Jeton de sécurité invalide. Rechargez la page.');
    }
}

// ---------- Utilisateurs ----------
function user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_admin(): bool
{
    return (user()['role'] ?? '') === 'admin';
}

function require_login(): void
{
    if (!user()) {
        flash('Veuillez vous connecter pour continuer.', 'erreur');
        redirect(base_url() . 'connexion.php?retour=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        exit('Accès réservé aux administrateurs.');
    }
}

/** Chemin de base du site (fonctionne depuis /admin aussi). */
function base_url(): string
{
    $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    if (basename($script) === 'admin') {
        $script = dirname($script);
    }
    return rtrim($script, '/') . '/';
}

// ---------- Panier (stocké en session : [produit_id => quantité]) ----------
function panier(): array
{
    return $_SESSION['panier'] ?? [];
}

function panier_nb(): int
{
    return array_sum(panier());
}

/** Retourne les lignes du panier avec les infos produits et le total. */
function panier_details(): array
{
    $panier = panier();
    if (!$panier) {
        return [[], 0.0];
    }
    $ids = array_map('intval', array_keys($panier));
    $in = implode(',', array_fill(0, count($ids), '?'));
    $st = db()->prepare("SELECT * FROM produits WHERE id IN ($in)");
    $st->execute($ids);

    $lignes = [];
    $total = 0.0;
    foreach ($st->fetchAll() as $p) {
        $qte = min($panier[$p['id']], (int) $p['stock']);
        $sous = $qte * (float) $p['prix'];
        $lignes[] = ['produit' => $p, 'quantite' => $qte, 'sous_total' => $sous];
        $total += $sous;
    }
    return [$lignes, $total];
}
