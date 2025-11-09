<?php
    // ============================================================
    // relatorio_saldo.php
    // ============================================================

    // Inicia sessão
    session_start();
    $idUsuario = $_SESSION['id_cad_usuario'] ?? null;
    if (! $idUsuario) {
        header("location: ../index.php?pagina=login");
        exit;
    }

    // Conexão com o banco
    include_once __DIR__ . '/../model/Conexao.class.php';
    $con = new Conexao();
    $pdo = $con->conectar();

    // Meses em português
    $meses = [
        1 => 'Janeiro', 2   => 'Fevereiro', 3 => 'Março', 4     => 'Abril',
        5 => 'Maio', 6      => 'Junho', 7     => 'Julho', 8     => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11  => 'Novembro', 12 => 'Dezembro',
    ];

    // Pega mês e ano da URL
    $mes = isset($_GET['mes']) ? (int) $_GET['mes'] : date('n');
    $ano = isset($_GET['ano']) ? (int) $_GET['ano'] : date('Y');

    // ============================
    // BUSCAR RECEITAS
    // ============================
    $sqlReceitas = "SELECT l.desc_lanc, l.data_venc, l.valor_lanc, p.desc_plano
                FROM tb_lancamento l
                INNER JOIN tb_cad_plano p ON p.id_cad_plano = l.id_cad_plano
                WHERE l.id_cad_usuario = :idUsuario
                  AND l.id_cad_tipo = 1
                  AND MONTH(l.data_venc) = :mes
                  AND YEAR(l.data_venc) = :ano
                ORDER BY l.data_venc ASC";
    $stmtR = $pdo->prepare($sqlReceitas);
    $stmtR->bindValue(':idUsuario', $idUsuario, PDO::PARAM_INT);
    $stmtR->bindValue(':mes', $mes, PDO::PARAM_INT);
    $stmtR->bindValue(':ano', $ano, PDO::PARAM_INT);
    $stmtR->execute();
    $receitas      = $stmtR->fetchAll(PDO::FETCH_ASSOC);
    $totalReceitas = array_sum(array_column($receitas, 'valor_lanc'));

    // ============================
    // BUSCAR DESPESAS
    // ============================
    $sqlDespesas = "SELECT l.desc_lanc, l.data_venc, l.valor_lanc, p.desc_plano
                FROM tb_lancamento l
                INNER JOIN tb_cad_plano p ON p.id_cad_plano = l.id_cad_plano
                WHERE l.id_cad_usuario = :idUsuario
                  AND l.id_cad_tipo = 2
                  AND MONTH(l.data_venc) = :mes
                  AND YEAR(l.data_venc) = :ano
                ORDER BY l.data_venc ASC";
    $stmtD = $pdo->prepare($sqlDespesas);
    $stmtD->bindValue(':idUsuario', $idUsuario, PDO::PARAM_INT);
    $stmtD->bindValue(':mes', $mes, PDO::PARAM_INT);
    $stmtD->bindValue(':ano', $ano, PDO::PARAM_INT);
    $stmtD->execute();
    $despesas      = $stmtD->fetchAll(PDO::FETCH_ASSOC);
    $totalDespesas = array_sum(array_column($despesas, 'valor_lanc'));

    // ============================
    // CALCULAR SALDO
    // ============================
    $saldo = $totalReceitas - $totalDespesas;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Relatório de Saldo - <?php echo $meses[$mes]?>/<?php echo $ano?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body style="background-color:#f8f9fa; font-family:'Segoe UI',sans-serif;">

<div class="container py-4">

    <!-- Cabeçalho -->
    <div class="position-relative mb-4" style="background-color:#7c3aed; color:#ffd700; padding:12px; border-radius:10px;">
        <h3 class="text-center mb-0" style="font-weight:normal;">
            Relatório de Saldo - <?php echo $meses[$mes]?> / <?php echo $ano?>
        </h3>
    </div>

    <!-- Receitas -->
    <h5 class="mt-4" style="color:#4a7df0;"><i class="bi bi-arrow-up-circle"></i> Recebimentos</h5>
    <?php if ($receitas): ?>
    <table class="table table-bordered table-striped shadow-sm">
        <thead style="background-color:#7c3aed; color:#ffd700;">
            <tr class="text-center">
                <th style="background-color:#4a7df0; color:#fff;">Descrição</th>
                <th style="background-color:#4a7df0; color:#fff;">Plano</th>
                <th style="background-color:#4a7df0; color:#fff;">Data</th>
                <th style="background-color:#4a7df0; color:#fff;">Valor (R$)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($receitas as $r): ?>
            <tr>
                <td><?php echo htmlspecialchars($r['desc_lanc'])?></td>
                <td><?php echo htmlspecialchars($r['desc_plano'])?></td>
                <td class="text-center"><?php echo date('d/m/Y', strtotime($r['data_venc']))?></td>
                <td class="text-end"><?php echo number_format($r['valor_lanc'], 2, ',', '.')?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background-color:#7c3aed; color:#ffd700;">
                <td colspan="3" class="text-end fw-bold" style="background-color:#4a7df0; color:#fff;">Total de Recebimentos:</td>
                <td class="text-end fw-bold" style="background-color:#4a7df0; color:#fff;">R$ <?php echo number_format($totalReceitas, 2, ',', '.')?></td>
            </tr>
        </tfoot>
    </table>
    <?php else: ?>
        <div class="alert" style="background-color:#e9d8fd; color:#4B0082;">Nenhum recebimento encontrado.</div>
    <?php endif; ?>

    <!-- Despesas -->
    <h5 class="mt-5" style="color:#ea3333;"><i class="bi bi-arrow-down-circle"></i> Pagamentos</h5>
    <?php if ($despesas): ?>
    <table class="table table-bordered table-striped shadow-sm">
        <thead style="background-color:#7c3aed; color:#ffd700;">
            <tr class="text-center">
                <th style="background-color:#ea3333; color:#fff;">Descrição</th>
                <th style="background-color:#ea3333; color:#fff;">Plano</th>
                <th style="background-color:#ea3333; color:#fff;">Data</th>
                <th style="background-color:#ea3333; color:#fff;">Valor (R$)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($despesas as $d): ?>
            <tr>
                <td><?php echo htmlspecialchars($d['desc_lanc'])?></td>
                <td><?php echo htmlspecialchars($d['desc_plano'])?></td>
                <td class="text-center"><?php echo date('d/m/Y', strtotime($d['data_venc']))?></td>
                <td class="text-end"><?php echo number_format($d['valor_lanc'], 2, ',', '.')?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background-color:#7c3aed; color:#ffd700;">
                <td colspan="3" class="text-end fw-bold" style="background-color:#ea3333; color:#fff;">Total de Pagamentos:</td>
                <td class="text-end fw-bold" style="background-color:#ea3333; color:#fff;">R$ <?php echo number_format($totalDespesas, 2, ',', '.')?></td>
            </tr>
        </tfoot>
    </table>
    <?php else: ?>
        <div class="alert" style="background-color:#e9d8fd; color:#4B0082;">Nenhum pagamento encontrado.</div>
    <?php endif; ?>

    <!-- SALDO FINAL -->
    <div class="mt-4 p-3 text-center fw-bold rounded shadow-sm"
         style="background-color:<?php echo $saldo >= 0 ? '#009929' : '#009929'?>; font-size:1.2rem; color:<?php echo $saldo >= 0 ? '#fff' : '#fff'?>;">
        Saldo do mês:
        <span>
            R$ <?php echo number_format($saldo, 2, ',', '.')?>
        </span>
    </div>

</div>
</body>
</html>
