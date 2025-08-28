<?php

if (!empty($_GET['id'])) {

    include_once('config.php');

    $id = $_GET['id'];

    $sqlSelect = "SELECT * FROM usuarios WHERE id=$id";

    $result = $conexao->query($sqlSelect);

    if ($result->num_rows > 0) {
        while ($user_data = mysqli_fetch_assoc($result)) {
            $nome = $user_data['nome'];
            $email = $user_data['email'];
            $idade = $user_data['idade'];
            $cor = $user_data['cor'];
        }
    } else {
        header("Location: registros.php");
    }

}else{header("Location: registros.php");}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Editar Usuário</title>
</head>

<body>
    <form action="saveEdit.php" method="post">
        <fieldset>
            <legend>Dados do Usuário</legend>
            <label for="nome">Nome:</label>
            <input class="form.nome" type="text" name="nome" value="<?php echo $nome ?>">
            <label for="email">E-mail:</label>
            <input class="form.email" type="email" name="email" value="<?php echo $email ?>" required>
            <section>
                <div>
                    <label for="numero">Idade:</label>
                    <input class="form.idade" type="number" name="idade" value="<?php echo $idade ?>" required>
                </div>
                <div class="div_cor">
                    <label for="cor">Cor:</label>
                    <input class="form_cor" type="color" name="cor" value="<?php echo $cor ?>" required>
                </div>
                <button name="update" type="submit">Enviar</button>
            </section>
            <input type="hidden" name="id" value="<?php echo $id ?>">
        </fieldset>
    </form>
</body>

</html>