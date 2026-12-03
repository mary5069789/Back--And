<?php

include "config/conexao.php"; 
$pesquisa= $_GET["pesquisa"] ?? "";
$sql = "SELECT *FROM tb_servicos
 WHERE nome LIKE '%$pesquisa%'" ;
$resultado= $conexao->query($sql);


?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Servicos | Bicho Bom</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom </h1>
        <p class="subtitulo">Serviços  da loja</p>

        <div class="formulario">

            <h2>Lista de Serviços</h2>
            <form action="lista.php" method="GET" >
                <input type="text" name="pesquisa" placeholder="Digite o nome do produto">
                <button type="submit"> 🔍 Pesquisa </button>
                <a href="lista.php">Limpar </a>
            </form>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Preço</th>
                    <th>Data</th>
                    <th>Horario </th>
                </tr>

                <?php while ($servico = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>
                    <tr>
                 <td> <?php echo $servico ["id"]; ?> </td>
                 <td>
                   

                        <td><?php echo $servico["id"]; ?></td>
                        <td><?php echo htmlspecialchars($servico["nome"]); ?></td>
                        <td><?php echo htmlspecialchars($servico["descricao"]); ?></td>
                        <td>R$ <?php echo number_format($servico["preco"], 2, ",", "."); ?></td>
                        <td><?php echo $servico["data"]; ?></td>
                        <td><?php echo $servico["horario"]; ?></td>
                        <td>
                            <a href="editar.php?id=<?php echo $servico["id"];?>">
                                Editar </a>
                                <a href="excluir.php?id=<?php echo$servico["id"]; ?>"
                                     onclick="return confirm('Deseja mesmo excluir este serviço? ')">
                                    Excluir </a>
                                
                     </tr>

                <?php } ?>

            </table>

            <a href="cadastro_pessoas.html" class="botao">Voltar</a>

        </div>

    </div>

</body>
</html>