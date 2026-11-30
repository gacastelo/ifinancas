$(document).ready(function () {

        const modal = document.getElementById("janelaRequerimentos");

        $("#adicionar_requerimento").on("click", function () {
            modal.showModal();
        });

        $("#fecharModal, #cancelarModal").on("click", function () {
            modal.close();
        });

        modal.addEventListener("click", function (e) {
            if (e.target === modal) {
                modal.close();
            }
        });

        $("#formRequerimentos").on("submit", function (e) {
            e.preventDefault();
            $.ajax({
                url: "../controller/RequerimentoController.php",
                method: "POST",
                data:{
                    descricao: $("#descricao").val(),
                    idCategoria: $("#categoria_mov").val(),
                    valorEmCentavos: $("#valor").val(),
                    data: $("#data").val(),
                    idUsuario: $("#idUsuario").val()
                },
                success: function () {
                    modal.close();
                    alert("Requerimento realizado com sucesso!");
                    buscarRequerimentos()
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            })
        })

$("#botao_filtrar").on("click", buscarRequerimentos);
function buscarRequerimentos() {

    $.ajax({
        url: "../controller/RequerimentoController.php",
        method: "GET",
        data: {
            action: "filtrar",
            dataInicio: $("#data_inicio").val(),
            dataFinal: $("#data_fim").val(),
            categoriaId: $("#categoria").val(),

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


                const classe = {
                    APROVADO: 'aprovado',
                    REPROVADO: 'reprovado',
                    EM_ESPERA: 'espera'
                }[requerimento.status] || '';

                tabela.append(`
        <tr class="${classe}">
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
        buscarRequerimentos();}
);
