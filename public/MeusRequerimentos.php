<?php

session_start();

if (!isset($_SESSION["idUsuario"]) || !$_SESSION["isAdmin"]) {
    header("Location: index.php");
    exit();
}

require "../service/FinancaService.php";
require "../service/CategoriaService.php";

$financaService = new FinancaService();
$categoriaService = new CategoriaService();
$categorias = $categoriaService->getAll();
?> 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Requerimentos</title>
    <link rel="stylesheet" href="resources/css/requerente.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="resources/js/financa.js" defer></script>
    <script src="resources/js/usuario.js" defer></script>
</head>
<body>

    <header>
        <div class="saldo">
                <span>Saldo atual</span>
                <h2 id="saldo"><?=$financaService->getSaldo();?></h2>
        </div>
    
        <div>
            <?= (isset($_SESSION["isAdmin"]) && $_SESSION["isAdmin"]) ? "<a href='admin.php' class='botao_admin'>Área Administrativa</a>" : ""?>
            <?= isset($_SESSION["idUsuario"]) ? "<a href='logout.php' class='botao_logout' id='logout'>Logout</a>" : "<a href='login.php' class='botao_entrar'>Entrar</a>"?>
            <a href="#" class="botao_adicionar_requerimento"onclick="abrirJanelaRequerimento(); return false;">
                Adicionar requerimento
            </a>
        </div>

    </header>

    <section class="requerimentos">
        <h2>Meus requerimentos</h2>
    </section>

    <dialog id="janelaRequerimento">

        <h2>Adicionar requerimento</h2>

        <form id="formRequerimento">

            <label for="descricaoRequerimento">Descrição do requerimento:</label>
            <textarea id="descricaoRequerimento" name="descricao" placeholder="Descreva sua solicitação..." required></textarea>

            <label for="opcoes_cat">Categoria:</label>
            <select id="opcoes_cat" name="opcoes_cat" required>
                <option value="">Selecione uma categoria</option>
                <?php foreach ($categorias as $categoria) { ?>
                    <option value="<?=$categoria['id']?>">
                        <?=$categoria['nome']?>
                    </option>
                <?php } ?>
            </select>

            <label for="valor">Digite o valor aproximado (R$):</label>
            <input type="number" id="valor" name="valor" step="0.01" min="0.01" placeholder="Ex: 50,00" required>

            <label for="data_limite">Data limite:</label>
            <input type="date" id="data_limite" name="data_limite" required>
            
            <div class="acoes_requerimento">

                <button type="submit">
                    Enviar requerimento
                </button>

                <button type="button" onclick="fecharJanelaRequerimento()">
                    Cancelar
                </button>

            </div>

        </form>

    </dialog>

        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Descrição</th>
                    <th>Categoria</th>
                    <th>Valor</th>
                    <th>Data limite</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody id="tabela-requerimentos">
            </tbody>
    </table>


</body>
</html>
