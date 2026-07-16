<?php
include ('../partials/head.php');

$data_inicio = isset($_GET['data_inicio']) ? $_GET['data_inicio'] : date('Y-m-d');
$data_fim = isset($_GET['data_fim']) ? $_GET['data_fim'] : date('Y-m-d');

$data_inicio_sql = $data_inicio . ' 00:00:00';
$data_fim_sql    = $data_fim . ' 23:59:59';

$params = [$data_inicio_sql, $data_fim_sql];

$urlHoje = http_build_query([
    'data_inicio' => date('Y-m-d'),
    'data_fim' => date('Y-m-d')
]);

$sql = "
SELECT
    l.ip,
    l.id_user,
    u.name,
    u.ramal,
    u.fila,
    l.datahoralogin,
    l.datahoralogout,
    l.motivo,
    CASE
        WHEN l.datahoralogout IS NULL THEN 'ONLINE'
        ELSE 'OFFLINE'
    END AS status
FROM user_login l
LEFT JOIN `user` u
    ON u.id = l.id_user
WHERE l.datahoralogin BETWEEN ? AND ?
    AND l.eccp = 'S'
ORDER BY l.ip, l.datahoralogin DESC
";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Erro no prepare: " . mysqli_error($con));
}

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $data_inicio_sql,
    $data_fim_sql
);

if (!mysqli_stmt_execute($stmt)) {
    die("Erro Execute: " . mysqli_stmt_error($stmt));
}

mysqli_stmt_bind_result(
    $stmt,
    $ip,
    $id_user,
    $name,
    $ramal,
    $fila,
    $datahoralogin,
    $datahoralogout,
    $motivo,
    $status
);

$dados = [];
$totalIps = 0;
$totalOnline = 0;
$totalOffline = 0;

while (mysqli_stmt_fetch($stmt)) {

    $dados[] = array(
        'ip'              => $ip,
        'id_user'         => $id_user,
        'name'            => $name,
        'ramal'           => $ramal,
        'fila'            => $fila,
        'datahoralogin'   => $datahoralogin,
        'datahoralogout'  => $datahoralogout,
        'motivo'          => $motivo,
        'status'          => $status
    );

    $totalIps++;

    if ($row['status'] === 'ONLINE') {
        $totalOnline++;
    } else {
        $totalOffline++;
    }
}

mysqli_stmt_close($stmt);
?>

<style>
    * { box-sizing: border-box; }

    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        color: #333;
    }

    .dashboard-situacao-ip {
        width: 100%;
        max-width: none;
        padding-top: 24px;
    }

    .topo { margin-bottom: 20px; }

    .topo h1 {
        margin: 0;
        font-size: 28px;
        color: #222;
    }

    .topo p {
        margin: 6px 0 0;
        color: #666;
        font-size: 14px;
    }

    .filtro-box,
    .cards-ranking-box {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        width: 100%;
    }

    .filtro-box { padding: 18px 20px; }

    .filtro-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: end;
    }

    .filtro-item label {
        display: block;
        font-size: 13px;
        color: #666;
        margin-bottom: 6px;
        font-weight: bold;
    }

    .filtro-item input {
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        min-width: 180px;
    }

    .filtro-botoes {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-filtrar,
    .btn-hoje,
    .btn-fila {
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-filtrar {
        background: #1f3c88;
        color: #fff;
    }

    .btn-hoje {
        background: #e9ecef;
        color: #333;
    }

    .btn-fila {
        background: #fff;
        border-color: #d6dbe7;
        color: #1f3c88;
    }

    .btn-fila.active {
        background: #1f3c88;
        border-color: #1f3c88;
        color: #fff;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
        width: 100%;
    }

    .card {
        min-width: 0;
        background: #fff;
        border-radius: 12px;
        padding: 18px 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        border-left: 5px solid #1f3c88;
    }

    .card.online { border-left-color: #00a65a; }
    .card.offline { border-left-color: #d9534f; }

    .card .titulo {
        font-size: 14px;
        color: #666;
        margin-bottom: 10px;
    }

    .card .valor {
        font-size: 30px;
        font-weight: bold;
        color: #1f3c88;
    }

    .card.online .valor { color: #00a65a; }
    .card.offline .valor { color: #d9534f; }

    .card .subtexto {
        margin-top: 8px;
        color: #777;
        font-size: 13px;
    }

    .cards-ranking-box .header {
        padding: 18px 20px;
        border-bottom: 1px solid #e9ecef;
        font-size: 18px;
        font-weight: bold;
        color: #222;
    }

    .cards-ranking-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
        padding: 20px;
    }

    .ranking-card {
        background: #f8f9fb;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 16px;
        transition: 0.2s ease;
    }

    .ranking-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .ranking-nome {
        font-size: 17px;
        font-weight: bold;
        color: #222;
        margin-bottom: 8px;
    }

    .ranking-id {
        font-size: 13px;
        color: #666;
        margin-bottom: 6px;
    }

    .ranking-total {
        font-size: 15px;
        font-weight: bold;
        color: #1f3c88;
        margin-top: 8px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .status-online {
        background: #e6f8ee;
        color: #008f4c;
    }

    .status-offline {
        background: #fdeaea;
        color: #c9302c;
    }

    .ramal-link {
        background: transparent;
        border: none;
        color: #1f3c88;
        font-weight: 700;
        padding: 0;
        cursor: pointer;
        text-decoration: underline;
    }

    .ramal-link:hover,
    .ramal-link:focus {
        color: #15316f;
        outline: none;
    }

    .ramal-detalhes {
        display: none;
        margin-top: 14px;
        padding: 14px;
        border-radius: 12px;
        background: #eef4ff;
        border: 1px solid #d6e1ff;
    }

    .ramal-detalhes.visible {
        display: block;
    }

    .detalhe-item {
        margin-bottom: 8px;
        color: #444;
        font-size: 14px;
    }

    .detalhe-item span {
        font-weight: 600;
        color: #1f3c88;
    }

    .luz {
        width: 12px;
        height: 12px;
        display: inline-block;
        border-radius: 50%;
    }

    .luz-verde {
        background: #00c853;
        box-shadow: 0 0 8px #00c853;
    }

    .luz-vermelha {
        background: #d50000;
        box-shadow: 0 0 8px #d50000;
    }

    .sem-dados {
        padding: 30px;
        text-align: center;
        color: #777;
        font-size: 15px;
    }

    @media (min-width: 1200px) {
        .cards-ranking-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .dashboard-situacao-ip {
            padding-top: 16px;
        }

        .cards {
            grid-template-columns: 1fr;
        }

        .cards-ranking-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div id="layoutSidenav_content">
<main class="container-fluid px-4 dashboard-situacao-ip">

    <div class="topo">
        <h1>Dashboard de Ramais</h1>
        <p>Situação dos Ramais = S no período selecionado.</p>
    </div>

    <div class="filtro-box">
        <form method="GET">
            <div class="filtro-grid">
                <div class="filtro-item">
                    <label for="data_inicio">Data início</label>
                    <input type="date" id="data_inicio" name="data_inicio" value="<?= htmlspecialchars($data_inicio) ?>">
                </div>

                <div class="filtro-item">
                    <label for="data_fim">Data fim</label>
                    <input type="date" id="data_fim" name="data_fim" value="<?= htmlspecialchars($data_fim) ?>">
                </div>

                <div class="filtro-botoes">
                    <button type="submit" class="btn-filtrar">Filtrar</button>
                    <a class="btn-hoje" href="?<?= htmlspecialchars($urlHoje) ?>">Hoje</a>
                </div>
            </div>
        </form>
    </div>

    <div class="cards">
        <div class="card">
            <div class="titulo">Total de Ramais</div>
            <div class="valor"><?= $totalIps ?></div>
            <div class="subtexto">Ramais encontrados no período</div>
        </div>

        <div class="card online">
            <div class="titulo">Ramais Online</div>
            <div class="valor"><?= $totalOnline ?></div>
            <div class="subtexto">Com logout em aberto</div>
        </div>

        <div class="card offline">
            <div class="titulo">Ramais Offline</div>
            <div class="valor"><?= $totalOffline ?></div>
            <div class="subtexto">Com logout registrado</div>
        </div>
    </div>

    <div class="cards-ranking-box">
        <div class="header">Situação por Ramais</div>

        <?php if (!empty($dados)): ?>
            <div class="cards-ranking-grid">
                <?php foreach ($dados as $index => $item): ?>
                    <?php
                        $online = $item['status'] === 'ONLINE';
                        $classeStatus = $online ? 'status-online' : 'status-offline';
                        $classeLuz = $online ? 'luz-verde' : 'luz-vermelha';
                        $textoStatus = $online ? 'Online' : 'Offline';
                    ?>

                    <div class="ranking-card">
                        <div class="status-badge <?= $classeStatus ?>">
                            <div class="ranking-nome">Ramal: 
                                <button type="button" class="ramal-link" data-target="detalhes-<?= $index ?>"><?= htmlspecialchars($item['ramal']) ?></button>
                            </div>
                            <span class="luz <?= $classeLuz ?>"></span>
                            <?= $textoStatus ?>
                        </div>

                        <div class="ranking-id">
                            Usuário: <?= htmlspecialchars($item['name']) ?>
                        </div>

                        <div class="ramal-detalhes" id="detalhes-<?= $index ?>">
                            <div class="detalhe-item"><span>IP:</span> <?= htmlspecialchars($item['ip']) ?></div>
                            <div class="detalhe-item"><span>ID Usuario:</span> <?= htmlspecialchars($item['id_user']) ?></div>
                            <div class="detalhe-item"><span>Nome:</span> <?= htmlspecialchars($item['name']) ?></div>
                            <div class="detalhe-item"><span>Motivo:</span> <?= htmlspecialchars($item['motivo']) ?></div>
                            <div class="detalhe-item"><span>Login:</span> <?= htmlspecialchars($item['datahoralogin']) ?></div>
                            <div class="detalhe-item"><span>Logout:</span> <?= htmlspecialchars($item['datahoralogout']) ?></div>
                            <div class="detalhe-item"><span>Status:</span> <?= $textoStatus ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="sem-dados">Nenhum IP ECCP encontrado no período selecionado.</div>
        <?php endif; ?>
    </div>

</main>

<div class="row">&nbsp;</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.ramal-link').forEach(function(button) {
            button.addEventListener('click', function() {
                var targetId = this.getAttribute('data-target');
                var target = document.getElementById(targetId);
                if (!target) return;

                target.classList.toggle('visible');

                // Optionally collapse other detail panels
                document.querySelectorAll('.ramal-detalhes').forEach(function(panel) {
                    if (panel.id !== targetId) {
                        panel.classList.remove('visible');
                    }
                });
            });
        });
    });
</script>

<?php include('../partials/footer.php'); ?>

<?php
mysql_close($con);
?>
