<?php
//incluir classe conexao
include_once 'Conexao.class.php';
/**
 * Classe Tipo (Model)
 *
 * Representa a entidade 'tipo de lançamento' (ex: Receita, Despesa) e é responsável
 * por interações com a tabela `tb_cad_tipo` no banco de dados.
 * Esta tabela geralmente contém dados globais e não é vinculada a um usuário específico.
 * Herda da classe Conexao para obter a conexão com o banco.
 */
class Tipo extends Conexao
{
    // =================================================================
    // Atributos da classe (correspondem às colunas da tabela)
    // =================================================================
    /** @var int */
    private $id_cad_tipo;
    /** @var string */
    private $desc_tipo;

    // =================================================================
    // Getters e Setters para os atributos
    // =================================================================
    public function getIdCadTipo()
    {
        return $this->id_cad_tipo;
    }

    public function setIdCadTipo($id_cad_tipo)
    {
        $this->id_cad_tipo = $id_cad_tipo;
    }

    public function getDescTipo()
    {
        return $this->desc_tipo;
    }

    public function setDescTipo($desc_tipo)
    {
        $this->desc_tipo = $desc_tipo;
    }

    // =================================================================
    // Método para CONSULTAR tipos de lançamento.
    // =================================================================
    /**
     * Consulta os tipos de lançamento com base em uma descrição.
     *
     * @param string|null $desc_tipo Descrição para filtrar a busca (opcional).
     * @return array|false Retorna um array de objetos com os resultados ou false em caso de erro.
     */
    public function consultarTipo($desc_tipo)
    {
        // Define o atributo com o valor recebido para a consulta.
        $this->setDescTipo($desc_tipo);

        // Monta a query SQL base. O "where true" é um truque para facilitar a adição de cláusulas AND.
        $sql = "SELECT * FROM tb_cad_tipo WHERE true";

        // Se uma descrição foi fornecida, adiciona um filtro LIKE para busca parcial.
        if ($this->getDescTipo() != null) {
            $sql .= " AND desc_tipo LIKE :desc_tipo";
        }

        // Ordena os resultados pela descrição em ordem descendente.
        $sql .= " ORDER BY desc_tipo DESC";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            // Associa o valor da descrição se ele foi fornecido, adicionando os wildcards (%) para o LIKE.
            if ($this->getDescTipo() != null) {
                $this->setDescTipo("%" . $desc_tipo . "%");
                $query->bindValue(':desc_tipo', $this->getDescTipo(), PDO::PARAM_STR);
            }

            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            // Em caso de erro, retorna false. Opcional: registrar o erro em um log.
            // error_log("Erro ao consultar tipo de lançamento: " . $e->getMessage());
            return false;
        }
    }
}
