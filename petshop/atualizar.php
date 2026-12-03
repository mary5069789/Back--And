<?php

include "config/conexao.php" ;

$id=$_POST["id"] ;
$nome=$_POST["nome"] ;
$raca=$_POST["raca"] ;
$tutor=$_POST["totor"] ;
$idade=$_POST ["idade"];
$sexo=$_POST ["sexo"];
$especie=$_POST ["especie"];


$sql= " UPDATE tb_pets SET nome='$nome', raca='$raca', tutor='$tutor', WHERE id = $id";


if ($conexao->query($sql)){
    echo " Atualização com sucesso! ";
} else {
    echo "✖️ Erro ao  aualizar !";
}
echo "<br> <a href='listar.php'> Voltar para a lista </a>"; 
