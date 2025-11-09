<?php
/**
 * Gerador de PDF para Relatório de Saldo
 *
 * Este script utiliza a biblioteca Dompdf para criar um arquivo PDF
 * com o relatório consolidado de receitas, despesas e o saldo final
 * de um usuário para um determinado mês e ano.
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

// --- Busca de Receitas ---
// SQL para buscar os lançamentos de receita (id_cad_tipo = 1) do usuário no período.
$stmt = $pdo->prepare("SELECT desc_lanc, data_venc, valor_lanc, p.desc_plano
                       FROM tb_lancamento l
                       INNER JOIN tb_cad_plano p ON p.id_cad_plano = l.id_cad_plano
                       WHERE l.id_cad_usuario = :idUsuario
                         AND l.id_cad_tipo = 1 -- Filtra apenas receitas
                         AND MONTH(l.data_venc) = :mes -- Filtra pelo mês
                         AND YEAR(l.data_venc) = :ano -- Filtra pelo ano
                       ORDER BY data_venc ASC");
$stmt->bindValue(':idUsuario', $idUsuario);
$stmt->bindValue(':mes', $mes);
$stmt->bindValue(':ano', $ano);
$stmt->execute();
$receitas = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Calcula o valor total das receitas.
$totalReceitas = array_sum(array_column($receitas, 'valor_lanc'));

// --- Busca de Despesas ---
// SQL para buscar os lançamentos de despesa (id_cad_tipo = 2) do usuário no período.
$stmt = $pdo->prepare("SELECT desc_lanc, data_venc, valor_lanc, p.desc_plano
                       FROM tb_lancamento l
                       INNER JOIN tb_cad_plano p ON p.id_cad_plano = l.id_cad_plano
                       WHERE l.id_cad_usuario = :idUsuario
                         AND l.id_cad_tipo = 2 -- Filtra apenas despesas
                         AND MONTH(l.data_venc) = :mes -- Filtra pelo mês
                         AND YEAR(l.data_venc) = :ano -- Filtra pelo ano
                       ORDER BY data_venc ASC");
$stmt->bindValue(':idUsuario', $idUsuario);
$stmt->bindValue(':mes', $mes);
$stmt->bindValue(':ano', $ano);
$stmt->execute();
$despesas = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Calcula o valor total das despesas.
$totalDespesas = array_sum(array_column($despesas, 'valor_lanc'));

// Calcula o saldo final (receitas - despesas).
$saldo = $totalReceitas - $totalDespesas;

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
            Relatório de Saldo - ' . $meses[$mes] . ' / ' . $ano . '
        </h2>
    </div>

    <!-- Rodapé Fixo -->
    <div class="footer">
        Gerado em: ' . $dataHoraGeracao . '
    </div>

    <!-- Conteúdo Principal -->
    <main>';

// --- Tabela de Recebimentos ---
$html .= '<h3 style="color:#4a7df0;">Recebimentos</h3>';
if ($receitas) {
    $html .= '<table width="100%" border="1" cellspacing="0" cellpadding="5" style="border-collapse: collapse;">
                <thead style="background:#4a7df0; color:#fff;">
                    <tr>
                        <th>Descrição</th>
                        <th>Plano</th>
                        <th align="center">Data</th>
                        <th align="right">Valor (R$)</th>
                    </tr>
                </thead>
                <tbody>';
    foreach ($receitas as $r) {
        $html .= '<tr><td>' . htmlspecialchars($r['desc_lanc']) . '</td>
                      <td>' . htmlspecialchars($r['desc_plano']) . '</td>
                      <td align="center">' . date('d/m/Y', strtotime($r['data_venc'])) . '</td>
                      <td align="right">' . number_format($r['valor_lanc'], 2, ',', '.') . '</td></tr>';
    }
    $html .= '</tbody>
              <tfoot>
                  <tr>
                      <td colspan="3" align="right" style="background:#4a7df0; color:#fff;"><b>Total Recebimentos:</b></td>
                      <td align="right" style="background:#4a7df0; color:#fff;"><b style="color:#fff;">R$ ' . number_format($totalReceitas, 2, ',', '.') . '</b></td>
                  </tr>
              </tfoot>
            </table>';
} else {
    $html .= '<p>Nenhum recebimento encontrado.</p>';
}

// --- Tabela de Pagamentos ---
$html .= '<h3 style="color:#ea3333;">Pagamentos</h3>';
if ($despesas) {
    $html .= '<table width="100%" border="1" cellspacing="0" cellpadding="5" style="border-collapse: collapse;">
                <thead style="background:#ea3333; color:#fff;">
                    <tr>
                        <th>Descrição</th>
                        <th>Plano</th>
                        <th align="center">Data</th>
                        <th align="right">Valor (R$)</th>
                    </tr>
                </thead>
                <tbody>';
    foreach ($despesas as $d) {
        $html .= '<tr><td>' . htmlspecialchars($d['desc_lanc']) . '</td>
                      <td>' . htmlspecialchars($d['desc_plano']) . '</td>
                      <td align="center">' . date('d/m/Y', strtotime($d['data_venc'])) . '</td>
                      <td align="right">' . number_format($d['valor_lanc'], 2, ',', '.') . '</td></tr>';
    }
    $html .= '</tbody>
              <tfoot>
                  <tr>
                      <td colspan="3" align="right" style="background:#ea3333; color:#fff;"><b>Total Pagamentos:</b></td>
                      <td align="right" style="background:#ea3333; color:#fff;"><b style="color:#fff;">R$ ' . number_format($totalDespesas, 2, ',', '.') . '</b></td>
                  </tr>
              </tfoot>
            </table>';
} else {
    $html .= '<p>Nenhum pagamento encontrado.</p>';
}

// --- Bloco de Saldo Final ---
// NOTA: A cor de fundo é sempre verde, mesmo para saldos negativos.
$html .= '<h3 style="text-align:center; color:#fff; background-color:#198754; padding:10px; border-radius:8px;">
            Saldo: R$ ' . number_format($saldo, 2, ',', '.') . '
          </h3></main></body></html>';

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
$dompdf->stream('Relatorio_Saldo_' . $mes . '_' . $ano . '.pdf', ['Attachment' => false]);
exit;
