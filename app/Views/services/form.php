<?php

use App\Core\Csrf;

$editing = is_array($service);
$formRoute = $editing ? 'services/update' : 'services/store';
$heading = $editing ? 'Alterar Serviço' : 'Cadastrar Novo Serviço';
$buttonText = $editing ? 'Salvar alterações' : 'Cadastrar serviço';
$price = '';

if ($editing) {
    $price = number_format((float) $service['price'], 2, ',', '.');
}
?>
<section class="form-page">
    <a class="back-link" href="<?= e(url('dashboard')) ?>">← Voltar ao dashboard</a>
    <div class="panel form-panel">
        <p class="eyebrow"><?= $editing ? 'Edição' : 'Cadastro' ?></p>
        <h1><?= e($heading) ?></h1>
        <p class="subtitle">Os campos marcados são obrigatórios. Novos serviços começam com status pendente.</p>
        <form class="stack-form" method="post" action="<?= e(url($formRoute)) ?>">
            <?= Csrf::field() ?>
            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?= e($service['id_service']) ?>">
            <?php endif; ?>

            <label for="description">Descrição do serviço</label>
            <input id="description" name="description" type="text" maxlength="255" value="<?= e($service['description'] ?? '') ?>" placeholder="Ex.: manutenção de notebook" required autofocus>

            <label for="price">Valor</label>
            <div class="money-input">
                <span>R$</span>
                <input id="price" name="price" inputmode="decimal" value="<?= e($price) ?>" placeholder="0,00" required>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit"><?= e($buttonText) ?></button>
                <a class="button button-ghost-dark" href="<?= e(url('dashboard')) ?>">Cancelar</a>
            </div>
        </form>
    </div>
</section>
