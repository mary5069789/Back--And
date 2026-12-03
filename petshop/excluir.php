<?php 
include "config/conexao.php";


$id=$_GET["id"];

$sql="DELETE FROM tb_pets WHERE id = $id" ;

if ($conexao->query($sql)){
    echo "Excluição com sucesso! ";
} else {
    echo "✖️ Erro ao excluir !";
}
echo "<br> <a href='listar_pets.php'> Voltar para a lista </a>"; 