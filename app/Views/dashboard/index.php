<?php use App\Core\Csrf; ?>
<section class="page-heading">
    <div>
        <p class="eyebrow">Visão geral</p>
        <h1>Dashboard</h1>
        <p class="subtitle">Hoje é <?= e($today->format('d/m/Y')) ?>. Acompanhe os serviços da equipe.</p>
    </div>
    <a class="button button-primary" href="<?= e(url('services/create')) ?>">+ Novo serviço</a>
</section>

<section class="summary-grid" aria-label="Resumo dos serviços">
    <article class="summary-card summary-card-highlight">
        <span class="summary-label">Total dos seus serviços</span>
        <strong>R$ <?= e(number_format($totalServices, 2, ',', '.')) ?></strong>
        <small>Soma dos serviços vinculados a você</small>
    </article>
    <article class="summary-card">
        <span class="summary-label">Seus últimos serviços</span>
        <?php if ($recentServices): ?>
            <ul class="compact-list">
                <?php foreach ($recentServices as $recent): ?>
                    <li><span>#<?= e($recent['id_service']) ?></span><?= e($recent['description']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="empty-small">Nenhum serviço cadastrado.</p>
        <?php endif; ?>
    </article>
    <article class="summary-card">
        <span class="summary-label">Seus serviços pendentes</span>
        <?php if ($pendingServices): ?>
            <ul class="compact-list pending-list">
                <?php foreach ($pendingServices as $pending): ?>
                    <li><span>#<?= e($pending['id_service']) ?></span><?= e($pending['description']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="empty-small">Tudo em dia por aqui.</p>
        <?php endif; ?>
    </article>
</section>

<section class="panel">
    <div class="panel-heading">
        <div>
            <p class="eyebrow">Consulta</p>
            <h2>Serviços prestados</h2>
        </div>
    </div>
    <form class="filter-form" method="get" action="<?= e(url()) ?>">
        <input type="hidden" name="route" value="dashboard">
        <div class="field">
            <label for="description">Nome do serviço</label>
            <input id="description" name="description" type="search" value="<?= e($filters['description']) ?>" placeholder="Ex.: troca de tela">
        </div>
        <div class="field">
            <label for="user">Usuário</label>
            <input id="user" name="user" type="search" value="<?= e($filters['user']) ?>" placeholder="Nome do funcionário">
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Todos</option>
                <option value="pending" <?= $filters['status'] === 'pending' ? 'selected' : '' ?>>Pendente</option>
                <option value="finished" <?= $filters['status'] === 'finished' ? 'selected' : '' ?>>Finalizado</option>
            </select>
        </div>
        <div class="field">
            <label for="start_date">Data inicial</label>
            <input id="start_date" name="start_date" type="date" value="<?= e($filters['start_date']) ?>">
        </div>
        <div class="field">
            <label for="end_date">Data final</label>
            <input id="end_date" name="end_date" type="date" value="<?= e($filters['end_date']) ?>">
        </div>
        <div class="filter-actions">
            <button class="button button-secondary" type="submit">Filtrar</button>
            <a class="button button-ghost-dark" href="<?= e(url('dashboard')) ?>">Limpar</a>
        </div>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descrição</th>
                    <th>Usuário</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>Comissão</th>
                    <th class="actions-column">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$services): ?>
                <tr><td colspan="7" class="empty-table">Nenhum serviço encontrado para os filtros informados.</td></tr>
            <?php endif; ?>
            <?php foreach ($services as $service): ?>
                <?php
                $finished = $service['finished_at'] !== null;
                $statusClass = 'pending';
                $statusText = 'Pendente';
                $commissionText = '—';

                if ($finished) {
                    $statusClass = 'finished';
                    $statusText = 'Finalizado';
                    $commissionText = 'R$ ' . number_format((float) $service['commission_user'], 2, ',', '.');
                }
                ?>
                <tr>
                    <td data-label="ID">#<?= e($service['id_service']) ?></td>
                    <td data-label="Descrição">
                        <strong><?= e($service['description']) ?></strong>
                        <small><?= e(date('d/m/Y H:i', strtotime($service['created_at']))) ?></small>
                    </td>
                    <td data-label="Usuário"><?= e($service['user_name']) ?></td>
                    <td data-label="Valor">R$ <?= e(number_format((float) $service['price'], 2, ',', '.')) ?></td>
                    <td data-label="Status">
                        <span class="badge badge-<?= e($statusClass) ?>">
                            <?= e($statusText) ?>
                        </span>
                    </td>
                    <td data-label="Comissão"><?= e($commissionText) ?></td>
                    <td data-label="Ações" class="row-actions">
                        <?php if (!$finished): ?>
                            <form method="post" action="<?= e(url('services/finish')) ?>">
                                <?= Csrf::field() ?>
                                <input type="hidden" name="id" value="<?= e($service['id_service']) ?>">
                                <button class="button button-small button-success" type="submit">Finalizar</button>
                            </form>
                            <a class="button button-small button-ghost-dark" href="<?= e(url('services/edit', ['id' => $service['id_service']])) ?>">Alterar</a>
                        <?php endif; ?>
                        <form method="post" action="<?= e(url('services/delete')) ?>" data-confirm="Excluir este serviço? Esta ação não poderá ser desfeita.">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= e($service['id_service']) ?>">
                            <button class="button button-small button-danger" type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
