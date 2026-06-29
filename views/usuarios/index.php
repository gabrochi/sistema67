<?php $pageTitle = 'Usuários'; require_once __DIR__ . '/../partials/header.php'; ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <div>
        <h2 style="font-size:16px;font-weight:600;color:var(--text)">Gerenciamento de Usuários</h2>
        <p style="font-size:13px;color:var(--text-muted)"><?= count($usuarios) ?> usuário(s) encontrado(s)</p>
    </div>
    <?php if (Session::isAdmin()): ?>
    <a href="<?= BASE_URL ?>/usuarios/criar" class="btn btn-primary">
        <i class="fas fa-plus"></i> Novo Usuário
    </a>
    <?php endif; ?>
</div>

<!-- Filtros -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px;">
        <form method="GET" action="<?= BASE_URL ?>/usuarios">
            <div class="filters">
                <input type="text" name="busca" value="<?= htmlspecialchars($filtros['busca']) ?>" placeholder="Buscar por nome ou e-mail...">
                <select name="nivel">
                    <option value="">Todos os níveis</option>
                    <option value="admin"    <?= $filtros['nivel']==='admin'    ? 'selected' : '' ?>>Admin</option>
                    <option value="gerente"  <?= $filtros['nivel']==='gerente'  ? 'selected' : '' ?>>Gerente</option>
                    <option value="operador" <?= $filtros['nivel']==='operador' ? 'selected' : '' ?>>Operador</option>
                </select>
                <select name="departamento_id">
                    <option value="">Todos os departamentos</option>
                    <?php foreach ($departamentos as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= $filtros['departamento_id']==$d['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['nome']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <select name="ativo">
                    <option value="">Todos os status</option>
                    <option value="1" <?= $filtros['ativo']==='1' ? 'selected' : '' ?>>Ativo</option>
                    <option value="0" <?= $filtros['ativo']==='0' ? 'selected' : '' ?>>Inativo</option>
                </select>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filtrar</button>
                <a href="<?= BASE_URL ?>/usuarios" class="btn btn-secondary"><i class="fas fa-times"></i> Limpar</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Usuário</th>
                    <th>E-mail</th>
                    <th>Nível</th>
                    <th>Departamento</th>
                    <th>Status</th>
                    <th>Criado em</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($usuarios)): ?>
                <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:32px;">Nenhum usuário encontrado.</td></tr>
                <?php else: foreach ($usuarios as $u): ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <?php if ($u['foto']): ?>
                                <img src="<?= UPLOAD_URL . htmlspecialchars($u['foto']) ?>" class="user-avatar" alt="">
                            <?php else: ?>
                                <div class="user-avatar-placeholder"><?= strtoupper(substr($u['nome'], 0, 1)) ?></div>
                            <?php endif; ?>
                            <strong><?= htmlspecialchars($u['nome']) ?></strong>
                        </div>
                    </td>
                    <td style="color:var(--text-muted)"><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="badge badge-<?= $u['nivel'] ?>"><?= ucfirst($u['nivel']) ?></span></td>
                    <td><?= htmlspecialchars($u['departamento'] ?? '—') ?></td>
                    <td><span class="badge <?= $u['ativo'] ? 'badge-ativo' : 'badge-inativo' ?>"><?= $u['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                    <td style="color:var(--text-muted);font-size:13px"><?= date('d/m/Y', strtotime($u['criado_em'])) ?></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <?php if (Session::isGerente()): ?>
                            <a href="<?= BASE_URL ?>/usuarios/editar/<?= $u['id'] ?>" class="btn btn-secondary btn-sm btn-icon" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (Session::isAdmin()): ?>
                            <form method="POST" action="<?= BASE_URL ?>/usuarios/deletar/<?= $u['id'] ?>" onsubmit="return confirm('Remover este usuário?')">
                                <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
