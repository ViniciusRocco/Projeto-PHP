<?php use App\Core\Csrf; ?>
<section class="auth-card" aria-labelledby="login-title">
    <div class="auth-brand">
        <span class="brand-mark brand-mark-large">JM</span>
        <p>JM Informática</p>
    </div>
    <h1 id="login-title">Sistema de Controle de Serviços</h1>
    <p class="subtitle">Entre para acompanhar suas ordens de serviço.</p>

    <form class="stack-form" method="post" action="<?= e(url('login')) ?>">
        <?= Csrf::field() ?>
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" placeholder="email@exemplo.com" autocomplete="email" required autofocus>
        <label for="password">Senha</label>
        <input id="password" name="password" type="password" placeholder="Sua senha" autocomplete="current-password" required>
        <button class="button button-primary button-block" type="submit">Entrar</button>
    </form>

    <p class="auth-link">Ainda não tem acesso? <a href="<?= e(url('register')) ?>">Cadastrar usuário</a></p>
</section>

