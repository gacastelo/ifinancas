<?php
require_once "../service/FinancaService.php";
require_once "../service/CategoriaService.php";
require_once "../service/RequerimentoService.php";

session_start();
$financaService = new FinancaService();
$categoriaService = new CategoriaService();
$requerimentoService = new RequerimentoService();
$categorias = $categoriaService->getAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina Inicial</title>
    <link rel="stylesheet" href="resources/css/index.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="resources/js/financa.js" defer></script>
    <script src="resources/js/usuario.js" defer></script>
    <script src="resources/js/requerimento.js" defer></script>
</head>
<body>
    <header>
        <div class="saldo">
                <span>Saldo atual</span>
                <h2 id="saldo"><?=$financaService->getSaldo();?></h2>
        </div>
        <div>
            <?= isset($_SESSION["idUsuario"]) ? "<a href='meusrequerimentos.php' class='botao_meus_requerimentos' id='requerimentos'>Meus Requerimentos (". $requerimentoService->count($_SESSION["idUsuario"]) .")</a>" : ""?>
            <?= (isset($_SESSION["isAdmin"]) && $_SESSION["isAdmin"]) ? "<a href='admin.php' class='botao_admin'>Área Administrativa</a>" : ""?>
            <?= isset($_SESSION["idUsuario"]) ? "<a href='logout.php' class='botao_logout' id='logout'>Logout</a>" : "<a href='login.php' class='botao_entrar'>Entrar</a>"?>
        </div>
    </header>

    <section class="movimentacoes">
         <h2>Movimentações financeiras</h2>

        <dialog id="janelaRequerimentos">
            <div class="modal-header">
                <h2>Adicionar requerimento</h2>
                <button type="button" class="fechar-modal" id="fecharModal">&times;</button>
            </div>

            <form id="formRequerimentos">

                <div class="campo">
                    <label for="descricao">Descrição:</label>
                    <input type="text" name="descricao" id="descricao" required>
                </div>

                <div class="campo">
                    <label for="categoria_mov">Categoria:</label>
                    <select name="categoria_mov" id="categoria_mov" required>
                        <option value="">Selecione</option>
                        <?php foreach ($categorias as $categoria) {
                            echo '<option value="'.$categoria['id'].'">'.$categoria['nome'].'</option>';
                        }?>
                    </select>
                </div>

                <div class="campo">
                    <label for="valor">Valor:</label>
                    <input type="number" name="valor" id="valor" min="0.01" step="0.01" required>
                </div>

                <div class="campo">
                    <label for="data">Data:</label>
                    <input type="date" name="data" id="data" required>
                </div>
                <input type="hidden" name="idUsuario" value="<?= $_SESSION["idUsuario"] ?? null ?>">

                <div class="modal-botoes">
                    <button type="submit">Enviar requerimento</button>
                    <button type="button" id="cancelarModal">Cancelar</button>
                </div>

            </form>
        </dialog>


        <div class="filtros">

             <label for="tipo">Tipo:</label><select id="tipo">
                <option value="ALL">Todos</option>
                <option value="CREDITO">Créditos</option>
                <option value="DEBITO">Débitos</option>
            </select>

            <div class="filtro-periodo">
                <label for="data_inicio">De:</label>
                <input type="date" id="data_inicio">

                <label for="data_fim">Até:</label>
                <input type="date" id="data_fim">
            </div>

             <label for="categoria">Categoria: </label>
            <select id="categoria">
                 <option value="0" selected>Todos</option>
                 <?php foreach ($categorias as $categoria) {
                     echo '<option value="'.$categoria['id'].'">'.$categoria['nome'].'</option>';
                 }?>
             </select>

            <button id="botao_filtrar">Filtrar</button>

             <?= isset($_SESSION["idUsuario"]) ? "<button id='adicionar_requerimento'>+</button>" : ""?>
        </div>


    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Descrição</th>
                <th>Categoria</th>
                <th>Valor</th>
            </tr>
        </thead>

        <tbody id="tabela-movimentacoes">
        </tbody>
    </table>

    </section>
</body>
</html>
