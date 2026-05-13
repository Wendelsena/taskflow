<?php

$tarefas = [
    "Estudar PHP",
    "Não ser demitido",
    "Criar primeiro projeto"
];

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">

        <h1>TaskFlow</h1>

        <form>

            <input
                type="text"
                placeholder="Digite uma tarefa"
            >

            <button type="submit">
                Adicionar
            </button>

        </form>

        <ul>

            <?php foreach($tarefas as $tarefa): ?>

                <li>
                    <?php echo $tarefa; ?>
                </li>

            <?php endforeach; ?>

        </ul>

    </div>

</body>
</html>