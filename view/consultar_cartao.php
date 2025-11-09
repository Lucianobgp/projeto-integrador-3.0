<?php
    // consultar_cartao.php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    global $resultado_consulta, $objController;

    // ==============================
    // Mostrar mensagem via PRG (Post/Redirect/Get)
    // ==============================
    if (isset($_GET['msg'])) {
        switch ($_GET['msg']) {
            case 'cadastrado':
                $objController->mostrarMensagem("Cartão cadastrado com sucesso!");
                break;

            case 'alterado':
                $objController->mostrarMensagem("Cartão alterado com sucesso!");
                break;

            case 'excluido':
                $objController->mostrarMensagem("Cartão excluído com sucesso!");
                break;

            case 'erro_em_uso':
                $objController->mostrarMensagem("Este cartão não pode ser excluído pois está sendo utilizado por um ou mais lançamentos.");
                break;

            case 'nenhum_resultado':
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var myModal = new bootstrap.Modal(document.getElementById('modalAvisoConsulta'));
                        myModal.show();
                    });
                </script>";
                break;
            
            case 'erro_num_cartao':
                $objController->mostrarMensagem("O número do cartão deve ter exatamente 16 dígitos.");
                break;

            default:
                break;
        }
    }

    // Prepara os dados da tabela
    $dados_cartoes = is_array($resultado_consulta) ? $resultado_consulta : [];
?>
<!doctype html>
<html lang="pt-br">

<head>
    <title>Consulta de Cartões</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- BOOTSTRAP E ICONES -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.bootstrap5.min.css">

    <!-- CSS PERSONALIZADO -->
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/cartao_cns.css">
</head>

<body class="consulta-cartao">
    <?php include 'menu.php'; ?>

    <div class="main-content consulta-main">
        <div class="content-wrapper consulta-content">
            <div class="card consulta-card">
                <div class="card-header consulta-card-header text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-credit-card"></i>
                        <span>Consulta de Cartões</span>
                    </h4>
                </div>

                <!-- FORMULÁRIO DE CONSULTA -->
                <div class="search-box consulta-search-box">
                    <form method="post" action="index.php" class="row g-3 align-items-center">
                        <div class="col-md-8">
                            <input type="text" name="nome_cartao" id="pesquisa-cartao" class="form-control" placeholder="Pesquisar cartões...">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" name="consultar_cartao" class="btn btn-pesquisar consulta-pesquisar w-100">
                                <i class="bi bi-search"></i> Pesquisar
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive consulta-table-responsive">
                    <?php if (count($dados_cartoes) > 0): ?>
                        <table id="listar-cartao" class="table table-striped table-bordered consulta-table" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="text-center">Bandeira do Cartão</th>
                                    <th class="text-center">Nome do Cartão</th>
                                    <th class="text-center">Número do Cartão</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dados_cartoes as $cartao): ?>
                                <tr>
                                    <td class="text-center"><?php echo htmlspecialchars($cartao->nome_band ?? $cartao['nome_band'] ?? '') ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($cartao->nome_cartao ?? $cartao['nome_cartao'] ?? '') ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($objController->mascaraCartao($cartao->num_cartao ?? $cartao['num_cartao'] ?? '')) ?></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-outline-primary btn-action consulta-btn-action"
                                            data-bs-toggle="modal"
                                            data-bs-target="#alterar_cartao<?php echo $cartao->id_cad_cartao ?? $cartao['id_cad_cartao'] ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-action consulta-btn-action"
                                            data-bs-toggle="modal"
                                            data-bs-target="#excluir_cartao<?php echo $cartao->id_cad_cartao ?? $cartao['id_cad_cartao'] ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <?php
                                    // Modais de alterar e excluir
                                    $objController->modal_alterar_cartao(
                                        $cartao->id_cad_cartao ?? $cartao['id_cad_cartao'],
                                        $cartao->id_cad_band ?? $cartao['id_cad_band'],
                                        $cartao->nome_cartao ?? $cartao['nome_cartao'],
                                        $cartao->num_cartao ?? $cartao['num_cartao']
                                    );
                                    $objController->modal_excluir_cartao(
                                        $cartao->id_cad_cartao ?? $cartao['id_cad_cartao'],
                                        $cartao->nome_cartao ?? $cartao['nome_cartao']
                                    );
                                ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert text-center mx-3 mt-2" style="background-color: #7c3aed; color: #ffd700;">Nenhum cartão encontrado. Refine sua busca ou <a href="index.php?pagina=inserir_cartao" class="alert-link" style="color: #fff; text-decoration: underline;">adicione um novo cartão</a>.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.bootstrap5.min.js"></script>

    <script>
    $(document).ready(function() {
        if($('#listar-cartao').length && $('#listar-cartao tbody tr').length>0){
            var tabela = $('#listar-cartao').DataTable({
                lengthMenu: [5,10],
                pageLength: 5,
                order: [],
                dom: 't<"bottom"ip>',
                language: {
                    emptyTable:"Nenhum registro encontrado na tabela",
                    info:"Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty:"Mostrando 0 a 0 de 0 registros",
                    infoFiltered:"(filtrado de _MAX_ registros no total)",
                    lengthMenu:"Exibir _MENU_ resultados por página",
                    paginate:{next:"Próximo", previous:"Anterior"}
                }
            });

            // 🔍 Input externo busca em todas as colunas
            $('#pesquisa-cartao').on('keyup', function() {
                tabela.search(this.value).draw();
            });
        }
    });
    </script>

</body>
</html>
