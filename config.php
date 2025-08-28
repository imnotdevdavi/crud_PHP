<?php
$a = 'Localhost';
$b = 'root';
$c = '';
$d = 'cruddavi';

$conexao = new mysqli($a, $b, $c, $d);

/*
    if($conexao->connect_errno){
        echo "Erro";
    }else{
        echo "Conexão bem-sucedida";
    }
    */
