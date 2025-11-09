<?php
// router.php
// ============================================================================
// Rotas de ação POST - Usando apenas a instância $objController do index.php
// ============================================================================

// ===============================LOGIN==============================
if (isset($_POST['login'])) {
    $email = htmlspecialchars($_POST['email']);
    $senha = htmlspecialchars($_POST['senha']);
    $objController->validar_login($email, $senha);
}

// ===============================RECUPERAR SENHA==============================
if (isset($_POST['recuperar_senha'])) {
    global $mensagem, $pagina;

    $email = htmlspecialchars($_POST['email'] ?? '');

    if (empty($email)) {
        include_once 'view/recuperar_senha.php';
        $objController->mostrarMensagem("Erro: Por favor, informe um endereço de e-mail.");
        exit;
    }

    $mensagem = $objController->recuperarSenha($email);

    if (strpos($mensagem, 'Sucesso:') !== false) {
        include_once 'view/recuperar_senha.php';
        $objController->mostrarMensagem($mensagem, 'index.php?pagina=login');
        exit;
    } else {
        include_once 'view/recuperar_senha.php';
        $objController->mostrarMensagem($mensagem);
        exit;
    }
}

// ===============================BANCO==============================
// Inserir Banco (PRG)
if (isset($_POST['inserir_banco'])) {
    $nome_banco  = htmlspecialchars($_POST['nome_banco']);
    $num_agencia = htmlspecialchars($_POST['num_agencia']);
    $num_conta   = htmlspecialchars($_POST['num_conta']);

    if ($objController->inserir_banco($nome_banco, $num_agencia, $num_conta)) {
        header("Location: index.php?pagina=consultar_banco&msg=cadastrado");
    } else {
        header("Location: index.php?pagina=consultar_banco&msg=erro_cadastrar");
    }
    exit;
}

if (isset($_POST['consultar_banco'])) {
    global $pagina, $resultado_consulta, $mensagem;

    $nome_banco         = htmlspecialchars($_POST['nome_banco']);
    $resultado_consulta = $objController->consultar_banco($nome_banco);
    if (empty($resultado_consulta)) {
        header("Location: index.php?pagina=consultar_banco&msg=nenhum_resultado");
        exit;
    }
    $mensagem = "Consulta realizada com sucesso.";
    $pagina   = 'consultar_banco';
}

if (isset($_POST['alterar_banco'])) {
    $id_cad_banco = htmlspecialchars($_POST['id_cad_banco']);
    $nome_banco   = htmlspecialchars($_POST['nome_banco']);
    $num_agencia  = htmlspecialchars($_POST['num_agencia']);
    $num_conta    = htmlspecialchars($_POST['num_conta']);

    if ($objController->alterar_banco($id_cad_banco, $nome_banco, $num_agencia, $num_conta)) {
        header("Location: index.php?pagina=consultar_banco&msg=alterado");
    } else {
        header("Location: index.php?pagina=consultar_banco&msg=erro_alterar");
    }
    exit;
}

if (isset($_POST['excluir_banco'])) {
    $id_cad_banco = htmlspecialchars($_POST['id_cad_banco']);
    $resultado = $objController->excluir_banco($id_cad_banco);

    if ($resultado === "sucesso") {
        header("Location: index.php?pagina=consultar_banco&msg=excluido");
    } elseif ($resultado === "em_uso") {
        header("Location: index.php?pagina=consultar_banco&msg=erro_em_uso");
    } else {
        header("Location: index.php?pagina=consultar_banco&msg=erro_excluir");
    }
    exit;
}

// ===============================BANDEIRA==============================
if (isset($_POST['inserir_bandeira'])) {
    $nome_band = htmlspecialchars($_POST['nome_band']);
    if ($objController->inserir_bandeira($nome_band)) {
        header("Location: index.php?pagina=consultar_bandeira&msg=cadastrado");
    } else {
        header("Location: index.php?pagina=consultar_bandeira&msg=erro_cadastrar");
    }
    exit;
}

if (isset($_POST['consultar_bandeira'])) {
    global $pagina, $resultado_consulta, $mensagem;

    $nome_band          = htmlspecialchars($_POST['nome_band']);
    $resultado_consulta = $objController->consultar_bandeira($nome_band);
    if (empty($resultado_consulta)) {
        header("Location: index.php?pagina=consultar_bandeira&msg=nenhum_resultado");
        exit;
    }
    $mensagem = "Consulta realizada com sucesso.";
    $pagina   = 'consultar_bandeira';
}

if (isset($_POST['alterar_bandeira'])) {
    $id_cad_band = htmlspecialchars($_POST['id_cad_band']);
    $nome_band   = htmlspecialchars($_POST['nome_band']);
    if ($objController->alterar_bandeira($id_cad_band, $nome_band)) {
        header("Location: index.php?pagina=consultar_bandeira&msg=alterado");
    } else {
        header("Location: index.php?pagina=consultar_bandeira&msg=erro_alterar");
    }
    exit;
}

if (isset($_POST['excluir_bandeira'])) {
    $id_cad_band = htmlspecialchars($_POST['id_cad_band']);
    $resultado = $objController->excluir_bandeira($id_cad_band);

    if ($resultado === "sucesso") {
        header("Location: index.php?pagina=consultar_bandeira&msg=excluido");
    } elseif ($resultado === "em_uso") {
        header("Location: index.php?pagina=consultar_bandeira&msg=erro_em_uso");
    } else {
        header("Location: index.php?pagina=consultar_bandeira&msg=erro_excluir");
    }
    exit;
}

// ===============================CARTÃO==============================
if (isset($_POST['inserir_cartao'])) {
    $id_cad_band = htmlspecialchars($_POST['id_cad_band']);
    $nome_cartao = htmlspecialchars($_POST['nome_cartao']);
    // Remove qualquer caractere não numérico (segurança extra)
    $num_cartao = preg_replace('/\D/', '', $_POST['num_cartao']);

    if (strlen($num_cartao) !== 16) {
        // Se o número não tem 16 dígitos, redireciona com erro
        header("Location: index.php?pagina=inserir_cartao&msg=erro_num_cartao");
        exit;
    }

    if ($objController->inserir_cartao($id_cad_band, $nome_cartao, $num_cartao)) {
        header("Location: index.php?pagina=consultar_cartao&msg=cadastrado");
    } else {
        header("Location: index.php?pagina=consultar_cartao&msg=erro_cadastrar");
    }
    exit;
}

if (isset($_POST['consultar_cartao'])) {
    global $pagina, $resultado_consulta, $mensagem;

    $nome_cartao        = htmlspecialchars($_POST['nome_cartao']);
    $resultado_consulta = $objController->consultar_cartao($nome_cartao);
    if (empty($resultado_consulta)) {
        header("Location: index.php?pagina=consultar_cartao&msg=nenhum_resultado");
        exit;
    }
    $mensagem = "Consulta realizada com sucesso.";
    $pagina   = 'consultar_cartao';
}

if (isset($_POST['alterar_cartao'])) {
    $id_cad_cartao = htmlspecialchars($_POST['id_cad_cartao']);
    $id_cad_band   = htmlspecialchars($_POST['id_cad_band']);
    $nome_cartao   = htmlspecialchars($_POST['nome_cartao']);
    // Remove qualquer caractere não numérico (segurança extra)
    $num_cartao    = preg_replace('/\D/', '', $_POST['num_cartao']);

    if (strlen($num_cartao) !== 16) {
        // Se o número não tem 16 dígitos, redireciona com erro
        header("Location: index.php?pagina=consultar_cartao&msg=erro_num_cartao");
        exit;
    }

    if ($objController->alterar_cartao($id_cad_cartao, $id_cad_band, $nome_cartao, $num_cartao)) {
        header("Location: index.php?pagina=consultar_cartao&msg=alterado");
    } else {
        header("Location: index.php?pagina=consultar_cartao&msg=erro_alterar");
    }
    exit;
}

if (isset($_POST['excluir_cartao'])) {
    $id_cad_cartao = htmlspecialchars($_POST['id_cad_cartao']);
    $resultado = $objController->excluir_cartao($id_cad_cartao);

    if ($resultado === "sucesso") {
        header("Location: index.php?pagina=consultar_cartao&msg=excluido");
    } elseif ($resultado === "em_uso") {
        header("Location: index.php?pagina=consultar_cartao&msg=erro_em_uso");
    } else {
        header("Location: index.php?pagina=consultar_cartao&msg=erro_excluir");
    }
    exit;
}

// ===============================FORMA==============================
if (isset($_POST['inserir_forma'])) {
    $desc_forma = htmlspecialchars($_POST['desc_forma']);
    if ($objController->inserir_forma($desc_forma)) {
        header("Location: index.php?pagina=consultar_forma&msg=cadastrado");
    } else {
        header("Location: index.php?pagina=consultar_forma&msg=erro_cadastrar");
    }
    exit;
}

if (isset($_POST['consultar_forma'])) {
    global $pagina, $resultado_consulta, $mensagem;

    $desc_forma         = htmlspecialchars($_POST['desc_forma']);
    $resultado_consulta = $objController->consultar_forma($desc_forma);
    if (empty($resultado_consulta)) {
        header("Location: index.php?pagina=consultar_forma&msg=nenhum_resultado");
        exit;
    }
    $mensagem = "Consulta realizada com sucesso.";
    $pagina   = 'consultar_forma';
}

if (isset($_POST['alterar_forma'])) {
    $id_cad_forma = htmlspecialchars($_POST['id_cad_forma']);
    $desc_forma   = htmlspecialchars($_POST['desc_forma']);
    if ($objController->alterar_forma($id_cad_forma, $desc_forma)) {
        header("Location: index.php?pagina=consultar_forma&msg=alterado");
    } else {
        header("Location: index.php?pagina=consultar_forma&msg=erro_alterar");
    }
    exit;
}

if (isset($_POST['excluir_forma'])) {
    $id_cad_forma = htmlspecialchars($_POST['id_cad_forma']);
    $resultado = $objController->excluir_forma($id_cad_forma);

    if ($resultado === "sucesso") {
        header("Location: index.php?pagina=consultar_forma&msg=excluido");
    } elseif ($resultado === "em_uso") {
        header("Location: index.php?pagina=consultar_forma&msg=erro_em_uso");
    } else {
        header("Location: index.php?pagina=consultar_forma&msg=erro_excluir");
    }
    exit;
}

// ===============================PLANO==============================
if (isset($_POST['inserir_plano'])) {
    $desc_plano = htmlspecialchars($_POST['desc_plano']);
    if ($objController->inserir_plano($desc_plano)) {
        header("Location: index.php?pagina=consultar_plano&msg=cadastrado");
    } else {
        header("Location: index.php?pagina=consultar_plano&msg=erro_cadastrar");
    }
    exit;
}

if (isset($_POST['consultar_plano'])) {
    global $pagina, $resultado_consulta, $mensagem;

    $desc_plano         = htmlspecialchars($_POST['desc_plano']);
    $resultado_consulta = $objController->consultar_plano($desc_plano);
    if (empty($resultado_consulta)) {
        header("Location: index.php?pagina=consultar_plano&msg=nenhum_resultado");
        exit;
    }
    $pagina = "consultar_plano";
}

if (isset($_POST['alterar_plano'])) {
    $id_cad_plano = htmlspecialchars($_POST['id_cad_plano']);
    $desc_plano   = htmlspecialchars($_POST['desc_plano']);
    if ($objController->alterar_plano($id_cad_plano, $desc_plano)) {
        header("Location: index.php?pagina=consultar_plano&msg=alterado");
    } else {
        header("Location: index.php?pagina=consultar_plano&msg=erro_alterar");
    }
    exit;
}

if (isset($_POST['excluir_plano'])) {
    $id_cad_plano = htmlspecialchars($_POST['id_cad_plano']);
    $resultado = $objController->excluir_plano($id_cad_plano);

    if ($resultado === "sucesso") {
        header("Location: index.php?pagina=consultar_plano&msg=excluido");
    } elseif ($resultado === "em_uso") {
        header("Location: index.php?pagina=consultar_plano&msg=erro_em_uso");
    } else {
        header("Location: index.php?pagina=consultar_plano&msg=erro_excluir");
    }
    exit;
}

// =============================== LANÇAMENTO ===============================
if (isset($_POST['inserir_lancamento'])) {
    $id_cad_tipo   = htmlspecialchars($_POST['id_cad_tipo']);
    $id_cad_plano  = htmlspecialchars($_POST['id_cad_plano']);
    $desc_lanc     = htmlspecialchars($_POST['desc_lanc']);
    $data_venc     = htmlspecialchars($_POST['data_venc']);
    $valor_lanc    = htmlspecialchars($_POST['valor_lanc']);
    $id_cad_forma  = htmlspecialchars($_POST['id_cad_forma']);
    $id_cad_banco  = htmlspecialchars($_POST['id_cad_banco']);
    $id_cad_cartao = htmlspecialchars($_POST['id_cad_cartao']);
    $data_rec_pag  = htmlspecialchars($_POST['data_rec_pag']);

    $objController->inserir_lancamento(
        $id_cad_tipo,
        $id_cad_plano,
        $desc_lanc,
        $data_venc,
        $valor_lanc,
        $id_cad_forma,
        $id_cad_banco,
        $id_cad_cartao,
        $data_rec_pag
    );

    header("Location: index.php?pagina=consultar_lancamento&msg=cadastrado");
    exit;
}

if (isset($_POST['alterar_lancamento'])) {
    $objController->alterar_lancamento(
        $_POST['id_lanc'],
        $_POST['id_cad_tipo'],
        $_POST['id_cad_plano'],
        $_POST['desc_lanc'],
        $_POST['data_venc'],
        $_POST['valor_lanc'],
        $_POST['id_cad_forma'],
        $_POST['id_cad_banco'],
        $_POST['id_cad_cartao'],
        $_POST['data_rec_pag'],
        $_SESSION['id_cad_usuario']
    );

    header("Location: index.php?pagina=consultar_lancamento&msg=alterado");
    exit;
}

if (isset($_POST['excluir_lancamento'])) {
    $id_lanc = htmlspecialchars($_POST['id_lanc']);
    $objController->excluir_lancamento($id_lanc);
    header("Location: index.php?pagina=consultar_lancamento&msg=excluido");
    exit;
}

// --- Alterar senha do usuário ---
if (isset($_POST['acao']) && $_POST['acao'] === 'alterar_senha_usuario') {
    global $mensagem, $pagina;
    $id_usuario_logado = $_SESSION['id_cad_usuario'] ?? null;
    if (empty($id_usuario_logado)) {
        $mensagem = "Erro: Sessão expirada. Faça login novamente.";
    } else {
        $senha_atual    = $_POST['senha_atual'] ?? '';
        $nova_senha     = $_POST['nova_senha'] ?? '';
        $confirma_senha = $_POST['confirma_senha'] ?? '';
        $mensagem       = $objController->handleAlterarSenha(
            $id_usuario_logado,
            $senha_atual,
            $nova_senha,
            $confirma_senha
        );
    }
    $pagina = 'alterar_senha';
}

// ===============================TIPO==============================
if (isset($_POST['consultar_tipo'])) {
    global $pagina, $resultado_consulta;

    $desc_tipo          = htmlspecialchars($_POST['desc_tipo']);
    $resultado_consulta = $objController->consultar_tipo($desc_tipo);
    $pagina             = 'consultar_tipo';
}

// ===============================USUÁRIO==============================
if (isset($_POST['inserir_usuario'])) {
    $nome_usuario   = htmlspecialchars($_POST['nome_usuario'] ?? '');
    $email          = htmlspecialchars($_POST['email'] ?? '');
    $senha          = $_POST['senha'] ?? ''; // Não precisa de htmlspecialchars para senha
    $confirma_senha = $_POST['confirma_senha'] ?? '';

    if (strlen($senha) < 6) {
        include_once 'view/inserir_usuario.php';
        $objController->mostrarMensagem("A senha deve ter no mínimo 6 caracteres.");
        exit;
    }

    if ($senha !== $confirma_senha) {
        include_once 'view/inserir_usuario.php';
        $objController->mostrarMensagem("As senhas não coincidem. Tente novamente.");
        exit;
    }

    if ($objController->inserir_usuario($nome_usuario, $email, $senha)) {
        include_once 'view/inserir_usuario.php';
        $objController->mostrarMensagem("Usuário cadastrado com sucesso! Faça o login.", 'index.php?pagina=login');
        exit;
    } else {
        include_once 'view/inserir_usuario.php';
        $objController->mostrarMensagem("O e-mail informado já está cadastrado.");
        exit;
    }
}

if (isset($_POST['consultar_usuario'])) {
    global $resultado_consulta;

    $nome_usuario       = htmlspecialchars($_POST['nome_usuario']);
    $resultado_consulta = $objController->consultar_usuario($nome_usuario);
}

if (isset($_POST['alterar_usuario'])) {
    $id_cad_usuario = htmlspecialchars($_POST['id_cad_usuario']);
    $nome_usuario   = htmlspecialchars($_POST['nome_usuario']);
    $email          = htmlspecialchars($_POST['email']);
    $senha          = htmlspecialchars($_POST['senha']);
    $objController->alterar_usuario($id_cad_usuario, $nome_usuario, $email, $senha);

    header("Location: index.php?pagina=consultar_usuario");
    exit;
}

if (isset($_POST['excluir_usuario'])) {
    $id_cad_usuario = htmlspecialchars($_POST['id_cad_usuario']);
    $objController->excluir_usuario($id_cad_usuario);

    header("Location: index.php?pagina=consultar_usuario");
    exit;
}
