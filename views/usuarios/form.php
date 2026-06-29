<?php
$editando = isset($usuario);
$pageTitle = $editando ? 'Editar Usuário' : 'Novo Usuário';
require_once __DIR__ . '/../partials/header.php';
?>

<div style="max-width:700px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
        <a href="<?= BASE_URL ?>/usuarios" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Voltar</a>
        <h2 style="font-size:16px;font-weight:600"><?= $editando ? 'Editar Usuário' : 'Novo Usuário' ?></h2>
    </div>

    <?php if (!empty($erros)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <ul style="margin:0;padding-left:16px;">
            <?php foreach ($erros as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-user" style="color:var(--accent);margin-right:6px"></i><?= $editando ? 'Editar dados do usuário' : 'Preencha os dados do novo usuário' ?></h3>
        </div>
        <div class="card-body">
            <?php
            $action = $editando
                ? BASE_URL . '/usuarios/atualizar/' . $usuario['id']
                : BASE_URL . '/usuarios/salvar';
            ?>
            <form method="POST" action="<?= $action ?>" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nome completo *</label>
                        <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome'] ?? '') ?>" required placeholder="João da Silva">
                    </div>
                    <div class="form-group">
                        <label>E-mail *</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>" required placeholder="joao@empresa.com">
                    </div>
                    <div class="form-group">
                        <label><?= $editando ? 'Nova senha (deixe vazio para manter)' : 'Senha *' ?></label>
                        <input type="password" name="senha" placeholder="••••••••" <?= $editando ? '' : 'required' ?> minlength="6">
                        <span class="form-hint">Mínimo 6 caracteres</span>
                    </div>
                    <div class="form-group">
                        <label>Nível de acesso</label>
                        <select name="nivel" <?= !Session::isAdmin() ? 'disabled' : '' ?>>
                            <option value="operador" <?= ($usuario['nivel'] ?? '') === 'operador' ? 'selected' : '' ?>>Operador</option>
                            <option value="gerente"  <?= ($usuario['nivel'] ?? '') === 'gerente'  ? 'selected' : '' ?>>Gerente</option>
                            <option value="admin"    <?= ($usuario['nivel'] ?? '') === 'admin'    ? 'selected' : '' ?>>Administrador</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Departamento</label>
                        <select name="departamento_id">
                            <option value="">Sem departamento</option>
                            <?php foreach ($departamentos as $d): ?>
                            <option value="<?= $d['id'] ?>" <?= ($usuario['departamento_id'] ?? '') == $d['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($d['nome']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if ($editando): ?>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="ativo">
                            <option value="1" <?= $usuario['ativo'] ? 'selected' : '' ?>>Ativo</option>
                            <option value="0" <?= !$usuario['ativo'] ? 'selected' : '' ?>>Inativo</option>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="form-group full">
                        <label>Foto de perfil</label>
                        <?php if ($editando && $usuario['foto']): ?>
                        <div style="margin-bottom:8px;display:flex;align-items:center;gap:10px;">
                            <img src="<?= UPLOAD_URL . htmlspecialchars($usuario['foto']) ?>" style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid var(--border);" alt="">
                            <span style="font-size:13px;color:var(--text-muted)">Foto atual. Envie uma nova para substituir.</span>
                        </div>
                        <?php endif; ?>
                        <input type="file" name="foto" accept="image/*">
                        <span class="form-hint">JPG, PNG, GIF ou WEBP. Máx. 2MB.</span>
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:24px;justify-content:flex-end;">
                    <a href="<?= BASE_URL ?>/usuarios" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> <?= $editando ? 'Salvar alterações' : 'Criar usuário' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
