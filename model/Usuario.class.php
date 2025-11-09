<?php
// incluir classe conexão
include_once 'Conexao.class.php';
/**
 * Classe Usuario (Model)
 *
 * Representa a entidade 'usuário' e é responsável por todas as interações
 * com a tabela `tb_cad_usuario` no banco de dados, incluindo CRUD,
 * autenticação e gerenciamento de senhas.
 * Herda da classe Conexao para obter a conexão com o banco.
 */
class Usuario extends Conexao
{
    // =================================================================
    // Atributos da classe (correspondem às colunas da tabela)
    // =================================================================
    /** @var int */
    private $id_cad_usuario;
    /** @var string */
    private $nome_usuario;
    /** @var string */
    private $email;
    /** @var string */
    private $senha;

    // =================================================================
    // Getters e Setters para os atributos
    // =================================================================
    public function getIdCadUsuario()
    {
        return $this->id_cad_usuario;
    }

    public function setIdCadUsuario($id_cad_usuario)
    {
        $this->id_cad_usuario = $id_cad_usuario;
    }

    public function getNomeUsuario()
    {
        return $this->nome_usuario;
    }

    public function setNomeUsuario($nome_usuario)
    {
        $this->nome_usuario = $nome_usuario;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function getSenha()
    {
        return $this->senha;
    }

    public function setSenha($senha)
    {
        $this->senha = $senha;
    }

    // =================================================================
    // MÉTODOS DE INTERAÇÃO COM O BANCO DE DADOS (CRUD)
    // =================================================================

    /**
     * Insere um novo usuário no banco de dados com senha criptografada.
     *
     * @param string $nome_usuario Nome do usuário.
     * @param string $email E-mail do usuário (deve ser único).
     * @param string $senha Senha em texto puro.
     * @return bool Retorna true em caso de sucesso, false em caso de falha (ex: e-mail duplicado).
     */
    public function inserirUsuario($nome_usuario, $email, $senha)
    {
        // Gera um hash seguro da senha para armazenamento.
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $this->setNomeUsuario($nome_usuario);
        $this->setEmail($email);
        $this->setSenha($senha_hash);

        $sql = "INSERT INTO tb_cad_usuario (id_cad_usuario, nome_usuario, email, senha)
                VALUES (NULL, :nome_usuario, :email, :senha)";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            $query->bindValue(':nome_usuario', $this->getNomeUsuario(), PDO::PARAM_STR);
            $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
            $query->bindValue(':senha', $this->getSenha(), PDO::PARAM_STR);

            $query->execute();
            return true;

        } catch (PDOException $e) {
            // A falha pode ocorrer por uma constraint UNIQUE no e-mail, por exemplo.
            return false;
        }
    }

    /**
     * Consulta usuários com base em um nome.
     *
     * @param string|null $nome_usuario Nome para filtrar a busca (opcional).
     * @return array|false Retorna um array de objetos com os resultados ou false em caso de erro.
     */
    public function consultarUsuario($nome_usuario)
    {
        $this->setNomeUsuario($nome_usuario);

        $sql = "SELECT * FROM tb_cad_usuario WHERE true ";

        // Se um nome foi fornecido, adiciona um filtro LIKE.
        if ($this->getNomeUsuario() != null) {
            $sql .= " AND nome_usuario LIKE :nome_usuario";
        }

        $sql .= " ORDER BY nome_usuario ";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            if ($this->getNomeUsuario() != null) {
                $this->setNomeUsuario("%" . $nome_usuario . "%");
                $query->bindValue(':nome_usuario', $this->getNomeUsuario(), PDO::PARAM_STR);
            }

            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Altera os dados de um usuário, incluindo a senha que será criptografada.
     *
     * @param int $id_cad_usuario ID do usuário a ser alterado.
     * @param string $nome_usuario Novo nome.
     * @param string $email Novo e-mail.
     * @param string $senha Nova senha em texto puro.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function alterarUsuario($id_cad_usuario, $nome_usuario, $email, $senha)
    {
        $this->setIdCadUsuario($id_cad_usuario);
        $this->setNomeUsuario($nome_usuario);
        $this->setEmail($email);

        // Sempre gera um novo hash para a senha ao alterar.
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        $this->setSenha($senha_hash);

        $sql = "UPDATE tb_cad_usuario SET nome_usuario = :nome_usuario, email = :email, senha = :senha WHERE id_cad_usuario = :id_cad_usuario";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->bindValue(':nome_usuario', $this->getNomeUsuario(), PDO::PARAM_STR);
            $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
            $query->bindValue(':senha', $this->getSenha(), PDO::PARAM_STR);

            $query->execute();
            return true;

        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Exclui um usuário do banco de dados.
     *
     * @param int $id_cad_usuario ID do usuário a ser excluído.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function excluirUsuario($id_cad_usuario)
    {
        $this->setIdCadUsuario($id_cad_usuario);

        $sql = "DELETE FROM tb_cad_usuario WHERE id_cad_usuario = :id_cad_usuario";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();

            // O comando 'print' abaixo é geralmente usado para depuração e pode ser removido em produção.
            // print "Excluido";
            return true;

        } catch (PDOException $e) {
            return false;
        }
    }

    // =================================================================
    // MÉTODOS DE AUTENTICAÇÃO E VALIDAÇÃO
    // =================================================================

    /**
     * Valida as credenciais de login (e-mail e senha).
     *
     * @param string $email E-mail fornecido no login.
     * @param string $senha Senha em texto puro fornecida no login.
     * @return bool Retorna true se as credenciais forem válidas, false caso contrário.
     */
    public function validarLogin($email, $senha)
    {
        // Busca o hash da senha do usuário correspondente ao e-mail.
        $sql = "SELECT senha FROM tb_cad_usuario WHERE email = :email";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':email', $email, PDO::PARAM_STR);
            $query->execute();
            $user = $query->fetch(PDO::FETCH_ASSOC);

            // Se o usuário foi encontrado, compara a senha fornecida com o hash armazenado.
            if ($user) {
                // password_verify é a função segura para essa verificação.
                return password_verify($senha, $user['senha']);
            }

            return false;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Verifica se um e-mail já existe no banco de dados.
     *
     * @param string $email O e-mail a ser verificado.
     * @return bool Retorna true se o e-mail existir, false caso contrário.
     */
    public function validarEmail($email)
    {
        $this->setEmail($email);

        $sql = "SELECT COUNT(*) AS quantidade FROM tb_cad_usuario WHERE email = :email";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
            $query->execute();

            $resultado  = $query->fetchAll(PDO::FETCH_OBJ);
            $quantidade = 0;
            if (! empty($resultado)) {$quantidade = $resultado[0]->quantidade;}

            if ($quantidade == 1) {
                return true;
            } else {
                return false;
            }

        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Altera a senha de um usuário com base no e-mail (usado para recuperação de senha).
     *
     * @param string $email E-mail do usuário cuja senha será alterada.
     * @param string $senha Nova senha em texto puro.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function alterarSenha($email, $senha)
    {
        // Gera um hash seguro da nova senha.
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $this->setEmail($email);
        $this->setSenha($senha_hash);

        $sql = "UPDATE tb_cad_usuario SET senha = :senha WHERE email = :email";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
            $query->bindValue(':senha', $this->getSenha(), PDO::PARAM_STR);

            $query->execute();
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Obtém o ID de um usuário a partir do seu e-mail.
     *
     * @param string $email E-mail do usuário.
     * @return int|false Retorna o ID do usuário ou false se não for encontrado.
     */
    public function idCadUsuario($email)
    {
        $this->setEmail($email);

        $sql = "SELECT id_cad_usuario FROM tb_cad_usuario WHERE email= :email";

        try {
            //conectar com o banco
            $bd = $this->conectar();
            //preparar o sql
            $query = $bd->prepare($sql);
            //blidagem dos dados
            $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
            //excutar a query
            $query->execute();
            //retorna o resultado
            $resultado = $query->fetchAll(PDO::FETCH_OBJ);
            //verificar o resultado
            foreach ($resultado as $key => $valor) {
                $id_cad_usuario = $valor->id_cad_usuario;
            }
            return $id_cad_usuario;

        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Processa a alteração de senha para um usuário logado, validando a senha atual.
     *
     * @param int $id_cad_usuario ID do usuário logado.
     * @param string $senha_atual Senha atual para verificação.
     * @param string $nova_senha Nova senha desejada.
     * @param string $confirma_senha Confirmação da nova senha.
     * @return string Retorna um código de status ('ok', 'senha_atual_incorreta', etc.).
     */
    public function alterarSenhaUsuario($id_cad_usuario, $senha_atual, $nova_senha, $confirma_senha)
    {
        // Conectar ao banco
        $bd = $this->conectar();

        // Buscar senha atual
        $sql   = "SELECT senha FROM tb_cad_usuario WHERE id_cad_usuario = :id";
        $query = $bd->prepare($sql);
        $query->bindValue(':id', $id_cad_usuario, PDO::PARAM_INT);
        $query->execute();
        $usuario = $query->fetch(PDO::FETCH_ASSOC);

        if (! $usuario) {
            return "usuario_nao_encontrado";
        }

        // Verificar senha atual
        if (! password_verify($senha_atual, $usuario['senha'])) {
            return "senha_atual_incorreta";
        }

        // Validar confirmação da nova senha
        if ($nova_senha !== $confirma_senha) {
            return "nova_confirma_diferente";
        }

        // Validar comprimento mínimo da nova senha
        if (strlen($nova_senha) < 6) {
            return "nova_senha_curta";
        }

        // Atualizar senha com hash
        $senha_hash  = password_hash($nova_senha, PASSWORD_DEFAULT);
        $sqlUpdate   = "UPDATE tb_cad_usuario SET senha = :senha WHERE id_cad_usuario = :id";
        $queryUpdate = $bd->prepare($sqlUpdate);
        $queryUpdate->bindValue(':senha', $senha_hash, PDO::PARAM_STR);
        $queryUpdate->bindValue(':id', $id_cad_usuario, PDO::PARAM_INT);
        $queryUpdate->execute();

        return "ok";
    }

    /**
     * Obtém os anos e meses distintos onde um usuário possui lançamentos.
     * Útil para popular filtros de data na interface.
     *
     * @param int $idUsuario ID do usuário.
     * @return array Retorna um array com 'anos' e 'meses'.
     */
    public function getAnosEMesesLancamentos($idUsuario)
    {
        try {
            $bd = $this->conectar();

            $sql = "SELECT DISTINCT YEAR(data_venc) AS ano, MONTH(data_venc) AS mes
                FROM tb_lancamento
                WHERE id_cad_usuario = :idUsuario
                ORDER BY ano DESC, mes DESC";
            $query = $bd->prepare($sql);
            $query->bindValue(':idUsuario', $idUsuario, PDO::PARAM_INT);
            $query->execute();
            $disponiveis = $query->fetchAll(PDO::FETCH_ASSOC);

            // Processa o resultado para separar anos e meses.
            $anosDisponiveis  = [];
            $mesesDisponiveis = [];

            if ($disponiveis) {
                $anosDisponiveis = array_unique(array_column($disponiveis, 'ano'));
                foreach ($anosDisponiveis as $anoTemp) {
                    $mesesAno                   = array_column(array_filter($disponiveis, fn($d) => $d['ano'] == $anoTemp), 'mes');
                    $mesesDisponiveis[$anoTemp] = $mesesAno;
                }
            }

            return [
                'anos'  => $anosDisponiveis,
                'meses' => $mesesDisponiveis,
            ];

        } catch (PDOException $e) {
            return ['anos' => [], 'meses' => []];
        }
    }
}
