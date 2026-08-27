<?php use App\Core\Csrf; ?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistema de controle de serviços da JM Informática">
    <title><?= e($title ?? 'JM Informática') ?> | JM Informática</title>
    <link rel="stylesheet" href="<?= e(asset('public/css/app.css')) ?>">
</head>
<body class="<?= $authUser ? 'authenticated' : 'guest' ?>">
<?php if ($authUser): ?>
    <header class="topbar">
        <a class="brand" href="<?= e(url('dashboard')) ?>" aria-label="Ir ao dashboard">
            <span class="brand-mark">JM</span>
            <span>JM Informática</span>
        </a>
        <nav class="topbar-actions" aria-label="Navegação principal">
            <span class="user-chip">
                <span class="user-avatar"><?= e(mb_strtoupper(mb_substr($authUser['name'], 0, 1))) ?></span>
                <span><small>Logado como</small><?= e($authUser['name']) ?></span>
            </span>
            <form method="post" action="<?= e(url('logout')) ?>">
                <?= Csrf::field() ?>
                <button class="button button-ghost" type="submit">Sair</button>
            </form>
        </nav>
    </header>
<?php endif; ?>

<main class="<?= $authUser ? 'app-shell' : 'guest-shell' ?>">
    <?php foreach ($flashMessages as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>

