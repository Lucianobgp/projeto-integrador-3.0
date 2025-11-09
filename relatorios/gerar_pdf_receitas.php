<?php
/**
 * Gerador de PDF para Relatório de Receitas
 *
 * Este script utiliza a biblioteca Dompdf para criar um arquivo PDF
 * com o relatório de receitas de um usuário para um determinado mês e ano.
 */

// Carrega o autoloader do Composer para incluir as dependências, como o Dompdf.
require_once __DIR__ . '/../vendor/autoload.php';

// Usa as classes necessárias do Dompdf.
use Dompdf\Dompdf;
use Dompdf\Options;

// Define o fuso horário para garantir que a data de geração seja correta.
date_default_timezone_set('America/Sao_Paulo');

// =================================================================
// VALIDAÇÃO E CONFIGURAÇÃO INICIAL
// =================================================================

// Inicia a sessão para obter os dados do usuário logado.
session_start();
$idUsuario = $_SESSION['id_cad_usuario'] ?? null;
// Se não houver um usuário logado, redireciona para a página de login.
if (! $idUsuario) {
    header("location: ../index.php?pagina=login");
    exit;
}

// Inclui e instancia a conexão com o banco de dados.
include_once __DIR__ . '/../model/Conexao.class.php';
$con = new Conexao();
$pdo = $con->conectar();

// Array para mapear o número do mês ao seu nome em português.
$meses = [
    1 => 'Janeiro', 2   => 'Fevereiro', 3 => 'Março', 4     => 'Abril',
    5 => 'Maio', 6      => 'Junho', 7     => 'Julho', 8     => 'Agosto',
    9 => 'Setembro', 10 => 'Outubro', 11  => 'Novembro', 12 => 'Dezembro',
];

// Obtém o mês e o ano dos parâmetros da URL, usando o mês/ano atual como padrão.
$mes = isset($_GET['mes']) ? (int) $_GET['mes'] : date('n');
$ano = isset($_GET['ano']) ? (int) $_GET['ano'] : date('Y');

// =================================================================
// BUSCA DE DADOS
// =================================================================

// SQL para buscar os lançamentos de receita (id_cad_tipo = 1) do usuário no período.
$sql = "SELECT l.desc_lanc, l.data_venc, l.valor_lanc, p.desc_plano
        FROM tb_lancamento l
        INNER JOIN tb_cad_plano p ON p.id_cad_plano = l.id_cad_plano
        WHERE l.id_cad_usuario = :idUsuario
          AND l.id_cad_tipo = 1 -- Filtra apenas receitas
          AND MONTH(l.data_venc) = :mes -- Filtra pelo mês
          AND YEAR(l.data_venc) = :ano -- Filtra pelo ano
        ORDER BY l.data_venc ASC";

// Prepara e executa a consulta de forma segura.
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':idUsuario', $idUsuario, PDO::PARAM_INT);
$stmt->bindValue(':mes', $mes, PDO::PARAM_INT);
$stmt->bindValue(':ano', $ano, PDO::PARAM_INT);
$stmt->execute();
$receitas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcula o valor total das receitas.
$total = array_sum(array_column($receitas, 'valor_lanc'));

// Obtém a data e hora atuais para registrar no rodapé do PDF.
$dataHoraGeracao = date('d/m/Y H:i:s');

// =================================================================
// MONTAGEM DO HTML PARA O PDF
// =================================================================

$html = '
<html>
<head>
    <meta charset="UTF-8">
    <style>
        /* Define as margens da página e o posicionamento do cabeçalho e rodapé */
        @page { margin: 130px 25px 50px 25px; }
        .header { position: fixed; top: -100px; left: 0px; right: 0px; height: 100px; text-align: center; }
        .footer { position: fixed; bottom: -30px; left: 0px; right: 0px; height: 30px; text-align: left; font-size: 10px; color: #666; }
    </style>
</head>
<body style="font-family:DejaVu Sans, sans-serif; font-size:12px; color:#333;">
    <!-- Cabeçalho Fixo -->
    <div class="header">
        <h2 style="text-align:center; background-color:#7c3aed; color:#ffd700; padding:10px; border-radius:8px;">
            Relatório de Recebimentos - ' . $meses[$mes] . ' / ' . $ano . '
        </h2>
    </div>

    <!-- Rodapé Fixo -->
    <div class="footer">
        Gerado em: ' . $dataHoraGeracao . '
    </div>

    <!-- Conteúdo Principal -->
    <main>';

// Verifica se existem receitas para exibir.
if ($receitas) {
    // Monta a tabela de receitas.
    $html .= '<table style="width:100%; border-collapse:collapse; margin-top:0px;">
        <thead>
            <tr style="background-color:#4a7df0; color:white; text-align:left;">
                <th style="padding:8px; border:1px solid #ccc; text-align:center;">Descrição</th>
                <th style="padding:8px; border:1px solid #ccc; text-align:center;">Plano</th>
                <th style="padding:8px; border:1px solid #ccc; text-align:center;">Data</th>
                <th style="padding:8px; border:1px solid #ccc; text-align:center;">Valor (R$)</th>
            </tr>
        </thead>
        <tbody>';
    // Itera sobre cada receita e adiciona uma linha na tabela.
    foreach ($receitas as $r) {
        $html .= '<tr>
            <td style="padding:6px; border:1px solid #ccc;">' . htmlspecialchars($r['desc_lanc']) . '</td>
            <td style="padding:6px; border:1px solid #ccc;">' . htmlspecialchars($r['desc_plano']) . '</td>
            <td style="padding:6px; border:1px solid #ccc; text-align:center;">' . date('d/m/Y', strtotime($r['data_venc'])) . '</td>
            <td style="padding:6px; border:1px solid #ccc; text-align:right;">' . number_format($r['valor_lanc'], 2, ',', '.') . '</td>
        </tr>';
    }
    // Adiciona o rodapé da tabela com o total.
    $html .= '</tbody>
        <tfoot>
            <tr style="background-color:#4a7df0; color:white;">
                <td colspan="3" style="text-align:right; padding:8px; color:#fff; font-weight:bold;">Total:</td>
                <td style="text-align:right; padding:8px; color:#fff; font-weight:bold;">
                    R$ ' . number_format($total, 2, ',', '.') . '
                </td>
            </tr>
        </tfoot>
    </table>';
} else {
    // Exibe uma mensagem caso não haja receitas.
    $html .= '<p style="text-align:center; margin-top:20px;">Nenhum recebimento encontrado para este mês.</p>';
}

$html .= '</main></body></html>';

// =================================================================
// RENDERIZAÇÃO DO PDF
// =================================================================

// Configura as opções do Dompdf, habilitando o PHP para scripts de paginação.
$options = new Options();
$options->set('isPhpEnabled', true);
$dompdf = new Dompdf($options);

// Carrega o HTML, define o tamanho e a orientação do papel e renderiza.
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Adiciona o número da página no rodapé de cada página.
$canvas = $dompdf->get_canvas();
$canvas->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) {
    $text  = "Página $pageNumber de $pageCount";
    $font  = $fontMetrics->get_font("DejaVu Sans", "normal");
    $size  = 10;
    $width = $fontMetrics->getTextWidth($text, $font, $size);
    $canvas->text($canvas->get_width() - $width - 25, 15, $text, $font, $size, [0.4, 0.4, 0.4]);
});

// Envia o PDF gerado para o navegador.
// 'Attachment' => false faz com que o PDF seja exibido no navegador em vez de ser baixado.
$dompdf->stream('Relatorio_Receitas_' . $mes . '_' . $ano . '.pdf', ['Attachment' => false]);
exit;
