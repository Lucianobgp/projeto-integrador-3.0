<?php
// incluir a classe conexão
include_once 'Conexao.class.php';

/**
 * Classe Forma (Model)
 *
 * Representa a entidade 'forma de pagamento' e é responsável por todas as interações
 * com a tabela `tb_cad_forma` no banco de dados.
 * Herda da classe Conexao para obter a conexão com o banco.
 */
class Forma extends Conexao
{
    // =================================================================
    // Atributos da classe (correspondem às colunas da tabela)
    // =================================================================
    private $id_cad_forma;
    private $desc_forma;
    private $id_cad_usuario;

    // =================================================================
    // Getters & Setters para os atributos
    // =================================================================
    public function getIdCadForma()
    {
        return $this->id_cad_forma;
    }

    public function setIdCadForma($id_cad_forma)
    {
        $this->id_cad_forma = $id_cad_forma;

        return $this;
    }

    public function getDescForma()
    {
        return $this->desc_forma;
    }

    public function setDescForma($desc_forma)
    {
        $this->desc_forma = $desc_forma;

        return $this;
    }

    public function getIdCadUsuario()
    {
        return $this->id_cad_usuario;
    }

    public function setIdCadUsuario($id_cad_usuario)
    {
        $this->id_cad_usuario = $id_cad_usuario;
    }

    // =================================================================
    // Método para INSERIR uma nova forma de pagamento.
    // =================================================================
    /**
     * Insere uma nova forma de pagamento no banco de dados.
     *
     * @param string $desc_forma Descrição da forma de pagamento.
     * @param int $id_cad_usuario ID do usuário proprietário.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function inserirForma($desc_forma, $id_cad_usuario)
    {
        // Define os atributos do objeto, tratando os dados (ex: para maiúsculas).
        $this->setDescForma(mb_strtoupper($desc_forma, 'UTF-8'));
        $this->setIdCadUsuario($id_cad_usuario);

        // Monta a query SQL para inserção usando prepared statements.
        $sql = "INSERT INTO tb_cad_forma (id_cad_forma, desc_forma, id_cad_usuario) VALUES (NULL, :desc_forma, :id_cad_usuario)";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            // Associa os valores aos parâmetros da query para evitar SQL Injection.
            $query->bindValue(':desc_forma', $this->getDescForma(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);

            $query->execute();
            return true;

        } catch (PDOException $e) {
            // Em caso de erro, retorna false. Opcional: registrar o erro em um log.
            // error_log("Erro ao inserir forma de pagamento: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para CONSULTAR formas de pagamento.
    // =================================================================
    /**
     * Consulta formas de pagamento com base na descrição e no ID do usuário.
     *
     * @param string|null $desc_forma Descrição para filtrar a busca (opcional).
     * @param int $id_cad_usuario ID do usuário para filtrar os resultados.
     * @return array|false Retorna um array de objetos com os resultados ou false em caso de erro.
     */
    public function consultarForma($desc_forma, $id_cad_usuario)
    {
        $this->setDescForma($desc_forma);
        $this->setIdCadUsuario($id_cad_usuario);

        // Monta a query SQL base.
        $sql = "SELECT * FROM tb_cad_forma where true ";

        // Se uma descrição foi fornecida, adiciona um filtro LIKE.
        if ($this->getDescForma() != null) {
            $sql .= " and desc_forma like :desc_forma";
        }

        // Filtro obrigatório por ID do usuário para garantir a privacidade dos dados.
        $sql .= " and id_cad_usuario = :id_cad_usuario";

        // Ordena os resultados pela descrição.
        $sql .= " order by desc_forma ";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            // Associa o valor da descrição se ele foi fornecido.
            if ($this->getDescForma() != null) {
                $this->setDescForma("%" . $desc_forma . "%");
                $query->bindValue(':desc_forma', $this->getDescForma(), PDO::PARAM_STR);
            }
            // Associa o ID do usuário.
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);

            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            // error_log("Erro ao consultar forma de pagamento: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para ALTERAR uma forma de pagamento existente.
    // =================================================================
    /**
     * Altera os dados de uma forma de pagamento existente.
     *
     * @param int $id_cad_forma ID da forma a ser alterada.
     * @param string $desc_forma Nova descrição.
     * @param int $id_cad_usuario ID do usuário proprietário.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function alterarForma($id_cad_forma, $desc_forma, $id_cad_usuario)
    {
        $this->setIdCadForma($id_cad_forma);
        $this->setDescForma(mb_strtoupper($desc_forma, 'UTF-8'));
        $this->setIdCadUsuario($id_cad_usuario);

        // A cláusula WHERE inclui o id_cad_usuario para garantir que um usuário não altere dados de outro.
        $sql = "UPDATE tb_cad_forma SET desc_forma = :desc_forma WHERE id_cad_forma = :id_cad_forma and id_cad_usuario = :id_cad_usuario";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            $query->bindValue(':id_cad_forma', $this->getIdCadForma(), PDO::PARAM_INT);
            $query->bindValue(':desc_forma', $this->getDescForma(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);

            $query->execute();
            return true;

        } catch (PDOException $e) {
            // error_log("Erro ao alterar forma de pagamento: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para EXCLUIR uma forma de pagamento.
    // =================================================================
    /**
     * Exclui uma forma de pagamento, verificando antes se ela está em uso.
     *
     * @param int $id_cad_forma ID da forma a ser excluída.
     * @param int $id_cad_usuario ID do usuário proprietário.
     * @return string Retorna "sucesso", "em_uso" ou "falha".
     */
    public function excluirForma($id_cad_forma, $id_cad_usuario)
    {
        $this->setIdCadForma($id_cad_forma);
        $this->setIdCadUsuario($id_cad_usuario);

        try {
            $bd = $this->conectar();

            // Passo 1: Verificar se a forma está em uso por algum lançamento para manter a integridade referencial.
            $sqlVerifica   = "SELECT COUNT(*) as total FROM tb_lancamento WHERE id_cad_forma = :id_cad_forma AND id_cad_usuario = :id_cad_usuario";
            $queryVerifica = $bd->prepare($sqlVerifica);
            $queryVerifica->bindValue(':id_cad_forma', $this->getIdCadForma(), PDO::PARAM_INT);
            $queryVerifica->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $queryVerifica->execute();
            $resultado = $queryVerifica->fetch(PDO::FETCH_OBJ);

            // Se a contagem for maior que 0, a forma está em uso e não pode ser excluída.
            if ($resultado && $resultado->total > 0) {
                return "em_uso"; // Retorna um status específico para o Controller tratar.
            }

            // Passo 2: Se não estiver em uso, prosseguir com a exclusão.
            $sql   = "DELETE FROM tb_cad_forma WHERE id_cad_forma = :id_cad_forma AND id_cad_usuario = :id_cad_usuario";
            $query = $bd->prepare($sql);
            $query->bindValue(':id_cad_forma', $this->getIdCadForma(), PDO::PARAM_INT);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();

            // Retorna "sucesso" se uma linha foi afetada, ou "falha" caso contrário.
            return ($query->rowCount() > 0) ? "sucesso" : "falha";

        } catch (PDOException $e) {
            // error_log("Erro ao excluir forma de pagamento: " . $e->getMessage());
            return "falha";
        }
    }
}
