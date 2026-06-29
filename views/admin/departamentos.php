<?php $pageTitle = 'Departamentos'; require_once __DIR__ . '/../partials/header.php'; ?>

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start;flex-wrap:wrap;">

    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-building" style="color:var(--accent);margin-right:6px"></i>Departamentos</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>#</th><th>Nome</th><th>Descrição</th><th>Ações</th></tr></thead>
                <tbody>
                    <?php if (empty($departamentos)): ?>
                    <tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:24px;">Nenhum departamento cadastrado.</td></tr>
                    <?php else: foreach ($departamentos as $d): ?>
                    <tr>
                        <td style="color:var(--text-muted);font-size:13px"><?= $d['id'] ?></td>
                        <td><strong><?= htmlspecialchars($d['nome']) ?></strong></td>
                        <td style="color:var(--text-muted)"><?= htmlspecialchars($d['descricao'] ?? '—') ?></td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <?php if (Session::isAdmin()): ?>
                                <button onclick="editarDep(<?= $d['id'] ?>, '<?= addslashes($d['nome']) ?>', '<?= addslashes($d['descricao'] ?? '') ?>')"
                                    class="btn btn-secondary btn-sm btn-icon" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" action="<?= BASE_URL ?>/departamentos/deletar/<?= $d['id'] ?>" onsubmit="return confirm('Remover departamento?')">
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

    <?php if (Session::isAdmin()): ?>
    <div class="card" id="formCard">
        <div class="card-header">
            <h3 id="formTitle"><i class="fas fa-plus" style="color:var(--success);margin-right:6px"></i>Novo Departamento</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>/departamentos/salvar" id="depForm">
                <input type="hidden" name="id" id="depId" value="">
                <div class="form-group" style="margin-bottom:14px;">
                    <label>Nome *</label>
                    <input type="text" name="nome" id="depNome" required placeholder="Ex: Marketing">
                </div>
                <div class="form-group" style="margin-bottom:20px;">
                    <label>Descrição</label>
                    <textarea name="descricao" id="depDesc" rows="3" placeholder="Descrição opcional..."></textarea>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary" style="flex:1"><i class="fas fa-save"></i> Salvar</button>
                    <button type="button" onclick="resetForm()" class="btn btn-secondary"><i class="fas fa-times"></i></button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function editarDep(id, nome, desc) {
    document.getElementById('depId').value = id;
    document.getElementById('depNome').value = nome;
    document.getElementById('depDesc').value = desc;
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-edit" style="color:var(--accent);margin-right:6px"></i>Editar Departamento';
    document.getElementById('formCard').scrollIntoView({behavior:'smooth'});
}
function resetForm() {
    document.getElementById('depId').value = '';
    document.getElementById('depNome').value = '';
    document.getElementById('depDesc').value = '';
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-plus" style="color:var(--success);margin-right:6px"></i>Novo Departamento';
}
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
