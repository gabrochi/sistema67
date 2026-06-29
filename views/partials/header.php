<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Sistema Corporativo' ?> — Corporativo 67</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #1e3a5f;
            --primary-light: #2d5282;
            --primary-dark: #132740;
            --accent: #3b82f6;
            --accent-hover: #2563eb;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #06b6d4;
            --bg: #f0f4f8;
            --surface: #ffffff;
            --surface2: #f8fafc;
            --border: #e2e8f0;
            --text: #1e293b;
            --text-muted: #64748b;
            --sidebar-w: 260px;
            --header-h: 64px;
            --radius: 12px;
            --shadow: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,.1), 0 2px 4px -1px rgba(0,0,0,.06);
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--primary);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 100;
            transition: transform .3s ease;
        }
        .sidebar-logo {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,.1);
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-logo .logo-icon {
            width: 36px; height: 36px;
            background: var(--accent);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 16px; font-weight: 700;
        }
        .sidebar-logo span { color: white; font-size: 18px; font-weight: 700; letter-spacing: -.3px; }
        .sidebar-logo small { color: rgba(255,255,255,.5); font-size: 11px; display: block; }

        .sidebar-nav { padding: 16px 0; flex: 1; }
        .nav-section { padding: 8px 24px 4px; font-size: 10px; font-weight: 600; color: rgba(255,255,255,.35); text-transform: uppercase; letter-spacing: 1px; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 24px; color: rgba(255,255,255,.7); text-decoration: none; font-size: 14px; font-weight: 500; transition: all .2s; border-left: 3px solid transparent; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,.08); color: white; border-left-color: var(--accent); }
        .nav-item i { width: 18px; text-align: center; font-size: 15px; }

        .sidebar-user {
            padding: 16px 24px;
            border-top: 1px solid rgba(255,255,255,.1);
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-user .avatar {
            width: 36px; height: 36px; border-radius: 50%; object-fit: cover;
            background: var(--accent); display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 600; font-size: 14px; flex-shrink: 0;
        }
        .sidebar-user .user-info { flex: 1; min-width: 0; }
        .sidebar-user .user-name { color: white; font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-user .user-role { color: rgba(255,255,255,.5); font-size: 11px; }
        .sidebar-user a { color: rgba(255,255,255,.5); font-size: 14px; }
        .sidebar-user a:hover { color: white; }

        /* ── MAIN ── */
        .main { margin-left: var(--sidebar-w); flex: 1; min-height: 100vh; display: flex; flex-direction: column; }

        .topbar {
            height: var(--header-h);
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .topbar h1 { font-size: 18px; font-weight: 600; color: var(--text); }
        .topbar .breadcrumb { font-size: 13px; color: var(--text-muted); }
        .menu-toggle { display: none; background: none; border: none; font-size: 20px; cursor: pointer; color: var(--text-muted); }

        .content { padding: 24px; flex: 1; }

        /* ── CARDS ── */
        .card { background: var(--surface); border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--border); }
        .card-header { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-header h3 { font-size: 15px; font-weight: 600; color: var(--text); }
        .card-body { padding: 20px; }

        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: var(--surface); border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow); border: 1px solid var(--border); display: flex; align-items: center; gap: 16px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .stat-icon.blue { background: #eff6ff; color: #3b82f6; }
        .stat-icon.green { background: #f0fdf4; color: #10b981; }
        .stat-icon.orange { background: #fff7ed; color: #f59e0b; }
        .stat-icon.purple { background: #faf5ff; color: #8b5cf6; }
        .stat-value { font-size: 26px; font-weight: 700; color: var(--text); line-height: 1; }
        .stat-label { font-size: 13px; color: var(--text-muted); margin-top: 2px; }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px; }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        thead th { padding: 10px 14px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: var(--text-muted); border-bottom: 1px solid var(--border); background: var(--surface2); }
        tbody td { padding: 12px 14px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: var(--surface2); }

        /* ── BADGES ── */
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 100px; font-size: 11px; font-weight: 600; }
        .badge-admin { background: #eff6ff; color: #1d4ed8; }
        .badge-gerente { background: #f0fdf4; color: #15803d; }
        .badge-operador { background: #f8fafc; color: #475569; }
        .badge-ativo { background: #f0fdf4; color: #15803d; }
        .badge-inativo { background: #fef2f2; color: #b91c1c; }

        /* ── BUTTONS ── */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; text-decoration: none; border: none; transition: all .15s; }
        .btn-primary { background: var(--accent); color: white; }
        .btn-primary:hover { background: var(--accent-hover); }
        .btn-success { background: var(--success); color: white; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: #dc2626; }
        .btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover { background: var(--border); }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-icon { padding: 6px; border-radius: 6px; }

        /* ── FORMS ── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: 13px; font-weight: 500; color: var(--text); }
        input, select, textarea {
            padding: 9px 12px; border: 1px solid var(--border); border-radius: 8px;
            font-size: 14px; font-family: inherit; color: var(--text);
            background: var(--surface); transition: border-color .15s;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(59,130,246,.1); }
        .form-hint { font-size: 12px; color: var(--text-muted); }

        /* ── ALERTS ── */
        .alert { padding: 12px 16px; border-radius: 8px; font-size: 14px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .alert-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-danger  { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        /* ── FILTERS ── */
        .filters { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; }
        .filters input, .filters select { min-width: 160px; }

        /* ── AVATAR ── */
        .user-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
        .user-avatar-placeholder { width: 32px; height: 32px; border-radius: 50%; background: var(--accent); display: inline-flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: 600; }

        /* ── OVERLAY ── */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 99; }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main { margin-left: 0; }
            .menu-toggle { display: block; }
            .grid-2 { grid-template-columns: 1fr; }
            .form-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            .stat-grid { grid-template-columns: 1fr 1fr; }
            .content { padding: 16px; }
            .filters { flex-direction: column; }
            .filters input, .filters select { width: 100%; }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="overlay" onclick="closeSidebar()"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">C</div>
        <div>
            <span>Corporativo 67</span>
            <small>Gestão Corporativa</small>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Principal</div>
        <a href="<?= BASE_URL ?>/dashboard" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'dashboard') ? 'active' : '' ?>">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>

        <div class="nav-section">Gestão</div>
        <a href="<?= BASE_URL ?>/usuarios" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'usuario') ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Usuários
        </a>
        <?php if (Session::isGerente()): ?>
        <a href="<?= BASE_URL ?>/departamentos" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'departamento') ? 'active' : '' ?>">
            <i class="fas fa-building"></i> Departamentos
        </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-user">
        <?php $u = Session::usuarioLogado(); ?>
        <?php if ($u['foto']): ?>
            <img src="<?= UPLOAD_URL . htmlspecialchars($u['foto']) ?>" class="avatar" alt="">
        <?php else: ?>
            <div class="avatar"><?= strtoupper(substr($u['nome'], 0, 1)) ?></div>
        <?php endif; ?>
        <div class="user-info">
            <div class="user-name"><?= htmlspecialchars($u['nome']) ?></div>
            <div class="user-role"><?= ucfirst($u['nivel']) ?></div>
        </div>
        <a href="<?= BASE_URL ?>/logout" title="Sair"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</aside>

<div class="main">
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <div>
                <h1><?= $pageTitle ?? 'Corporativo 67' ?></h1>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
            <span style="font-size:13px;color:var(--text-muted);"><?= date('d/m/Y') ?></span>
        </div>
    </header>

    <main class="content">
<?php
$sucesso = Session::getFlash('sucesso');
$erro    = Session::getFlash('erro');
if ($sucesso): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($sucesso) ?></div><?php endif;
if ($erro):    ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($erro) ?></div><?php endif;
?>
