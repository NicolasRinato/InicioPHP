<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 7</title>
    <style>
        body {
            margin: 0;
            font: normal 15pt Arial;
        }

        header, footer {
            height: 100px;
        }

        main {
            display: grid;
            color: white;
            place-items: center;
            margin: auto;
            background-color: lightblue;
            border-radius: 20px;
            border: 3px solid black;
            padding: 15px;
            width: 500px;
            height: 700px;
        }

        h1 {
            padding: 10px;
            background-color: aquamarine;
            color: black;
            border-radius: 30px;
        }
        section.login {
            color: black;
            font-size: 1.5rem;

        }

        input {
            border-radius: 10px;
            font: normal 15pt Verdana;
            border: 3px solid gray;
            width: 100%;
            height: 50px;
            outline: none;
        }

        input:focus {
            background-color: rgb(255, 245, 231);
            border: 3px solid black;
        }

        input#botao {
            margin-top: 20px;
            background-color: wheat;
        }

        input#botao:hover {
            background-color: lightgreen;
        }


    </style>
</head>
<body>
    <header></header>
    <main>
        <h1>Criar Conta</h1>
        <section class="login">
            <form action="#" method="post">
                <div>
                    <p><label for="username">Nome</label> <input type="text" name="username" id="username" placeholder="Nome do Usuário"></p>
                    <p><label for="email">Email</label> <input type="email" name="email" id="email" placeholder="Email"></p>
                    <p><label for="password">Senha</label> <input type="password" name="password" id="password" placeholder="Senha"></p>
                    <p><label for="nascimento">Nascimento</label> <input type="date" name="nascimento" id="nascimento"></p>
                    <p><input type="submit" value="Criar Conta" id="botao"></p>
                </div>
            </form>
        </section>
    </main>
    <footer></footer>
</body>
</html>

<?php


if (isset($_POST['username']) and isset($_POST['email']) and isset($_POST['password']) and isset($_POST['nascimento'])) {
    $Name = $_POST['username'];
    $Email = $_POST['email'];
    $Password = $_POST['password'];
    $BirthDay = $_POST['nascimento'];
    echo "<p>INSERT INTO USUARIO (Nome, Email, Senha, Aniversario) VALUES ('$Name', '$Email', '$Password', '$BirthDay');</p>";
}

?>
