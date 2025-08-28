<?php

if (isset($_POST['submit'])) {

    include_once('config.php');

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $idade = $_POST['idade'];
    $cor = $_POST['cor'];

    $result = mysqli_query($conexao, "INSERT INTO usuarios(nome, email, idade, cor) VALUES ('$nome', '$email', '$idade', '$cor')");
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">


    <title>Criar Usuário</title>
</head>

<body>
    <a href="registros.php"><button>Verificar Usuários</button></a>

    <form action="criar.php" method="post">
        <fieldset>
            <legend>Dados do Usuário</legend>
            <label for="nome">Nome:</label>
            <input class="form_nome" type="text" name="nome" required>
            <label for="email">E-mail:</label>
            <input class="form_email" type="email" name="email" required>
            <section>
                <div class="div_idade">
                    <label for="numero">Idade:</label>
                    <input class="form_idade" type="number" name="idade" required>
                </div>
                <div class="div_cor">
                    <label for="cor">Cor:</label>
                    <input class="form_cor" type="color" name="cor" required>
                </div>
                <button name="submit" type="submit">Enviar</button>
            </section>
        </fieldset>
    </form>
</body>

</html>