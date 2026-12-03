<?php

include "config/conexao.php";
$nome=$_POST ["nome"];
$descricao=$_POST ["descricao"];
$preco=$_POST ["preco"];
$data=$_POST ["data"];
$horario=$_POST ["horario"];

  $sql = "INSERT INTO tb_servicos(nome,descricao,preco,data,horario) VALUES ('$nome','$descricao','$preco','$data','$horario')";

  if ($conexao->query($sql)){;
  echo"Serviço colocado com sucesso !";
  }else{ 
    echo"Erro ao colocar o serviço!";
  }

  echo"<br><a href='cadastrar.html'> Voltar</a>";

?>