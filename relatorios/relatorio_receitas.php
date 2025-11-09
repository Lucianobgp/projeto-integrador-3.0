<?php
    session_start();
    $idUsuario = $_SESSION['id_cad_usuario'] ?? null;
    if (! $idUsuario) {
        header("location: ../index.php?pagina=login");
        exit;
    }

    include_once __DIR__ . '/../model/Conexao.class.php';
    $con = new Conexao();
    $pdo = $con->conectar();

    $meses = [
        1 => 'Janeiro', 2   => 'Fevereiro', 3 => 'Março', 4     => 'Abril',
        5 => 'Maio', 6      => 'Junho', 7     => 'Julho', 8     => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11  => 'Novembro', 12 => 'Dezembro',
    ];

    $mes = isset($_GET['mes']) ? (int) $_GET['mes'] : date('n');
    $ano = isset($_GET['ano']) ? (int) $_GET['ano'] : date('Y');

    $sql = "SELECT l.desc_lanc, l.data_venc, l.valor_lanc, p.desc_plano
        FROM tb_lancamento l
        INNER JOIN tb_cad_plano p ON p.id_cad_plano = l.id_cad_plano
        WHERE l.id_cad_usuario = :idUsuario
          AND l.id_cad_tipo = 1
          AND MONTH(l.data_venc) = :mes
          AND YEAR(l.data_venc) = :ano
        ORDER BY l.data_venc ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':idUsuario', $idUsuario, PDO::PARAM_INT);
    $stmt->bindValue(':mes', $mes, PDO::PARAM_INT);
    $stmt->bindValue(':ano', $ano, PDO::PARAM_INT);
    $stmt->execute();
    $receitas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total = array_sum(array_column($receitas, 'valor_lanc'));
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Relatório de Recebimentos - <?php echo $meses[$mes]?>/<?php echo $ano?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body style="background-color:#f8f9fa; font-family:'Segoe UI',sans-serif;">

<div class="container py-4">

    <!-- Cabeçalho -->
    <div class="position-relative mb-4" style="background-color:#7c3aed; color:#ffd700; padding:12px; border-radius:10px;">
        <h3 class="text-center mb-0" style="font-weight:normal;">
            Relatório de Recebimentos - <?php echo $meses[$mes]?> / <?php echo $ano?>
        </h3>
    </div>

    <?php if ($receitas): ?>
    <table class="table table-bordered table-striped shadow-sm">
        <thead style="background-color:#7c3aed; color:#ffd700;">
            <tr>
                <th class="text-center" style="background-color:#4a7df0; color:#fff;">Descrição</th>
                <th class="text-center" style="background-color:#4a7df0; color:#fff;">Plano</th>
                <th class="text-center" style="background-color:#4a7df0; color:#fff;">Data</th>
                <th class="text-center" style="background-color:#4a7df0; color:#fff;">Valor (R$)</th>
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
                <td colspan="3" class="text-end" style="font-weight:bold;background-color:#4a7df0; color:#fff;">Total:</td>
                <td class="text-end" style="font-weight:bold;background-color:#4a7df0; color:#fff;">
                    R$ <?php echo number_format($total, 2, ',', '.')?>
                </td>
            </tr>
        </tfoot>
    </table>
    <?php else: ?>
    <div class="alert alert-info text-center" style="background-color:#e9d8fd; color:#4B0082;">
        Nenhum recebimento encontrado para este mês.
    </div>
    <?php endif; ?>

</div>
</body>
</html>
