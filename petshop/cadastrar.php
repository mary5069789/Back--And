<?php

include "config/conexao.php";
$nome=$_POST ["nome"];
$raca=$_POST ["raca"];
$tutor=$_POST ["tutor"];
$idade=$_POST ["idade"];
$sexo=$_POST ["sexo"];
$especie=$_POST ["especie"];

  $sql = "INSERT INTO tb_pets(nome,raca,tutor,idade,especie,sexo) VALUES ('$nome','$raca','$tutor','$idade','$especie','$sexo')";

  if ($conexao->query($sql)){;
  echo"Pet cadastrado com sucesso !";
  }else{ 
    echo"Erro ao cadastrar pet!";
  }

  echo"<br><a href='cadastrar_pets.html'> Voltar</a>";

?>