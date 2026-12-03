<?php

include "config/conexao.php";
$nome = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];

$senha = password_hash($senha, PASSWORD_DEFAULT);
$sql = "SELECT*FROM tb_funcionarios
WHERE email= '$email'";

$resultado = $conexao->query($sql);
if (!$resultado) {
    print_r($conexao->errorInfo());
    exit;
}
if ($resultado->rowCount() > 0) {
    echo "Erro: este e-mail  já está cadastrado.";
} else {
    $sql = "INSERT INTO  tb_funcionarios (nome,email,senha) VALUES ('$nome','$email','$senha')";

    if ($conexao->query($sql)) {
        echo "Funcionário cadastrado com sucesso!";
        echo "<br><a href='loginn.html'>Fazer login</a>";
    } else {
        echo "Erro ao cadastrar funcionário.";
    }
}
