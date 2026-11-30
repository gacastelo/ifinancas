const URL_ADMIN = "../controller/AdminController.php";
$(document).ready(function() {

    $(document).on("submit", ".aprovarRequerimento", function(e) {
        e.preventDefault();

        const id = $(this).find('[name="id_requerimento"]').val();
        $.ajax({
            method: "PUT",
            url: URL_ADMIN + "?id=" + id + "&resposta=1",

            success: function(){
                alert("Requerimento aprovado com sucesso!")
                buscarRequerimentos()
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                console.log(URL_ADMIN + "?id = " + id + "&resposta=1");
            }
        })
    });

    $(document).on("submit", ".negarRequerimento", function(e) {
        e.preventDefault();

        const id = $(this).find('[name="id_requerimento"]').val();

        $.ajax({
            method: "PUT",
            url: URL_ADMIN + "?id=" + id + "&resposta=0",
            success: function(){
                alert("Requerimento recusado com sucesso!")
                buscarRequerimentos()
            },
            error: function (xhr) {
                console.log(xhr.responseText);
            }
        })
    });


    function buscarRequerimentos() {

        $.ajax({
            url: "../controller/RequerimentoController.php",
            method: "GET",
            data: {
                action: "filtrar",
                dataInicio: $("#data_inicio").val(),
                dataFinal: $("#data_fim").val(),
                categoriaId: $("#categoria").val()
            },

            success: function (resposta) {
                const requerimentos = JSON.parse(resposta);

                const tabela = $("#tabela-requerimentos");
                tabela.empty();

                requerimentos.forEach(function (requerimento) {

                    const data = requerimento.data.split("-").reverse().join("/");

                    const valor = (requerimento.valorEmCentavos / 100).toLocaleString("pt-BR", {
                        style: "currency",
                        currency: "BRL"
                    });

                    tabela.append(`
        <tr>
            <td>${data}</td>
            <td>${requerimento.descricao}</td>
            <td>${requerimento.categoria}</td>
            <td>${valor}</td>
            <td>
                ${requerimento.status === "EM_ESPERA" ? `
                    <div class="form-r">
                    <form class="aprovarRequerimento">
                        <input type="hidden" name="id_requerimento" value="${requerimento.id}">
                        <button type="submit">Aprovar</button>
                    </form>

                    <form class="negarRequerimento">
                        <input type="hidden" name="id_requerimento" value="${requerimento.id}">
                        <button type="submit">Negar</button>
                    </form>
                    </div>
                ` : `
                    ${requerimento.status}
                `}
            </td>
        </tr>
    `);
                });
            },
            error: function (xhr) {
                console.log(xhr.responseText);
            }
        });
    }


});
