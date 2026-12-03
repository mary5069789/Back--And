<?php

include "config/conexao.php" ;

$id=$_POST["id"] ;
$nome=$_POST["nome"] ;
$descricao=$_POST["descricao"] ;
$preco=$_POST["preco"] ;
$data=$_POST["data"] ;
$horario=$_POST["horario"] ;

$sql= " UPDATE tb_servicos SET nome='$nome', descricao='$descricao', preco='$preco', data='$data',horario='$horario' WHERE id = $id";


if ($conexao->query($sql)){
    echo "Produto atualizado com sucesso! ";
} else {
    echo "✖️ Erro ao  aualizar o serviço!";
}
echo "<br> <a href='listar.php'> Voltar para a lista </a>"; 
