<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Corporativo 67</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5282 50%, #1e3a5f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            max-width: 900px;
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,.3);
        }
        .login-brand {
            background: linear-gradient(160deg, #1e3a5f, #3b82f6);
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 24px;
        }
        .brand-logo {
            width: 56px; height: 56px;
            background: rgba(255,255,255,.2);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; font-weight: 800; color: white;
        }
        .brand-title { font-size: 28px; font-weight: 700; color: white; line-height: 1.2; }
        .brand-title span { color: #93c5fd; }
        .brand-desc { font-size: 15px; color: rgba(255,255,255,.65); line-height: 1.6; }
        .brand-features { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .brand-features li { display: flex; align-items: center; gap: 10px; font-size: 14px; color: rgba(255,255,255,.8); }
        .brand-features li i { color: #93c5fd; width: 16px; }

        .login-form-wrap {
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-form-wrap h2 { font-size: 22px; font-weight: 700; color: #1e293b; margin-bottom: 6px; }
        .login-form-wrap p { font-size: 14px; color: #64748b; margin-bottom: 32px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 14px; }
        input {
            width: 100%; padding: 11px 12px 11px 36px;
            border: 1px solid #e5e7eb; border-radius: 8px;
            font-size: 14px; font-family: inherit; color: #1e293b;
            transition: border-color .15s;
        }
        input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.1); }
        .btn-login {
            width: 100%; padding: 12px;
            background: #1e3a5f;
            color: white; border: none; border-radius: 8px;
            font-size: 15px; font-weight: 600; font-family: inherit;
            cursor: pointer; transition: background .15s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 8px;
        }
        .btn-login:hover { background: #2d5282; }
        .alert { padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .demo-creds { margin-top: 20px; padding: 12px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0; }
        .demo-creds p { font-size: 12px; color: #64748b; margin-bottom: 4px; }
        .demo-creds strong { font-size: 12px; color: #374151; }

        @media (max-width: 640px) {
            .login-container { grid-template-columns: 1fr; }
            .login-brand { display: none; }
            .login-form-wrap { padding: 32px 24px; }
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-brand">
        <div class="brand-logo">C</div>
        <div>
            <div class="brand-title">Corporativo<span> 67</span></div>
            <div class="brand-desc">Sistema integrado de gestão corporativa para equipes modernas.</div>
        </div>
        <ul class="brand-features">
            <li><i class="fas fa-shield-alt"></i> Controle de acesso por níveis</li>
            <li><i class="fas fa-chart-bar"></i> Dashboard com gráficos em tempo real</li>
            <li><i class="fas fa-users"></i> Gestão completa de usuários</li>
            <li><i class="fas fa-building"></i> Organização por departamentos</li>
            <li><i class="fas fa-history"></i> Logs de auditoria</li>
        </ul>
    </div>
    <div class="login-form-wrap">
        <h2>Bem-vindo de volta</h2>
        <p>Acesse com suas credenciais corporativas</p>

        <?php $erro = Session::getFlash('erro'); ?>
        <?php if ($erro): ?>
        <div class="alert"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/login">
            <div class="form-group">
                <label>E-mail</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="seu@email.com" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label>Senha</label>
                <div class="input-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="senha" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Entrar
            </button>
        </form>

        <div class="demo-creds">
            <p><strong>Acesso demo:</strong></p>
            <p>Admin: <strong>admin@sistema.com</strong> / <strong>password</strong></p>
            <p>Gerente: <strong>joao@sistema.com</strong> / <strong>password</strong></p>
        </div>
    </div>
</div>
</body>
</html>
