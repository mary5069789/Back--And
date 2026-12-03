<?php

include "config/conexao.php";

$id = $_GET["id"];

$sql = "SELECT * FROM tb_servicos WHERE id = $id";

$resultado = $conexao->query($sql);

$servico = $resultado->fetch(PDO::FETCH_ASSOC);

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

            <h2>Alterar Serviço</h2>

            <form action="atualizar.php" method="POST">

                <input type="hidden" name="id"
                       value="<?php echo $servico["id"]; ?>">

                <label for="nome">Nome do produto:</label>

                <input type="text" id="nome" name="nome"
                       value="<?php echo htmlspecialchars($servico["nome"]); ?>"
                       required>

                <label for="categoria">Categoria:</label>

                <select id="descricao" name="descricao" required>

                    <option value="">Selecione uma categoria</option>

                    <option value="Limpeza e cortes"
                        <?php if ($servico["descricao"] == "Limpeza e cortes") echo "selected"; ?>>
                        Limpeza e cortes
                    </option>

                    <option value="Medicamentos e rotina "
                        <?php if ($servico["descricao"] == "Medicamentos e rotina ") echo "selected"; ?>>
                        Medicamentos e rotina 
                    </option>

                    <option value="Etiqueta"
                        <?php if ($servico["descricao"] == "Etiqueta") echo "selected"; ?>>
                        Etiqueta
                    </option>

                    <option value="Transporte"
                        <?php if ($servico["descricao"] == "transporte") echo "selected"; ?>>
                        Transporte
                    </option>

                </select>

                <label for="preco">Preço de venda (R$):</label>

                <input type="number" id="preco" name="preco"
                       min="0.01" step="0.01"
                       value="<?php echo $servico["preco"]; ?>"
                       required>

                <label for="data">Data agendamento:</label>

                <input type="date" id="data" name="data"
                       min="2026-12-20"
                       value="<?php echo $servico["data"]; ?>"
                       required>

                          <label for="horario">Horario de  agendamento:</label>

                <input type="time" id="horario" name="horario"
                       min="09:00" max="18:00"
                       value="<?php echo $servico["horario"]; ?>"
                       required>


                <button type="submit">Salvar alterações</button>

            </form>

        </div>

        <p class="rodape">
            <a href="listar.php">Voltar para a lista</a>
        </p>

    </div>

</body>
</html>