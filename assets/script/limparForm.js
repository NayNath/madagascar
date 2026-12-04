let nome = document.getElementsByName("nome");
let email = document.getElementsByName("email");
let telefone = document.getElementsByName("telefone");
let assunto = document.getElementsByName("assunto");
let mensagem = document.getElementsByName("mensagem");

function limparFormulario() {
    nome[0].value = "";
    email[0].value = "";
    telefone[0].value = "";
    assunto[0].checked = false;
    mensagem[0].value = "";
}