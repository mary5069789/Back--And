<?php

include "config/conexao.php";

$id = $_GET["id"];

$sql = "SELECT * FROM tb_pets WHERE id = $id";

$resultado = $conexao->query($sql);

$pet = $resultado->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar  | Bicho Bom </title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom</h1>

        <p class="subtitulo">Editar</p>

        <div class="formulario">

            <h2>Alterar informação</h2>

            <form action="atualizar.php" method="POST">

                <input type="hidden" name="id"
                       value="<?php echo $pet["id"]; ?>">

                <label for="nome">Nome do pet:</label>

                <input type="text" id="nome" name="nome"
                       value="<?php echo htmlspecialchars($pet["nome"]); ?>"
                       required>

                <label for="raca">Raça:</label>

                <select id="raca" name="raca" required>

                    <option value="">Selecione uma raça</option>

                    <option value="Pitbul"
                        <?php if ($pet["raca"] == "Pitbul") echo "selected"; ?>>
                        Pitbul
                    </option>

                    <option value="PUG "
                        <?php if ($pet["raca"] == "PUG") echo "selected"; ?>>
                        Pug 
                    </option>

                    <option value="Pastor Alemão"
                        <?php if ($pet["raca"] == "Pastor Alemão") echo "selected"; ?>>
                        Pastor Alemão
                    </option>

                    <option value="Siamês"
                        <?php if ($pet["raca"] == "Siamês") echo "selected"; ?>>
                        Siamês
                    </option>

                    <label for="especie">especie:</label>

                <select id="especie" name="especie" required>

                    <option value="">Selecione uma espécie</option>

                    <option value="Cachorro"
                        <?php if ($pet["especie"] == "Cachorro") echo "selected"; ?>>
                        Cachorro
                    </option>

                    <option value="Gato"
                        <?php if ($pet["especie"] == "Gato") echo "selected"; ?>>
                        Gato 
                    </option>

                    <option value="Reptil"
                        <?php if ($pet["especie"] == "Reptil") echo "selected"; ?>>
                        Reptil
                    </option>
                </select>

               <label for="tutor">Tutor</label>
                <input type="text" id="tutor" name="tutor"
                        value="<?php echo $pet["tutor"]; ?>"
                       required>

                        <label for="idade">Idade</label>
                <input type="number" id="idade" name="idade"
                        value="<?php echo $pet["idade"]; ?>"
                       required>


                <button type="submit">Salvar alterações</button>

            </form>

        </div>

        <p class="rodape">
            <a href="listar_pets.php">Voltar para a lista</a>
        </p>

    </div>

</body>
</html>