<?php
//incluir classe conexao
include_once 'Conexao.class.php';
/**
 * Classe Plano (Model)
 *
 * Representa a entidade 'plano de contas' (categorias de receitas/despesas) e é responsável
 * por todas as interações com a tabela `tb_cad_plano` no banco de dados.
 * Herda da classe Conexao para obter a conexão com o banco.
 */
class Plano extends Conexao
{
    // =================================================================
    // Atributos da classe (correspondem às colunas da tabela)
    // =================================================================
    private $id_cad_plano;
    private $desc_plano;
    private $id_cad_usuario;

    // =================================================================
    // Getters e Setters para os atributos
    // =================================================================
    public function getIdCadPlano()
    {
        return $this->id_cad_plano;
    }

    public function setIdCadPlano($id_cad_plano)
    {
        $this->id_cad_plano = $id_cad_plano;
    }

    public function getDescPlano()
    {
        return $this->desc_plano;
    }

    public function setDescPlano($desc_plano)
    {
        $this->desc_plano = $desc_plano;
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
    // Método para INSERIR um novo plano de contas.
    // =================================================================
    /**
     * Insere um novo plano de contas no banco de dados.
     *
     * @param string $desc_plano Descrição do plano de contas.
     * @param int $id_cad_usuario ID do usuário proprietário.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function inserirPlano($desc_plano, $id_cad_usuario)
    {
        // Define os atributos do objeto, tratando os dados (ex: para maiúsculas).
        $this->setDescPlano(mb_strtoupper($desc_plano, 'UTF-8'));
        $this->setIdCadUsuario($id_cad_usuario);

        // Monta a query SQL para inserção usando prepared statements.
        $sql = "INSERT INTO tb_cad_plano (id_cad_plano, desc_plano, id_cad_usuario) VALUES (NULL, :desc_plano, :id_cad_usuario)";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            // Associa os valores aos parâmetros da query para evitar SQL Injection.
            $query->bindValue(':desc_plano', $this->getDescPlano(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);

            $query->execute();
            return true;

        } catch (PDOException $e) {
            // Em caso de erro, retorna false. Opcional: registrar o erro em um log.
            // error_log("Erro ao inserir plano de contas: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para CONSULTAR planos de contas.
    // =================================================================
    /**
     * Consulta planos de contas com base na descrição e no ID do usuário.
     *
     * @param string|null $desc_plano Descrição para filtrar a busca (opcional).
     * @param int $id_cad_usuario ID do usuário para filtrar os resultados.
     * @return array|false Retorna um array de objetos com os resultados ou false em caso de erro.
     */
    public function consultarPlano($desc_plano, $id_cad_usuario)
    {
        $this->setDescPlano($desc_plano);
        $this->setIdCadUsuario($id_cad_usuario);

        // Monta a query SQL base.
        $sql = "SELECT * FROM tb_cad_plano where true ";

        // Se uma descrição foi fornecida, adiciona um filtro LIKE.
        if ($this->getDescPlano() != null) {
            $sql .= " and desc_plano like :desc_plano";
        }

        // Filtro obrigatório por ID do usuário para garantir a privacidade dos dados.
        $sql .= " and id_cad_usuario = :id_cad_usuario";

        // Ordena os resultados pela descrição.
        $sql .= " order by desc_plano ";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            // Associa o valor da descrição se ele foi fornecido.
            if ($this->getDescPlano() != null) {
                $this->setDescPlano("%" . $desc_plano . "%");
                $query->bindValue(':desc_plano', $this->getDescPlano(), PDO::PARAM_STR);
            }
            // Associa o ID do usuário.
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);

            $query->execute();
            $resultado = $query->fetchAll(PDO::FETCH_OBJ);
            return $resultado;

        } catch (PDOException $e) {
            // error_log("Erro ao consultar plano de contas: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para ALTERAR um plano de contas existente.
    // =================================================================
    /**
     * Altera os dados de um plano de contas existente.
     *
     * @param int $id_cad_plano ID do plano a ser alterado.
     * @param string $desc_plano Nova descrição.
     * @param int $id_cad_usuario ID do usuário proprietário.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function alterarPlano($id_cad_plano, $desc_plano, $id_cad_usuario)
    {
        $this->setIdCadPlano($id_cad_plano);
        $this->setDescPlano(mb_strtoupper($desc_plano, 'UTF-8'));
        $this->setIdCadUsuario($id_cad_usuario);

        // A cláusula WHERE inclui o id_cad_usuario para garantir que um usuário não altere dados de outro.
        $sql = "UPDATE tb_cad_plano SET desc_plano = :desc_plano WHERE id_cad_plano = :id_cad_plano and id_cad_usuario = :id_cad_usuario";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            $query->bindValue(':id_cad_plano', $this->getIdCadPlano(), PDO::PARAM_INT);
            $query->bindValue(':desc_plano', $this->getDescPlano(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);

            $query->execute();
            return true;

        } catch (PDOException $e) {
            // error_log("Erro ao alterar plano de contas: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para EXCLUIR um plano de contas.
    // =================================================================
    /**
     * Exclui um plano de contas, verificando antes se ele está em uso.
     *
     * @param int $id_cad_plano ID do plano a ser excluído.
     * @param int $id_cad_usuario ID do usuário proprietário.
     * @return string Retorna "sucesso", "em_uso" ou "falha".
     */
    public function excluirPlano($id_cad_plano, $id_cad_usuario)
    {
        $this->setIdCadPlano($id_cad_plano);
        $this->setIdCadUsuario($id_cad_usuario);

        try {
            $bd = $this->conectar();

            // Passo 1: Verificar se o plano está em uso por algum lançamento para manter a integridade referencial.
            $sqlVerifica   = "SELECT COUNT(*) as total FROM tb_lancamento WHERE id_cad_plano = :id_cad_plano AND id_cad_usuario = :id_cad_usuario";
            $queryVerifica = $bd->prepare($sqlVerifica);
            $queryVerifica->bindValue(':id_cad_plano', $this->getIdCadPlano(), PDO::PARAM_INT);
            $queryVerifica->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $queryVerifica->execute();
            $resultado = $queryVerifica->fetch(PDO::FETCH_OBJ);

            // Se a contagem for maior que 0, o plano está em uso e não pode ser excluído.
            if ($resultado && $resultado->total > 0) {
                return "em_uso"; // Retorna um status específico para o Controller tratar.
            }

            // Passo 2: Se não estiver em uso, prosseguir com a exclusão.
            $sql   = "DELETE FROM tb_cad_plano WHERE id_cad_plano = :id_cad_plano AND id_cad_usuario = :id_cad_usuario";
            $query = $bd->prepare($sql);
            $query->bindValue(':id_cad_plano', $this->getIdCadPlano(), PDO::PARAM_INT);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();

            // Retorna "sucesso" se uma linha foi afetada, ou "falha" caso contrário.
            return ($query->rowCount() > 0) ? "sucesso" : "falha";

        } catch (PDOException $e) {
            // error_log("Erro ao excluir plano de contas: " . $e->getMessage());
            return "falha";
        }
    }
}
