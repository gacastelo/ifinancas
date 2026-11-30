$(document).ready(function () {

    function buscarRequerimentos() {

        $.ajax({
            url: "../controller/RequerimentoController.php",
            method: "GET",
            data: {
                action: "filtrar",
                dataInicio: $("#data_inicio").val(),
                dataFinal: $("#data_fim").val(),
                categoriaId: $("#categoria").val(),
                idUsuario: $("#idUsuario").val()
            },

            success: function (resposta) {
                console.log($("#idUsuario").val());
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
                            <td>${requerimento.status.replace("_", " ")}</td>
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
