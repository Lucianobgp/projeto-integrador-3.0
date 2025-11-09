<?php
// index.php

// =========================================================================
// INICIALIZAÇÃO
// =========================================================================
ob_start();
session_start(); // inicia a sessão
//error_reporting(~E_ALL & ~E_NOTICE & ~E_WARNING);
include_once 'autoload.php';

$objController      = new Controller();
$pagina             = $_GET['pagina'] ?? 'login';
$mensagem           = '';
$resultado_consulta = [];

// =========================================================================
// LOGOUT
// =========================================================================
if ($pagina === 'sair') {
    require_once 'view/sair.php';
    exit;
}

// =========================================================================
// VALIDAÇÃO DE SESSÃO
// =========================================================================
// Páginas que não exigem login
$paginasPublicas = ['login', 'recuperar_senha', 'inserir_usuario', 'alterar_senha'];

// Se a página não for pública, validar sessão
if (! in_array($pagina, $paginasPublicas)) {
    $objController->validarSessao();
}

// =========================================================================
// ROTEAMENTO
// =========================================================================
include_once 'router.php';

// =========================================================================
// CARREGAMENTO INICIAL DE DADOS PARA PÁGINAS DE CONSULTA
// =========================================================================
// Se for uma página de consulta e não houver uma pesquisa (POST),
// carrega todos os dados para exibição imediata.
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    switch ($pagina) {
        case 'consultar_banco':
            $resultado_consulta = $objController->consultar_banco(null);
            break;
        case 'consultar_bandeira':
            $resultado_consulta = $objController->consultar_bandeira(null);
            break;
        case 'consultar_cartao':
            $resultado_consulta = $objController->consultar_cartao(null);
            break;
        case 'consultar_forma':
            $resultado_consulta = $objController->consultar_forma(null);
            break;
        case 'consultar_plano':
            $resultado_consulta = $objController->consultar_plano(null);
            break;
        case 'consultar_lancamento':
            $ano                = $_GET['ano'] ?? date('Y');
            $mes                = $_GET['mes'] ?? date('n');
            $desc_lanc          = $_GET['desc_lanc'] ?? null;
            $resultado_consulta = $objController->consultar_lancamento($desc_lanc, $ano, $mes);
            break;
    }
}

// Evita cache em páginas dinâmicas (formulários, consultas, etc.)
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Redireciona/Inclui a página correta
$objController->redirecionar($pagina);
