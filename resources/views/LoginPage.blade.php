<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duo.GG</title>

    @vite('resources/css/app.css') <!-- conexao com o arquivo css -->
</head>

<body>
    <header>
        <!-- <img src="/Duo logo.png" alt="Imagem para voltar para o inicio"><br> -->
        <h1 class="textoTopo"><strong>Duo.GG</strong></h1>
    </header>
    <main>
        <div class="modalLogin">
            <h1><strong class="textoPaginaAtual">Login</strong></h1><br>
            <input type="text" class="email" placeholder="email"><br><br>
            <input type="password" class="password" placeholder="senha"><br>
            <button class="buttonLogar"><strong>Logar</strong></button><br><br>
            <p><strong>Caso não tenha login cadastre</strong></p>
            <button class="buttonCadastrar"><a href="/Cadastrar"><strong>Cadastrar</strong></a></button><br>
        </div>
        <!-- <img src="/FundoBody.png" alt="Imagem de fundo"> -->
    </main>
    <footer>
        <em>Criado por github.com/VBatistaES</em>
    </footer>
</body>

</html>