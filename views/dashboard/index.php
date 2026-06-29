<?php $pageTitle = 'Dashboard'; require_once __DIR__ . '/../partials/header.php'; ?>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div>
            <div class="stat-value"><?= $totalUsuarios ?></div>
            <div class="stat-label">Total de Usuários</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-building"></i></div>
        <div>
            <div class="stat-value"><?= $totalDepartamentos ?></div>
            <div class="stat-label">Departamentos</div>
        </div>
    </div>
    <?php
    $admins = 0; $gerentes = 0; $operadores = 0;
    foreach ($porNivel as $n) {
        if ($n['nivel'] === 'admin') $admins = $n['total'];
        if ($n['nivel'] === 'gerente') $gerentes = $n['total'];
        if ($n['nivel'] === 'operador') $operadores = $n['total'];
    }
    ?>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-user-tie"></i></div>
        <div>
            <div class="stat-value"><?= $admins + $gerentes ?></div>
            <div class="stat-label">Admins / Gerentes</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-user-cog"></i></div>
        <div>
            <div class="stat-value"><?= $operadores ?></div>
            <div class="stat-label">Operadores</div>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-chart-doughnut" style="color:var(--accent);margin-right:6px"></i>Usuários por Nível</h3></div>
        <div class="card-body" style="display:flex;justify-content:center;align-items:center;min-height:220px;">
            <canvas id="chartNivel" width="220" height="220"></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-chart-bar" style="color:var(--success);margin-right:6px"></i>Usuários por Departamento</h3></div>
        <div class="card-body" style="min-height:220px;">
            <canvas id="chartDep" height="200"></canvas>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3><i class="fas fa-chart-line" style="color:var(--warning);margin-right:6px"></i>Crescimento de Usuários (últimos 6 meses)</h3></div>
    <div class="card-body">
        <canvas id="chartCrescimento" height="100"></canvas>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-history" style="color:var(--text-muted);margin-right:6px"></i>Atividade Recente</h3>
        <a href="<?= BASE_URL ?>/usuarios" class="btn btn-secondary btn-sm">Ver usuários</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Ação</th><th>Usuário</th><th>IP</th><th>Data/Hora</th></tr></thead>
            <tbody>
                <?php foreach ($logsRecentes as $log): ?>
                <tr>
                    <td><?= htmlspecialchars($log['acao']) ?></td>
                    <td><?= htmlspecialchars($log['usuario_nome'] ?? '—') ?></td>
                    <td><code style="font-size:12px"><?= htmlspecialchars($log['ip']) ?></code></td>
                    <td style="color:var(--text-muted);font-size:13px"><?= date('d/m/Y H:i', strtotime($log['criado_em'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($logsRecentes)): ?>
                <tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:24px">Nenhuma atividade registrada.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const nivelData = <?= json_encode(array_column($porNivel, 'total')) ?>;
const nivelLabels = <?= json_encode(array_map(fn($n) => ucfirst($n['nivel']), $porNivel)) ?>;
new Chart(document.getElementById('chartNivel'), {
    type: 'doughnut',
    data: {
        labels: nivelLabels,
        datasets: [{ data: nivelData, backgroundColor: ['#1e3a5f','#3b82f6','#93c5fd'], borderWidth: 0 }]
    },
    options: { plugins: { legend: { position: 'bottom' } }, cutout: '65%' }
});

const depLabels = <?= json_encode(array_column($porDepartamento, 'nome')) ?>;
const depData   = <?= json_encode(array_map(fn($d) => (int)$d['total'], $porDepartamento)) ?>;
new Chart(document.getElementById('chartDep'), {
    type: 'bar',
    data: {
        labels: depLabels,
        datasets: [{ label: 'Usuários', data: depData, backgroundColor: '#3b82f6', borderRadius: 6 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

const crescLabels = <?= json_encode(array_column($crescimento, 'mes')) ?>;
const crescData   = <?= json_encode(array_map(fn($d) => (int)$d['total'], $crescimento)) ?>;
new Chart(document.getElementById('chartCrescimento'), {
    type: 'line',
    data: {
        labels: crescLabels,
        datasets: [{ label: 'Novos Usuários', data: crescData, borderColor: '#f59e0b', backgroundColor: 'rgba(245,158,11,.1)', fill: true, tension: .4, pointRadius: 5, pointBackgroundColor: '#f59e0b' }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
