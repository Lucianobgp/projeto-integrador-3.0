<?php
/**
 * Classe Controller
 *
 * Centraliza a lógica de negócio da aplicação, atuando como intermediário
 * entre as Views (interface do usuário) e os Models (acesso a dados).
 * Gerencia o roteamento de páginas, autenticação de usuários, e as operações
 * de CRUD (Criar, Ler, Atualizar, Excluir) para as diversas entidades do sistema.
 */
class Controller
{
    //==============================REDIRECIONAR PÁGINA==============================

    /**
     * Propriedade para armazenar a instância do model de usuário.
     */
    private $usuarioModel;

    /**
     * Redireciona para a página solicitada, procurando o arquivo em pastas pré-definidas.
     *
     * @param string|null $pagina O nome da página a ser carregada (sem a extensão .php).
     */
    public function redirecionar($pagina)
    {
        // Se nenhuma página for especificada, define 'login' como padrão
        if (!$pagina) {
            $pagina = 'login';
        }

        // Define os diretórios onde os arquivos de view podem estar
        $caminhos = [
            "view/$pagina.php",
            "relatorios/$pagina.php",
        ];

        // Itera sobre os caminhos para encontrar e incluir o arquivo da página
        $arquivoEncontrado = false;
        foreach ($caminhos as $arquivo) {
            if (file_exists($arquivo)) {
                // Disponibiliza parâmetros GET (como ano, mes, etc.) para a view
                if (!empty($_GET)) {
                    foreach ($_GET as $chave => $valor) {
                        ${$chave} = htmlspecialchars($valor);
                    }
                }

                require_once $arquivo; // Inclui o arquivo da página
                $arquivoEncontrado = true;
                break;
            }
        }

        // Se não encontrou nenhum arquivo válido, vai para login
        if (!$arquivoEncontrado) {
            require_once 'view/login.php';
        }
    }

    //==============================VALIDAR LOGIN==============================

    /**
     * Valida as credenciais de login do usuário.
     *
     * @param string $email O e-mail fornecido pelo usuário.
     * @param string $senha A senha fornecida pelo usuário.
     */
    public function validar_login($email, $senha)
    {
        // Instancia o model de usuário para acessar os métodos de validação
        $objUsuario = new Usuario();

        // Verifica se o e-mail e a senha são válidos
        if ($objUsuario->validarLogin($email, $senha) === true) {

            // Se as credenciais são válidas, busca o ID do usuário
            $id_usuario = $objUsuario->idCadUsuario($email);

            if ($id_usuario) {
                // Inicia a sessão e armazena os dados do usuário
                $_SESSION['logado']         = true;
                $_SESSION['email']          = $email;
                $_SESSION['id_cad_usuario'] = $id_usuario;

                // Redireciona para a página principal após o login bem-sucedido
                // header() deve ser chamado antes de qualquer saída HTML
                header("Location: index.php?pagina=principal");
                exit;

            } else {
                // Caso raro onde a validação passa, mas o ID não é encontrado
                include_once 'view/login.php';
                $this->mostrarMensagem("Erro interno. ID do usuário não encontrado após login.");
            }

        } else {
            // Se as credenciais são inválidas, exibe uma mensagem de erro na página de login
            include_once 'view/login.php';
            $this->mostrarMensagem("Login ou senha inválidos!");
        }
    }

    //==============================VALIDAR SESSÃO==============================

    /**
     * Verifica se o usuário está logado. Se não estiver, redireciona para a página de login.
     * Este método deve ser chamado no início de todas as páginas restritas.
     */
    public function validarSessao()
    {
        // Garante que a sessão foi iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Se a variável de sessão 'logado' não estiver definida ou for falsa, redireciona para o login
        if (empty($_SESSION['logado'])) {
            header("Location: index.php?pagina=login");
            exit;
        }
    }

    //============================== RECUPERAR SENHA ==============================

    /**
     * Gerencia o processo de recuperação de senha.
     *
     * @param string $email O e-mail para o qual a nova senha será enviada.
     * @return string Mensagem de sucesso ou erro.
     */
    public function recuperarSenha($email)
    {
        // Usa a instância do model de usuário criada no construtor
        $objUsuario = $this->usuarioModel;

        // 1. Verifica se o e-mail fornecido existe no banco de dados
        if ($objUsuario->validarEmail($email) !== true) {
            // Retorna a mensagem de erro e interrompe a execução do método
            return "O e-mail informado não está cadastrado no sistema.";
        }

        // 2. Gera uma nova senha aleatória e temporária de 8 caracteres
        try {
            $nova_senha_pura = substr(bin2hex(random_bytes(4)), 0, 8);
        } catch (Exception $e) {
            return "Erro interno ao gerar nova senha. Tente novamente.";
        }

        // 3. Atualiza a senha no banco de dados com a nova senha gerada
        if (!$objUsuario->alterarSenha($email, $nova_senha_pura)) {
            return "Falha ao atualizar a senha no banco de dados.";
        }

        // 4. Configura e envia o e-mail com a nova senha usando PHPMailer
        $mail = new PHPMailer();

        // NOTA: As configurações de SMTP estão definidas como constantes. O ideal é movê-las para um arquivo de configuração.
        define('HOST', 'email-ssl.com.br');
        define('PORT', '465');
        define('USERNAME', 'contato@gzfinanceiropessoal.com.br');
        define('PASSWORD', 'L12345678b@');
        define('FROM', 'contato@gzfinanceiropessoal.com.br');

        // Configurações do PHPMailer
        $mail->CharSet  = 'UTF-8';
        $mail->WordWrap = 0;
        $mail->IsSMTP();
        $mail->SMTPAuth    = true;
        $mail->SMTPSecure  = "ssl";
        // Desabilita a verificação de certificado SSL (NÃO RECOMENDADO PARA PRODUÇÃO)
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ];

        // Configurações do servidor SMTP
        $mail->Host     = HOST;
        $mail->Port     = PORT;
        $mail->Username = USERNAME;
        $mail->Password = PASSWORD;

        // Configurações da mensagem
        $mail->setFrom(FROM, 'Sistema Financeiro Pessoal');
        $mail->addAddress($email);
        $mail->IsHTML(true);
        $mail->Subject = ('Recuperação de Senha - SFP');
        $mail->Body    = ('<p>Olá,</p><p>Sua nova senha temporária é: <b>' . $nova_senha_pura . '</b></p><p>Recomendamos que você altere esta senha após o login.</p>');

        // 5. Envia o e-mail e retorna a mensagem apropriada
        if (!$mail->Send()) {
            // Retorna o erro do PHPMailer
            return "Erro: Falha ao enviar e-mail! Detalhes: $mail->ErrorInfo";
        } else {
            // Sucesso
            return "A nova senha temporária foi enviada para o e-mail informado!";
        }
    }

    /**
     * Construtor da classe Controller.
     * Instancia os models necessários para serem usados pelos métodos do controller.
     */
    public function __construct()
    {
        // Instancia o Model de Usuário para usar seus métodos
        $this->usuarioModel = new Usuario();
    }

    // =======================================================
    // MÉTODO CENTRAL PARA ALTERAÇÃO DE SENHA
    // =======================================================

    /**
     * Processa a requisição de alteração de senha vinda do formulário.
     *
     * @param int $id_usuario O ID do usuário logado (vindo da sessão).
     * @param string $senha_atual Senha atual digitada.
     * @param string $nova_senha Nova senha.
     * @param string $confirma_senha Confirmação da nova senha.
     * @return string Mensagem de status formatada para a View.
     */
    public function handleAlterarSenha($id_usuario, $senha_atual, $nova_senha, $confirma_senha)
    {
        // Chama o método do model para alterar a senha e obtém um código de status
        $status = $this->usuarioModel->alterarSenhaUsuario(
            $id_usuario,
            $senha_atual,
            $nova_senha,
            $confirma_senha
        );

        // Traduz o código de status do model em uma mensagem amigável para o usuário
        switch ($status) {
            case 'ok':
                $this->mostrarMensagem(
                    // Exibe mensagem de sucesso e redireciona para a página de logout
                    "Sua senha foi alterada com sucesso. Você será desconectado para fazer login novamente.",
                    'index.php?pagina=sair'
                );
                return "Sua senha foi alterada com sucesso. Por favor, faça login novamente.";
            case 'usuario_nao_encontrado':
                // Nota: Idealmente, o usuário não deveria ver essa mensagem por segurança.
                return "Usuário não encontrado ou ID inválido.";
            case 'senha_atual_incorreta':
                return "A senha atual digitada está incorreta.";
            case 'nova_confirma_diferente':
                return "A nova senha e a confirmação de senha não coincidem.";
            case 'nova_senha_curta':
                return "A nova senha deve ter no mínimo 6 caracteres.";
            default:
                // Trata falhas genéricas, como erros de banco de dados
                return "Falha geral ao tentar alterar a senha. Tente novamente mais tarde.";
        }
    }

    //============================== CONVERTER DATA ==============================

    /**
     * Converte uma data do formato do banco de dados (Y-m-d) para o formato brasileiro (d/m/Y).
     *
     * @param string|null $data A data a ser formatada.
     * @return string|null A data formatada ou null se a entrada for nula.
     */
    public function dataBrasil($data)
    {
        if ($data == null) {
            return null;
        } else {
            $data_nova = str_replace("/", "-", $data);
            return date('d/m/Y', strtotime($data_nova));
        }
    }

    //============================== CONVERTER MOEDA ==============================

    /**
     * Formata um número como moeda no padrão brasileiro (R$).
     *
     * @param float $preco O valor numérico a ser formatado.
     * @return string O valor formatado como moeda.
     */
    public function moedaBrasil($preco)
    {
        $preco_novo = 'R$ ' . number_format($preco, 2, ',', '.');
        return $preco_novo;
    }

    //============================== MÁSCARA CARTÃO ==============================

    /**
     * Aplica uma máscara a um número de cartão de crédito, exibindo-o em blocos de 4 dígitos.
     *
     * @param string $numero O número do cartão.
     * @return string O número do cartão mascarado ou o número original se for inválido.
     */
    public function mascaraCartao($numero)
    {
        // Retorna o número original se não for uma string de 16 dígitos
        if (empty($numero) || strlen(preg_replace('/\D/', '', $numero)) !== 16) {
            return $numero;
        }

        // Limpa caracteres não numéricos
        $numeroLimpo = preg_replace('/\D/', '', $numero);
        // Formata o número em blocos de 4 dígitos separados por espaço.
        return implode(' ', str_split($numeroLimpo, 4));
    }

    //============================== MOSTRAR MENSAGEM ==============================

    /**
     * Exibe um modal de mensagem para o usuário usando Bootstrap e JavaScript.
     *
     * @param string $mensagem A mensagem a ser exibida.
     * @param string|null $redirectOnClose URL para redirecionar o usuário após fechar o modal.
     */
    public function mostrarMensagem($mensagem, $redirectOnClose = null)
    {
        echo '
    <!-- =======================
         MODAL DE MENSAGEM
    ======================== -->
    <div class="modal fade" id="mensagem" tabindex="-1" aria-labelledby="mensagemLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mensagemLabel">Informação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    ' . htmlspecialchars($mensagem) . '
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Fechar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Função para abrir o modal de mensagem
    function abrirModalMensagem() {
        var modalEl = document.getElementById("mensagem");
        // Verifica se a biblioteca Bootstrap e o elemento do modal existem
        if (typeof bootstrap !== "undefined" && modalEl) {
            var modal = new bootstrap.Modal(modalEl);
            modal.show();

            // Adiciona um evento para redirecionar a página quando o modal for fechado, se uma URL foi fornecida
            ' . ($redirectOnClose ? '
            modalEl.addEventListener("hidden.bs.modal", function () {
                window.location.href = ' . json_encode($redirectOnClose) . ';
            });' : '') . '
        } else {
            // Se o Bootstrap ainda não carregou, tenta novamente após um curto intervalo
            setTimeout(abrirModalMensagem, 100);
        }
    }

    // Adiciona um listener para chamar a função de abrir o modal após o carregamento completo da página.
    window.addEventListener("load", abrirModalMensagem);
    </script>
    ';
    }

    //==============================BANCO==============================

    /**
     * Processa a inserção de um novo banco.
     */
    public function inserir_banco($nome_banco, $num_agencia, $num_conta)
    {
        // Instancia a classe Banco
        $objBanco  = new Banco();
        $idUsuario = $_SESSION['id_cad_usuario'];
        // Invoca o método do model e retorna o resultado (true/false)
        return $objBanco->inserirBanco($nome_banco, $num_agencia, $num_conta, $idUsuario);
    }

    /**
     * Processa a consulta de bancos.
     */
    public function consultar_banco($nome_banco)
    {
        // Instancia a classe Banco
        $objBanco = new Banco();

        // Invoca o método do model e captura o resultado
        $resultado = $objBanco->consultarBanco($nome_banco, $_SESSION['id_cad_usuario']);

        // O Controller apenas retorna os dados para o router/view
        return $resultado;
    }

    /**
     * Processa a alteração de um banco existente.
     */
    public function alterar_banco($id_cad_banco, $nome_banco, $num_agencia, $num_conta)
    {
        // Instancia a classe Banco
        $objBanco  = new Banco();
        $idUsuario = $_SESSION['id_cad_usuario'];
        // Invoca o método do model e retorna o resultado
        return $objBanco->alterarBanco($id_cad_banco, $nome_banco, $num_agencia, $num_conta, $idUsuario);
    }

    /**
     * Processa a exclusão de um banco.
     */
    public function excluir_banco($id_cad_banco)
    {
        // Instancia a classe Banco
        $objBanco  = new Banco();
        $idUsuario = $_SESSION['id_cad_usuario'];
        // Invoca o método do model e retorna o resultado
        return $objBanco->excluirBanco($id_cad_banco, $idUsuario);
    }

    /**
     * Gera um <select> HTML com a lista de bancos do usuário.
     *
     * @param int|null $id_cad_banco O ID do banco a ser pré-selecionado.
     */
    public function selectBanco($id_cad_banco = null)
    {
        // Instancia a classe Banco
        $objBanco = new Banco();
        // Invoca o método de consulta para obter todos os bancos
        $resultado = $objBanco->consultarBanco(null, $_SESSION['id_cad_usuario']);
        // Monta o HTML do select dinamicamente
        echo '<select name="id_cad_banco" class="form-select mb-3" aria-label="Default select example" >';
        echo '    <option value="" selected>Selecione o banco</option>';
        foreach ($resultado as $key => $valor) {
            if ($valor->id_cad_banco == $id_cad_banco) {
                echo '<option selected value="' . $valor->id_cad_banco . '">' . $valor->nome_banco . '</option>';
            } else {
                echo '<option value="' . $valor->id_cad_banco . '">' . $valor->nome_banco . '</option>';
            }
        }
        echo '</select>';
    }

    /**
     * Gera o HTML para o modal de alteração de banco.
     */
    public function modal_alterar_banco($id_cad_banco, $nome_banco, $num_agencia, $num_conta)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="alterar_banco' . $id_cad_banco . '" tabindex="-1" aria-labelledby="alterarBancoLabel' . $id_cad_banco . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="alterarBancoLabel' . $id_cad_banco . '">Alterar Banco</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '<form method="post" action="index.php">';
        echo '  <div class="modal-body">';
        echo '     <label for="nome_banco" class="form-label">Banco:</label>';
        echo '     <input type="text" class="form-control mb-3" name="nome_banco" value="' . $nome_banco . '">';
        echo '     <label for="num_agencia" class="form-label">Agência:</label>';
        echo '     <input type="text" class="form-control mb-3" name="num_agencia" value="' . $num_agencia . '">';
        echo '     <label for="num_conta" class="form-label">Conta:</label>';
        echo '     <input type="text" class="form-control" name="num_conta" value="' . $num_conta . '">';
        echo '  </div>';
        echo '  <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_banco" value="' . $id_cad_banco . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="alterar_banco" class="btn btn-primary"><i class="bi bi-check-circle"></i> Salvar</button>';
        echo '  </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    /**
     * Gera o HTML para o modal de exclusão de banco.
     */
    public function modal_excluir_banco($id_cad_banco, $nome_banco)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="excluir_banco' . $id_cad_banco . '" tabindex="-1" aria-labelledby="excluirBancoLabel' . $id_cad_banco . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="excluirBancoLabel' . $id_cad_banco . '">Excluir Banco</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '  <div class="modal-body">';
        echo 'Deseja realmente excluir: ' . $nome_banco . ' ?';
        echo '  </div>';
        echo '<form method="post" action="index.php">';
        echo ' <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_banco" value="' . $id_cad_banco . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="excluir_banco" class="btn btn-danger"><i class="bi bi-trash"></i> Excluir</button>';
        echo ' </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    //==============================BANDEIRA==============================

    /**
     * Processa a inserção de uma nova bandeira de cartão.
     */
    public function inserir_bandeira($nome_band)
    {
        $objBandeira = new Bandeira();
        $idUsuario   = $_SESSION['id_cad_usuario'];
        return $objBandeira->inserirBandeira($nome_band, $idUsuario);
    }

    /**
     * Processa a consulta de bandeiras de cartão.
     */
    public function consultar_bandeira($nome_band)
    {
        $objBandeira = new Bandeira();
        $resultado   = $objBandeira->consultarBandeira($nome_band, $_SESSION['id_cad_usuario']);
        // Retorna um array vazio se a consulta não retornar resultados
        return $resultado ?: [];
    }

    /**
     * Processa a alteração de uma bandeira de cartão.
     */
    public function alterar_bandeira($id_cad_band, $nome_band)
    {
        $objBandeira = new Bandeira();
        $idUsuario   = $_SESSION['id_cad_usuario'];
        return $objBandeira->alterarBandeira($id_cad_band, $nome_band, $idUsuario);
    }

    /**
     * Processa a exclusão de uma bandeira de cartão.
     */
    public function excluir_bandeira($id_cad_band)
    {
        $objBandeira = new Bandeira();
        $idUsuario   = $_SESSION['id_cad_usuario'];
        return $objBandeira->excluirBandeira($id_cad_band, $idUsuario);
    }

    /**
     * Gera um <select> HTML com a lista de bandeiras do usuário.
     *
     * @param int|null $id_cad_band O ID da bandeira a ser pré-selecionada.
     */
    public function selectBandeira($id_cad_band = null)
    {
        // Instancia a classe Bandeira
        $objBandeira = new Bandeira();
        // Invoca o método de consulta para obter todas as bandeiras
        $resultado = $objBandeira->consultarBandeira(null, $_SESSION['id_cad_usuario']);
        // Monta o HTML do select dinamicamente
        echo '<label for="id_cad_band" class="form-label cartao-label required-label">Bandeira do cartão:</label>';
        echo '<select name="id_cad_band" class="form-select" aria-label="Default select example" required>';
        echo '    <option value="" selected>Selecione a bandeira do cartão</option>';
        foreach ($resultado as $key => $valor) {
            // Verifica se o ID da bandeira atual corresponde ao ID a ser pré-selecionado
            if ($valor->id_cad_band == $id_cad_band) {
                echo '<option selected value="' . $valor->id_cad_band . '">' . $valor->nome_band . '</option>';
            } else {
                echo '<option value="' . $valor->id_cad_band . '">' . $valor->nome_band . '</option>';
            }
        }
        echo '</select>';
    }

    /**
     * Gera o HTML para o modal de alteração de bandeira.
     */
    public function modal_alterar_bandeira($id_cad_band, $nome_band)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="alterar_bandeira' . $id_cad_band . '" tabindex="-1" aria-labelledby="alterarBandeiraLabel' . $id_cad_band . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="alterarBandeiraLabel' . $id_cad_band . '">Alterar Bandeira</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '<form method="post" action="index.php">';
        echo '  <div class="modal-body">';
        echo '       <label for="nome_band" class="form-label">Bandeira do cartão:</label>';
        echo '      <input type="text" class="form-control" name="nome_band" value="' . $nome_band . '">';
        echo '  </div>';
        echo '  <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_band" value="' . $id_cad_band . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="alterar_bandeira" class="btn btn-primary"><i class="bi bi-check-circle"></i> Salvar</button>';
        echo '  </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    /**
     * Gera o HTML para o modal de exclusão de bandeira.
     */
    public function modal_excluir_bandeira($id_cad_band, $nome_band)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="excluir_bandeira' . $id_cad_band . '" tabindex="-1" aria-labelledby="excluirBandeiraLabel' . $id_cad_band . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="excluirBandeiraLabel' . $id_cad_band . '">Excluir Bandeira</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '  <div class="modal-body">';
        echo 'Deseja realmente excluir: ' . $nome_band . ' ?';
        echo '  </div>';
        echo '<form method="post" action="index.php">';
        echo ' <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_band" value="' . $id_cad_band . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="excluir_bandeira" class="btn btn-danger"><i class="bi bi-trash"></i> Excluir</button>';
        echo ' </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    //==============================CARTÃO==============================

    /**
     * Processa a inserção de um novo cartão.
     */
    public function inserir_cartao($id_cad_band, $nome_cartao, $num_cartao)
    {
        // Instanciar a classe Cartao
        $objCartao = new Cartao();
        // Invoca o método do model para inserir o cartão
        return $objCartao->inserirCartao(
            $id_cad_band,
            $nome_cartao,
            $num_cartao,
            $_SESSION['id_cad_usuario']// pega o ID da sessão
        );
    }

    /**
     * Processa a consulta de cartões.
     */
    public function consultar_cartao($nome_cartao)
    {
        // Instancia a classe Cartao
        $objCartao = new Cartao();

        // Invocar o método e capturar o resultado
        $resultado = $objCartao->consultarCartao($nome_cartao, $_SESSION['id_cad_usuario']);

        // Retorna o resultado para o router/view
        return $resultado;
    }

    /**
     * Processa a alteração de um cartão existente.
     */
    public function alterar_cartao($id_cad_cartao, $id_cad_band, $nome_cartao, $num_cartao)
    {
        // Instancia a classe Cartao
        $objCartao = new Cartao();
        $idUsuario = $_SESSION['id_cad_usuario'];
        // Invoca o método do model e retorna o resultado
        return $objCartao->alterarCartao($id_cad_cartao, $id_cad_band, $nome_cartao, $num_cartao, $idUsuario);
    }

    /**
     * Processa a exclusão de um cartão.
     */
    public function excluir_cartao($id_cad_cartao)
    {
        // Instancia a classe Cartao
        $objCartao = new Cartao();
        $idUsuario = $_SESSION['id_cad_usuario'];
        // Invoca o método do model e retorna o resultado
        return $objCartao->excluirCartao($id_cad_cartao, $idUsuario);
    }

    /**
     * Gera um <select> HTML com a lista de cartões do usuário.
     *
     * @param int|null $id_cad_cartao O ID do cartão a ser pré-selecionado.
     */
    public function selectCartao($id_cad_cartao = null)
    {
        // Instancia a classe Cartao
        $objCartao = new Cartao();
        // Invoca o método de consulta para obter todos os cartões
        $resultado = $objCartao->consultarCartao(null, $_SESSION['id_cad_usuario']);
        // Monta o HTML do select dinamicamente
        echo '<select name="id_cad_cartao" class="form-select mb-3" aria-label="Default select example" >';
        echo '    <option value="" selected>Selecione o cartão</option>';
        foreach ($resultado as $key => $valor) {
            // Verifica se o ID do cartão atual corresponde ao ID a ser pré-selecionado
            if ($valor->id_cad_cartao == $id_cad_cartao) {
                echo '<option selected value="' . $valor->id_cad_cartao . '">' . $valor->nome_cartao . '</option>';
            } else {
                echo '<option value="' . $valor->id_cad_cartao . '">' . $valor->nome_cartao . '</option>';
            }
        }
        echo '</select>';
    }

    /**
     * Gera o HTML para o modal de alteração de cartão, incluindo JavaScript para máscara e validação.
     */
    public function modal_alterar_cartao($id_cad_cartao, $id_cad_band, $nome_cartao, $num_cartao)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="alterar_cartao' . $id_cad_cartao . '" tabindex="-1" aria-labelledby="alterarCartaoLabel' . $id_cad_cartao . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="alterarCartaoLabel' . $id_cad_cartao . '">Alterar Cartão</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '<form method="post" action="index.php">';
        echo '  <div class="modal-body">';
        // Reutiliza o método selectBandeira para popular o dropdown de bandeiras
        $this->selectBandeira($id_cad_band);
        echo '     <label for="nome_cartao" class="form-label mt-3">Nome do cartão:</label>';
        echo '     <input type="text" required class="form-control mb-3" name="nome_cartao" value="' . htmlspecialchars($nome_cartao) . '">';
        echo '     <label for="num_cartao" class="form-label">Número do cartão:</label>';
        echo '     <input type="text" required class="form-control mb-3" name="num_cartao" id="num_cartao_alt_' . $id_cad_cartao . '" value="' . htmlspecialchars($this->mascaraCartao($num_cartao)) . '" maxlength="19" placeholder="XXXX XXXX XXXX XXXX">';
        echo '     <div id="erro-cartao-alt_' . $id_cad_cartao . '" class="text-danger mt-2" style="font-size: 0.9rem;"></div>';
        echo '  </div>';
        echo '  <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_cartao" value="' . $id_cad_cartao . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="alterar_cartao" class="btn btn-primary"><i class="bi bi-check-circle"></i> Salvar</button>';
        echo '  </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        // Injeta um bloco de script para manipulação do campo de número do cartão
        echo '
        <script>
        (function() {
            const cartaoInput = document.getElementById("num_cartao_alt_' . $id_cad_cartao . '");
            if (!cartaoInput) return;
            const erroDiv = document.getElementById("erro-cartao-alt_' . $id_cad_cartao . '");
            const form = cartaoInput.closest("form");

            // Evento para aplicar a máscara de 4 em 4 dígitos enquanto o usuário digita
            cartaoInput.addEventListener("input", function(e) {
                // Limpa a mensagem de erro ao começar a digitar
                if (erroDiv) {
                    erroDiv.textContent = "";
                }

                let value = e.target.value.replace(/\D/g, "").substring(0, 16);
                let formattedValue = value.replace(/(\d{4})(?=\d)/g, "$1 ");
                e.target.value = formattedValue;
            });

            // Evento para validar o comprimento do número do cartão antes de submeter o formulário
            if (form) {
                form.addEventListener("submit", function(e) {
                    const numeroSemEspacos = cartaoInput.value.replace(/\s/g, "");

                    if (numeroSemEspacos.length !== 16) {
                        e.preventDefault(); // Impede o envio
                        if (erroDiv) {
                            erroDiv.textContent = "O número do cartão deve conter exatamente 16 dígitos.";
                        }
                    } else {
                        // Envia apenas os números para o servidor
                        cartaoInput.value = numeroSemEspacos;
                    }
                });
            }

            // Evento para re-formatar o valor quando o modal é fechado (caso o usuário cancele a edição)
            const modal = document.getElementById("alterar_cartao' . $id_cad_cartao . '");
            if (modal) {
                modal.addEventListener("hidden.bs.modal", function () {
                    // Limpa a mensagem de erro ao fechar o modal
                    if (erroDiv) {
                        erroDiv.textContent = "";
                    }

                    let originalValue = "' . htmlspecialchars($num_cartao) . '";
                    if (originalValue.length === 16) {
                        cartaoInput.value = originalValue.replace(/(\d{4})(?=\d)/g, "$1 ");
                    } else {
                        cartaoInput.value = originalValue;
                    }
                });
            }
        })();
        </script>
        ';
    }

    /**
     * Gera o HTML para o modal de exclusão de cartão.
     */
    public function modal_excluir_cartao($id_cad_cartao, $nome_cartao)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="excluir_cartao' . $id_cad_cartao . '" tabindex="-1" aria-labelledby="excluirCartaoLabel' . $id_cad_cartao . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="excluirCartaoLabel' . $id_cad_cartao . '">Excluir Cartão</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '  <div class="modal-body">';
        echo 'Deseja realmente excluir: ' . $nome_cartao . ' ?';
        echo '  </div>';
        echo '<form method="post" action="index.php">';
        echo ' <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_cartao" value="' . $id_cad_cartao . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="excluir_cartao" class="btn btn-danger"><i class="bi bi-trash"></i> Excluir</button>';
        echo ' </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    //==============================FORMA==============================

    /**
     * Processa a inserção de uma nova forma de recebimento/pagamento.
     */
    public function inserir_forma($desc_forma)
    {
        $objForma  = new Forma();
        $idUsuario = $_SESSION['id_cad_usuario'];
        return $objForma->inserirForma($desc_forma, $idUsuario);
    }

    /**
     * Processa a consulta de formas de recebimento/pagamento.
     */
    public function consultar_forma($desc_forma)
    {
        // Instancia a classe Forma
        $objForma = new Forma();
        // Invoca o método do model
        $resultado = $objForma->consultarForma($desc_forma, $_SESSION['id_cad_usuario']);

        // Retorna o resultado para o router/view
        return $resultado;
    }

    /**
     * Processa a alteração de uma forma de recebimento/pagamento.
     */
    public function alterar_forma($id_cad_forma, $desc_forma)
    {
        // Instancia a classe Forma
        $objForma  = new Forma();
        $idUsuario = $_SESSION['id_cad_usuario'];
        return $objForma->alterarForma($id_cad_forma, $desc_forma, $idUsuario);
    }

    /**
     * Processa a exclusão de uma forma de recebimento/pagamento.
     */
    public function excluir_forma($id_cad_forma)
    {
        // Instancia a classe Forma
        $objForma  = new Forma();
        $idUsuario = $_SESSION['id_cad_usuario'];
        return $objForma->excluirForma($id_cad_forma, $idUsuario);
    }

    /**
     * Gera um <select> HTML com a lista de formas de recebimento/pagamento do usuário.
     *
     * @param int|null $id_cad_forma O ID da forma a ser pré-selecionada.
     */
    public function selectForma($id_cad_forma = null)
    {
        // Instancia a classe Forma
        $objForma = new Forma();
        // Invoca o método de consulta para obter todas as formas
        $resultado = $objForma->consultarForma(null, $_SESSION['id_cad_usuario']);
        // Monta o HTML do select dinamicamente
        echo '<select name="id_cad_forma" class="form-select mb-3" aria-label="Default select example" required>';
        echo '    <option value="" selected>Selecione a forma de rec/pag</option>';
        foreach ($resultado as $key => $valor) {
            // Verifica se o ID da forma atual corresponde ao ID a ser pré-selecionado
            if ($valor->id_cad_forma == $id_cad_forma) {
                echo '<option selected value="' . $valor->id_cad_forma . '">' . $valor->desc_forma . '</option>';
            } else {
                echo '<option value="' . $valor->id_cad_forma . '">' . $valor->desc_forma . '</option>';
            }
        }
        echo '</select>';
    }

    /**
     * Gera o HTML para o modal de alteração de forma de recebimento/pagamento.
     */
    public function modal_alterar_forma($id_cad_forma, $desc_forma)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="alterar_forma' . $id_cad_forma . '" tabindex="-1" aria-labelledby="alterarFormaLabel' . $id_cad_forma . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="alterarFormaLabel' . $id_cad_forma . '">Alterar Forma</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '<form method="post" action="index.php">';
        echo '  <div class="modal-body">';
        echo '     <label for="desc_forma" class="form-label mt-3">Forma de Rec/Pag:</label>';
        echo '     <input type="text" class="form-control" name="desc_forma" value="' . $desc_forma . '">';
        echo '  </div>';
        echo '  <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_forma" value="' . $id_cad_forma . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="alterar_forma" class="btn btn-primary"><i class="bi bi-check-circle"></i> Salvar</button>';
        echo '  </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    /**
     * Gera o HTML para o modal de exclusão de forma de recebimento/pagamento.
     */
    public function modal_excluir_forma($id_cad_forma, $desc_forma)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="excluir_forma' . $id_cad_forma . '" tabindex="-1" aria-labelledby="excluirFormaLabel' . $id_cad_forma . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="excluirFormaLabel' . $id_cad_forma . '">Excluir Forma</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '  <div class="modal-body">';
        echo 'Deseja realmente excluir: ' . $desc_forma . ' ?';
        echo '  </div>';
        echo '<form method="post" action="index.php">';
        echo ' <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_forma" value="' . $id_cad_forma . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="excluir_forma" class="btn btn-danger"><i class="bi bi-trash"></i> Excluir</button>';
        echo ' </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    //============================== LANÇAMENTO ==============================

    /**
     * Processa a inserção de um novo lançamento financeiro.
     */
    public function inserir_lancamento($id_cad_tipo, $id_cad_plano, $desc_lanc, $data_venc, $valor_lanc, $id_cad_forma, $id_cad_banco, $id_cad_cartao, $data_rec_pag)
    {
        $objLancamento = new Lancamento();
        return $objLancamento->inserirLancamento(
            $id_cad_tipo,
            $id_cad_plano,
            $desc_lanc,
            $data_venc,
            $valor_lanc,
            $id_cad_forma,
            $id_cad_banco,
            $id_cad_cartao,
            $data_rec_pag,
            $_SESSION['id_cad_usuario']
        );
    }

    /**
     * Processa a consulta de lançamentos com base em filtros.
     */
    public function consultar_lancamento($desc_lanc, $ano, $mes)
    {
        $objLancamento = new Lancamento();
        $resultado     = $objLancamento->consultarLancamento($desc_lanc, $_SESSION['id_cad_usuario'], $ano, $mes);
        return $resultado;
    }

    /**
     * Processa a alteração de um lançamento financeiro.
     */
    public function alterar_lancamento($id_lanc, $id_cad_tipo, $id_cad_plano, $desc_lanc, $data_venc, $valor_lanc, $id_cad_forma, $id_cad_banco, $id_cad_cartao, $data_rec_pag)
    {
        $objLancamento = new Lancamento();
        return $objLancamento->alterarLancamento(
            $id_lanc,
            $id_cad_tipo,
            $id_cad_plano,
            $desc_lanc,
            $data_venc,
            $valor_lanc,
            $id_cad_forma,
            $id_cad_banco,
            $id_cad_cartao,
            $data_rec_pag,
            $_SESSION['id_cad_usuario']
        );
    }

    /**
     * Processa a exclusão de um lançamento financeiro.
     */
    public function excluir_lancamento($id_lanc)
    {
        $objLancamento = new Lancamento();
        return $objLancamento->excluirLancamento($id_lanc, $_SESSION['id_cad_usuario']);
    }

    /**
     * Gera o HTML para o modal de alteração de lançamento, incluindo JavaScript para formatação de moeda.
     */
    public function modal_alterar_lancamento($id_lanc, $id_cad_tipo, $id_cad_plano, $desc_lanc, $data_venc, $valor_lanc, $id_cad_forma, $id_cad_banco, $id_cad_cartao, $data_rec_pag)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="alterar_lancamento' . $id_lanc . '" tabindex="-1" aria-labelledby="alterarLancamentoLabel' . $id_lanc . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="alterarLancamentoLabel' . $id_lanc . '">Alterar lançamento</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '<form method="post" action="index.php">';
        echo '  <div class="modal-body">';

        // Reutiliza os métodos de select para popular os dropdowns
        echo '      <label for="id_cad_tipo" class="form-label">Tipo:</label>';
        $this->selectTipo($id_cad_tipo);

        echo '      <label for="id_cad_plano" class="form-label">Plano:</label>';
        $this->selectPlano($id_cad_plano);

        echo '      <label for="desc_lanc" class="form-label">Descrição do lançamento:</label>';
        echo '      <input type="text" class="form-control mb-3" name="desc_lanc" value="' . htmlspecialchars($desc_lanc) . '">';

        echo '      <label for="data_venc" class="form-label">Data de vencimento:</label>';
        echo '      <input type="date" class="form-control mb-3" name="data_venc" value="' . $data_venc . '">';

        echo '      <label for="valor_lanc" class="form-label">Valor:</label>';
        echo '      <input type="text" class="form-control mb-3" name="valor_lanc" id="valor-lancamento-' . $id_lanc . '" value="' . $this->moedaBrasil($valor_lanc) . '">';

        echo '      <label for="id_cad_forma" class="form-label">Forma de pagamento:</label>';
        $this->selectForma($id_cad_forma);

        echo '      <label for="id_cad_banco" class="form-label">Banco:</label>';
        $this->selectBanco($id_cad_banco);

        echo '      <label for="id_cad_cartao" class="form-label">Cartão:</label>';
        $this->selectCartao($id_cad_cartao);

        echo '      <label for="data_rec_pag" class="form-label">Data rec/pag:</label>';
        echo '      <input type="date" class="form-control" name="data_rec_pag" value="' . $data_rec_pag . '">';

        echo '  </div>';
        echo '  <div class="modal-footer">';
        echo '    <input type="hidden" name="id_lanc" value="' . $id_lanc . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="alterar_lancamento" class="btn btn-primary"><i class="bi bi-check-circle"></i> Salvar</button>';
        echo '  </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        // Injeta um bloco de script para manipulação do campo de valor (moeda)
        echo '
        <script>
        (function() {
            const inputValor = document.getElementById("valor-lancamento-' . $id_lanc . '");
            if (!inputValor) return;
            const form = inputValor.closest("form");

            // Função para converter uma string (BRL ou número) para um número float
            function parseValorInput(str) {
                if (str === null || str === undefined) return 0;
                let s = String(str).trim();
                if (s === "") return 0;
                s = s.replace(/[^\d\.,-]/g, "");
                const hasDot = s.indexOf(".") !== -1;
                const hasComma = s.indexOf(",") !== -1;
                if (hasDot && hasComma) {
                    const lastDot = s.lastIndexOf(".");
                    const lastComma = s.lastIndexOf(",");
                    const decimalSep = lastComma > lastDot ? "," : ".";
                    const thousandSep = decimalSep === "," ? "." : ",";
                    s = s.split(thousandSep).join("");
                    s = s.replace(decimalSep, ".");
                } else if (hasComma && !hasDot) {
                    s = s.replace(/\./g, "").replace(",", ".");
                } else if (hasDot && !hasComma) {
                    const parts = s.split(".");
                    if (parts.length > 1) {
                        const decimals = parts.pop();
                        s = parts.join("") + "." + decimals;
                    }
                }
                const num = parseFloat(s);
                return isNaN(num) ? 0 : num;
            }

            // Função para formatar um número como moeda BRL
            function formatBRLFromNumber(n) {
                return new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" }).format(n);
            }

            // Ao focar no campo, converte para formato numérico (ex: 1234.56)
            inputValor.addEventListener("focus", function() {
                const n = parseValorInput(this.value);
                this.value = n.toFixed(2);
                if (this.value === "0.00") this.value = "";
            });

            // Ao perder o foco, formata como moeda (ex: R$ 1.234,56)
            inputValor.addEventListener("blur", function() {
                const n = parseValorInput(this.value);
                this.value = formatBRLFromNumber(n);
            });

            // Antes de submeter o formulário, garante que o valor enviado seja um número puro (ex: 1234.56)
            if (form) {
                form.addEventListener("submit", function(e) {
                    if (!inputValor) return;
                    let val = inputValor.value.replace(/[^\d\.,-]/g, "");
                    const n = parseValorInput(val);
                    inputValor.value = n.toFixed(2);
                });
            }
        })();
        </script>
        ';
        echo '</div>';
    }

    /**
     * Gera o HTML para o modal de exclusão de lançamento.
     */
    public function modal_excluir_lancamento($id_lanc, $desc_lanc)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="excluir_lancamento' . $id_lanc . '" tabindex="-1" aria-labelledby="excluirLancamentoLabel' . $id_lanc . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="excluirLancamentoLabel' . $id_lanc . '">Excluir lançamento</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '  <div class="modal-body">';
        echo 'Deseja realmente excluir: ' . $desc_lanc . ' ?';
        echo '  </div>';
        echo '<form method="post" action="index.php">';
        echo ' <div class="modal-footer">';
        echo '    <input type="hidden" name="id_lanc" value="' . $id_lanc . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="excluir_lancamento" class="btn btn-danger"><i class="bi bi-trash"></i> Excluir</button>';
        echo ' </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    //==============================PLANO==============================

    /**
     * Processa a inserção de um novo plano de contas.
     */
    public function inserir_plano($desc_plano)
    {
        $objPlano  = new Plano();
        $idUsuario = $_SESSION['id_cad_usuario'];
        return $objPlano->inserirPlano($desc_plano, $idUsuario);
    }

    /**
     * Processa a consulta de planos de contas.
     */
    public function consultar_plano($desc_plano)
    {
        // Instanciar a classe Plano
        $objPlano = new Plano();

        // Executar a consulta
        $resultado = $objPlano->consultarPlano($desc_plano, $_SESSION['id_cad_usuario']);

        // Retornar os resultados para o router/view
        return $resultado;
    }

    //alterar plano
    public function alterar_plano($id_cad_plano, $desc_plano)
    {
        //instanciar a classe plano
        $objPlano  = new Plano();
        $idUsuario = $_SESSION['id_cad_usuario'];
        return $objPlano->alterarPlano($id_cad_plano, $desc_plano, $idUsuario);
    }

    //excluir plano
    public function excluir_plano($id_cad_plano)
    {
        //instanciar a classe Plano
        $objPlano  = new Plano();
        $idUsuario = $_SESSION['id_cad_usuario'];
        return $objPlano->excluirPlano($id_cad_plano, $idUsuario);
    }

    //select de plano
    public function selectPlano($id_cad_plano = null)
    {
        // Instancia a classe Plano
        $objPlano = new Plano();
        // Invoca o método de consulta para obter todos os planos
        $resultado = $objPlano->consultarPlano(null, $_SESSION['id_cad_usuario']);
        // Monta o HTML do select dinamicamente
        echo '<select name="id_cad_plano" class="form-select mb-3" aria-label="Default select example" required>';
        echo '    <option value="" selected>Selecione o plano de contas</option>';
        foreach ($resultado as $key => $valor) {
            if ($valor->id_cad_plano == $id_cad_plano) {
                echo '<option selected value="' . $valor->id_cad_plano . '">' . $valor->desc_plano . '</option>';
            } else {
                echo '<option value="' . $valor->id_cad_plano . '">' . $valor->desc_plano . '</option>';
            }
        }
        echo '</select>';
    }

    public function modal_alterar_plano($id_cad_plano, $desc_plano)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="alterar_plano' . $id_cad_plano . '" tabindex="-1" aria-labelledby="alterarPlanoLabel' . $id_cad_plano . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="alterarPlanoLabel' . $id_cad_plano . '">Alterar Plano</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '<form method="post" action="index.php">';
        echo '  <div class="modal-body">';
        echo '     <label for="desc_plano" class="form-label mt-3">Plano de contas:</label>';
        echo '     <input type="text" class="form-control" name="desc_plano" value="' . $desc_plano . '">';
        echo '  </div>';
        echo '  <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_plano" value="' . $id_cad_plano . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="alterar_plano" class="btn btn-primary"><i class="bi bi-check-circle"></i> Salvar</button>';
        echo '  </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    public function modal_excluir_plano($id_cad_plano, $desc_plano)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="excluir_plano' . $id_cad_plano . '" tabindex="-1" aria-labelledby="excluirPlanoLabel' . $id_cad_plano . '" aria-hidden="true">';
        echo ' <div class="modal-dialog modal-dialog-centered">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="excluirPlanoLabel' . $id_cad_plano . '">Excluir Plano</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '  <div class="modal-body">';
        echo 'Deseja realmente excluir: ' . $desc_plano . ' ?';
        echo '  </div>';
        echo '<form method="post" action="index.php">';
        echo ' <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_plano" value="' . $id_cad_plano . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>';
        echo '    <button type="submit" name="excluir_plano" class="btn btn-danger"><i class="bi bi-trash"></i> Excluir</button>';
        echo ' </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    //==============================TIPO==============================

    //select de tipo
    public function selectTipo($id_cad_tipo = null)
    {
        //instanciar a classe Tipo
        $objTipo = new Tipo();
        //invocar o método para obter todos os tipos (Receita/Despesa)
        $resultado = $objTipo->consultarTipo(null);
        //montar o select dinamicamente
        echo '<select name="id_cad_tipo" class="form-select mb-3" aria-label="Default select example" required>';
        echo '<option value="" selected >Selecione o tipo</option>';
        foreach ($resultado as $key => $valor) {
            if ($valor->id_cad_tipo == $id_cad_tipo) {
                echo '<option selected value="' . $valor->id_cad_tipo . '">' . $valor->desc_tipo . '</option>';
            } else {
                echo '<option value="' . $valor->id_cad_tipo . '">' . $valor->desc_tipo . '</option>';
            }
        }
        echo '</select>';
    }

    //==============================USUÁRIO==============================

    //inserir usuário
    public function inserir_usuario($nome_usuario, $email, $senha)
    {
        // Instancia o Model e tenta inserir o usuário
        $objUsuario = new Usuario();
        return $objUsuario->inserirUsuario($nome_usuario, $email, $senha);
    }

    //consultar usuario
    public function consultar_usuario($nome_usuario)
    {
        //instanciar a classe Usuario
        $objUsuario = new Usuario();
        //invoca o método de consulta
        if ($objUsuario->consultarUsuario($nome_usuario) == false) {
            //incluir a view
            include_once 'view/consultar_usuario.php';
            //mostrar mensagem
            $this->mostrarMensagem("Erro ao consultar banco!");
        } else {
            //resultado da consulta
            $resultado = $objUsuario->consultarUsuario($nome_usuario);
            //incluir a view
            include_once 'view/consultar_usuario.php';
        }
    }

    //alterar usuario
    public function alterar_usuario($id_cad_usuario, $nome_usuario, $email, $senha)
    {
        //instanciar a classe usuario
        $objUsuario = new Usuario();
        //invoca o método de alteração
        if ($objUsuario->alterarUsuario($id_cad_usuario, $nome_usuario, $email, $senha) == true) {
            $resultado = $objUsuario->consultarUsuario(null);
            //incluir a view
            include_once 'view/consultar_usuario.php';
            //mostrar mensagem
            $this->mostrarMensagem("Usuario alterado com sucesso!");
        } else {
            //incluir a view
            include_once 'view/consultar_usuariophp';
            //mostrar mensagem
            $this->mostrarMensagem("Erro ao alterar Usuario!");
        }
    }

    //excluir usuario
    public function excluir_usuario($id_cad_usuario)
    {
        //instanciar a classe Plano
        $objUsuario = new Usuario();
        //invoca o método de exclusão
        if ($objUsuario->excluirUsuario($id_cad_usuario) == true) {
            //incluir a view
            include_once 'view/consultar_usuario.php';
            //mostrar mensagem
            $this->mostrarMensagem("Usuário excluído com sucesso!");
        } else {
            //incluir a view
            include_once 'view/consultar_usuario.php';
            //mostrar mensagem
            $this->mostrarMensagem("Erro ao excluir usuário!");
        }
    }

    public function modal_alterar_usuario($id_cad_usuario, $nome_usuario, $email, $senha)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="alterar_usuario' . $id_cad_usuario . '" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">';
        echo ' <div class="modal-dialog">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="exampleModalLabel">Alterar Usuário</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '<form method="post" action="index.php">';
        echo '  <div class="modal-body">';
        echo '     <label for="nome_usuario" class="form-label">Usuário:</label>';
        echo '     <input type="text" class="form-control" name="nome_usuario" value="' . $nome_usuario . '">';
        echo '     <label for="email" class="form-label">E-mail:</label>';
        echo '     <input type="email" class="form-control" name="email" value="' . $email . '">';
        echo '     <label for="senha" class="form-label">Senha:</label>';
        echo '     <input type="password" class="form-control" name="password" value="' . $senha . '">';
        echo '  </div>';
        echo '  <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_usuario" value="' . $id_cad_usuario . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>';
        echo '    <button type="submit" name="alterar_usuario" class="btn btn-primary">Alterar</button>';
        echo '  </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    public function modal_excluir_usuario($id_cad_usuario, $nome_usuario)
    {
        echo '<!-- Modal -->';
        echo '<div class="modal fade" id="excluir_usuario' . $id_cad_usuario . '" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">';
        echo ' <div class="modal-dialog">';
        echo '     <div class="modal-content">';
        echo '      <div class="modal-header">';
        echo '         <h5 class="modal-title" id="exampleModalLabel">Excluir Usuario</h5>';
        echo '         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        echo '      </div>';
        echo '  <div class="modal-body">';
        echo $nome_usuario;
        echo '  </div>';
        echo '<form method="post" action="index.php">';
        echo ' <div class="modal-footer">';
        echo '    <input type="hidden" name="id_cad_usuario" value="' . $id_cad_usuario . '">';
        echo '    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>';
        echo '    <button type="submit" name="excluir_usuario" class="btn btn-danger">Excluir</button>';
        echo ' </div>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    /**
     * Calcula e formata o total de recebimentos para um dado mês/ano.
     */
    public function viewRecebimento($ano = null, $mes = null, $id_usuario)
    {
        $objLancamento  = new Lancamento();
        $resultado      = $objLancamento->getReceitasPorMesAno($ano, $mes, $id_usuario);
        $recebimentoMes = 'R$ 0,00';
        if (! empty($resultado)) {
            $total          = $resultado[0];
            $recebimentoMes = 'R$ ' . number_format($total->total, 2, ',', '.');
        }
        return $recebimentoMes;
    }

    /**
     * Calcula e formata o total de pagamentos (despesas) para um dado mês/ano.
     */
    public function viewPagamento($ano = null, $mes = null, $id_usuario)
    {
        $objLancamento = new Lancamento();
        $resultado     = $objLancamento->getDespesasPorMesAno($ano, $mes, $id_usuario);
        $pagamentoMes  = 'R$ 0,00';
        if (! empty($resultado)) {
            $total        = $resultado[0];
            $pagamentoMes = 'R$ ' . number_format($total->total, 2, ',', '.');
        }
        return $pagamentoMes;
    }

    /**
     * Calcula e formata o saldo (receitas - despesas) para um dado mês/ano.
     */
    public function viewSaldo($ano = null, $mes = null, $id_usuario)
    {
        // Buscar valores brutos (não formatados)
        $valorReceita = $this->getTotalReceitas($ano, $mes, $id_usuario);
        $valorDespesa = $this->getTotalDespesas($ano, $mes, $id_usuario);

        $saldo = $valorReceita - $valorDespesa;

        return 'R$ ' . number_format($saldo, 2, ',', '.');
    }

    /**
     * Obtém o valor numérico total das receitas para os filtros.
     */
    public function getTotalReceitas($ano, $mes, $id_usuario)
    {
        $objLanc = new Lancamento();
        return $objLanc->getTotalPorTipo(1, $ano, $mes, $id_usuario);
    }

    /**
     * Obtém o valor numérico total das despesas para os filtros.
     */
    public function getTotalDespesas($ano, $mes, $id_usuario)
    {
        $objLanc = new Lancamento();
        return $objLanc->getTotalPorTipo(2, $ano, $mes, $id_usuario);
    }

}
