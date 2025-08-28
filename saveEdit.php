<?php

include_once('config.php');

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $idade = $_POST['idade'];
    $cor = $_POST['cor'];

    if (!empty($id)) {
        $sqlUpdate = "UPDATE usuarios SET nome='$nome', email='$email', idade='$idade', cor='$cor' WHERE id=$id";

        $result = $conexao->query($sqlUpdate);
    }
}

header("Location: registros.php");
