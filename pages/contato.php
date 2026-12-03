<?php
$nome = $_POST["nome"];
$email = $_POST["email"];
$telefone = $_POST["telefone"];
$assunto = $_POST["assunto"];
$mensagemUser = $_POST["mensagem"];

$mensagem = "";

if ($nome == "") {
    $mensagem = "Campo nome vazio. Envio incompleto";
}else if ($email == "") {
    $mensagem = "Campo email vazio. Envio incompleto";
}else if ($telefone == "") {
    $mensagem = "Campo telefone vazio. Envio incompleto";
}else if ($assunto == "") {
    $mensagem = "Campo assunto vazio. Envio incompleto";
}else if ($mensagemUser == "") {
    $mensagem = "Campo mensagem vazio. Envio incompleto";
}else{
    $mensagem = "Envio concluído";
}
 


?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensagem envio</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!--HEADER-->
    <header>
        <div class="container-logo">
            <img src="../assets/img/logo.png" alt="logo do site">
        </div>
        <nav class="menu" id="menu">
            <ul>
                <li><a href="../index.html">Início</a></li>
                <li><a href="#">História</a></li>
                <li><a href="../culturaGastronomia.html">Cultura e gastronomia</a></li>
                <li><a href="../contato.html">Contatos</a></li>
                <div class="botao-mapa">
                    <a href="https://maps.app.goo.gl/3vsKYJXYVG8F7ofU8" target="_blank">Mapa</a>
                </div>
            </ul>
        </nav>
        <div class="menu-toggle" id="menu-icon">
            <i class="material-symbols-outlined">menu</i>
        </div>
    </header>
    <!--MAIN-->
    <main>
        <div class="mensagem">
            <?php
                echo $mensagem;
            ?>
        </div>
    </main>
    <!--FOOTER-->
    <footer>
        <div class="container-footer-cima">
            <div class="container-footer-cima-esquerda">
                <img src="../assets/img/logo.png" alt="logo do site">
            </div>
            <div class="container-footer-cima-meio">
                <div class="container-footer-listas">
                    <h4>Navegação</h4>
                    <ul>
                        <li><a href="../index.html">Início</a></li>
                        <li><a href="#">História</a></li>
                        <li><a href="../culturaGastronomia.html">Cultura e gastronomia</a></li>
                        <li><a href="../contato.html">Contatos</a></li>
                    </ul>
                </div>
                <div class="container-footer-listas">
                    <h4>Sites</h4>
                    <ul>
                        <li><a href="#">Site1</a></li>
                        <li><a href="#">Site2</a></li>
                        <li><a href="#">Site3</a></li>
                        <li><a href="#">Site4</a></li>
                    </ul>
                </div>
                <div class="container-footer-listas">
                    <h4>Sites</h4>
                    <ul>
                        <li><a href="#">Site1</a></li>
                        <li><a href="#">Site2</a></li>
                        <li><a href="#">Site3</a></li>
                    </ul>
                </div>
            </div>
            <div class="container-footer-cima-direita">
                <h4>Redes sociais:</h4>
                <div class="social-icons">
                    <a href="#"><img src="../assets/img/tiktok.png" alt="Email"></a>
                    <a href="#"><img src="../assets/img/facebook.png" alt="Twitter"></a>
                    <a href=""><img src="../assets/img/instagram.png" alt="Instagram"></a>
                </div>
            </div>
        </div>
        <div class="container-footer-baixo">
            <p><p>&copy; 2026 Madagáscar. Todos os direitos reservados Nathaly Louise Lesczk cunha.</p></p>
        </div>
        <div class="lemure-quatro-footer">
            <img src="../assets/img/lemureEngatinhando.png" alt="lêmure">
        </div>
    </footer>
</body>
</html>