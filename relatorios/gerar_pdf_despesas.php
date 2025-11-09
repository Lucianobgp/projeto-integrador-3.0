<?php
require_once __DIR__ . '/../vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

date_default_timezone_set('America/Sao_Paulo');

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
          AND l.id_cad_tipo = 2
          AND MONTH(l.data_venc) = :mes
          AND YEAR(l.data_venc) = :ano
        ORDER BY l.data_venc ASC";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':idUsuario', $idUsuario, PDO::PARAM_INT);
$stmt->bindValue(':mes', $mes, PDO::PARAM_INT);
$stmt->bindValue(':ano', $ano, PDO::PARAM_INT);
$stmt->execute();
$despesas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = array_sum(array_column($despesas, 'valor_lanc'));

$dataHoraGeracao = date('d/m/Y H:i:s');

$html = '
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 130px 25px 50px 25px; }
        .header { position: fixed; top: -100px; left: 0px; right: 0px; height: 100px; text-align: center; }
        .footer { position: fixed; bottom: -30px; left: 0px; right: 0px; height: 30px; text-align: left; font-size: 10px; color: #666; }
    </style>
</head>
<body style="font-family:DejaVu Sans, sans-serif; font-size:12px; color:#333;">

    <div class="header">
        <h2 style="text-align:center; background-color:#7c3aed; color:#ffd700; padding:10px; border-radius:8px;">
            Relatório de Pagamentos - ' . $meses[$mes] . ' / ' . $ano . '
        </h2>
    </div>

    <div class="footer">
        Gerado em: ' . $dataHoraGeracao . '
    </div>

    <main>';

if ($despesas) {
    $html .= '<table style="width:100%; border-collapse:collapse; margin-top:0px;">
        <thead>
            <tr style="background-color:#ea3333; color:white; text-align:left;">
                <th style="padding:8px; border:1px solid #ccc; text-align:center;">Descrição</th>
                <th style="padding:8px; border:1px solid #ccc; text-align:center;">Plano</th>
                <th style="padding:8px; border:1px solid #ccc; text-align:center;">Data</th>
                <th style="padding:8px; border:1px solid #ccc; text-align:center;">Valor (R$)</th>
            </tr>
        </thead>
        <tbody>';
    foreach ($despesas as $d) {
        $html .= '<tr>
            <td style="padding:6px; border:1px solid #ccc;">' . htmlspecialchars($d['desc_lanc']) . '</td>
            <td style="padding:6px; border:1px solid #ccc;">' . htmlspecialchars($d['desc_plano']) . '</td>
            <td style="padding:6px; border:1px solid #ccc; text-align:center;">' . date('d/m/Y', strtotime($d['data_venc'])) . '</td>
            <td style="padding:6px; border:1px solid #ccc; text-align:right;">' . number_format($d['valor_lanc'], 2, ',', '.') . '</td>
        </tr>';
    }
    $html .= '</tbody>
        <tfoot>
            <tr style="background-color:#ea3333;">
                <td colspan="3" style="text-align:right; padding:8px; color:#fff; font-weight:bold;">Total:</td>
                <td style="text-align:right; padding:8px; color:#fff; font-weight:bold;">
                    R$ ' . number_format($total, 2, ',', '.') . '
                </td>
            </tr>
        </tfoot>
    </table>';
} else {
    $html .= '<p style="text-align:center; margin-top:20px;">Nenhum pagamento encontrado para este mês.</p>';
}

$html .= '</main></body></html>';

$options = new Options();
$options->set('isPhpEnabled', true);
$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$canvas = $dompdf->get_canvas();
$canvas->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) {
    $text  = "Página $pageNumber de $pageCount";
    $font  = $fontMetrics->get_font("DejaVu Sans", "normal");
    $size  = 10;
    $width = $fontMetrics->getTextWidth($text, $font, $size);
    $canvas->text($canvas->get_width() - $width - 25, 15, $text, $font, $size, [0.4, 0.4, 0.4]);
});

$dompdf->stream('Relatorio_Despesas_' . $mes . '_' . $ano . '.pdf', ['Attachment' => false]);
exit;
