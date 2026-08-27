<?php use App\Core\Csrf; ?>
<section class="auth-card" aria-labelledby="register-title">
    <a class="back-link" href="<?= e(url('login')) ?>">← Voltar para o login</a>
    <h1 id="register-title">Cadastrar Novo Usuário</h1>
    <p class="subtitle">Crie seu acesso ao sistema de serviços.</p>

    <form class="stack-form" method="post" action="<?= e(url('register')) ?>">
        <?= Csrf::field() ?>
        <label for="name">Nome</label>
        <input id="name" name="name" type="text" maxlength="150" placeholder="Seu nome completo" autocomplete="name" required autofocus>
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" maxlength="100" placeholder="email@exemplo.com" autocomplete="email" required>
        <label for="password">Senha</label>
        <input id="password" name="password" type="password" minlength="8" placeholder="Mínimo de 8 caracteres" autocomplete="new-password" required>
        <label for="password_confirmation">Confirmar senha</label>
        <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" placeholder="Repita a senha" autocomplete="new-password" required>
        <button class="button button-primary button-block" type="submit">Cadastrar</button>
    </form>
</section>

