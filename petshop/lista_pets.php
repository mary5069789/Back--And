<?php

include "config/conexao.php"; 
$pesquisa= $_GET["pesquisa"] ?? "";
$sql = "SELECT *FROM tb_pets
 WHERE nome LIKE '%$pesquisa%'" ;
$resultado= $conexao->query($sql);


?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Pets | Bicho Bom</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom </h1>
        <p class="subtitulo">Pets cadatrados</p>

        <div class="formulario">

            <h2>Lista de Pets</h2>
            <form action="lista.php" method="GET" >
                <input type="text" name="pesquisa" placeholder="Digite o nome do pets">
                <button type="submit"> 🔍 Pesquisa </button>
                <a href="lista.php">Limpar </a>
            </form>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Rcça</th>
                    <th>Tutor</th>
                     <th>Idade</th>
                    <th>Especie</th>
                    <th>Sexo</th>
                   
                </tr>

                <?php while ($pet = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>
                    <tr>
                 <td> <?php echo $pet ["id"]; ?> </td>
                 <td>
                   

                        <td><?php echo $pet["id"]; ?></td>
                        <td><?php echo htmlspecialchars($pet["nome"]); ?></td>
                        <td><?php echo htmlspecialchars($pet["raca"]); ?></td>
                        <td> <?php echo htmlspecialchars ($pet["tutor"]); ?></td>
                        <td><?php echo htmlspecialchars($pet["idade"]); ?></td>
                        <td><?php echo htmlspecialchars($pet["especiie"]); ?></td>
                        <td> <?php echo htmlspecialchars ($pet["sexo"]); ?></td>
                      
                        <td>
                            <a href="editar.php?id=<?php echo $pet["id"];?>">
                                Editar </a>
                                <a href="excluir.php?id=<?php echo$pet["id"]; ?>"
                                     onclick="return confirm('Deseja mesmo excluir este pet? ')">
                                    Excluir </a>
                                
                     </tr>

                <?php } ?>

            </table>

            <a href="cadastrar_pets.html" class="botao">Voltar</a>

        </div>

    </div>

</body>
</html>