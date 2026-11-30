$(document).ready(function () {

    const modal = document.getElementById("janelaCreditos");

    $("#adicionar_credito").on("click", function () {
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

    $("#formCreditos").on("submit", function (e) {
        e.preventDefault();
        $.ajax({
            url: "../controller/CreditoController.php",
            method: "POST",
            data:{
                descricao: $("#descricao_cred").val(),
                idCategoria: $("#categoria_cred").val(),
                valorEmCentavos: $("#valor_cred").val(),
                data: $("#data_cred").val(),
                idUsuario: $("#idUsuario_cred").val()
            },
            success: function () {
                modal.close();
                alert("Credito registrado com sucesso!");
            },
            error: function (xhr) {
                console.log(xhr.responseText);
            }
        })
    })
});
