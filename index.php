<?php

session_start();


if (!isset($_SESSION['tarefas'])) {
    $_SESSION['tarefas'] = [];
}

if (isset($_POST['tarefa'])) {

    $novaTarefa = trim($_POST['tarefa']);

    if ($novaTarefa != "") {

        $_SESSION['tarefas'][] = [
            "texto" => $novaTarefa,
            "concluida" => false
        ];

    }

}

if (isset($_GET['remover'])) {

    $indice = $_GET['remover'];

    unset($_SESSION['tarefas'][$indice]);

}

if (isset($_GET['concluir'])) {

    $indice = $_GET['concluir'];

    if (isset($_SESSION['tarefas'][$indice])) {

        $_SESSION['tarefas'][$indice]['concluida'] =
            !$_SESSION['tarefas'][$indice]['concluida'];

    }

}

$tarefas = $_SESSION['tarefas'];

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

        <form method="POST">

            <input
                type="text"
                name="tarefa"
                placeholder="Digite uma tarefa"
            >

            <button type="submit">
                Adicionar
            </button>

        </form>

        <ul>

            <?php foreach ($tarefas as $indice => $tarefa): ?>

                <li class="<?php echo $tarefa['concluida'] ? 'concluida' : ''; ?>">

                    <div>
                        <?php echo $tarefa['texto']; ?>
                    </div>

                    <div class="acoes">

                        <a href="?concluir=<?php echo $indice; ?>">
                            ✅
                        </a>

                        <a href="?remover=<?php echo $indice; ?>">
                            ❌
                        </a>

                    </div>

                </li>

            <?php endforeach; ?>

        </ul>

    </div>

</body>

</html>