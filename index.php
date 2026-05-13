<?php include 'includes/tarefas.php'; ?>

<?php include 'includes/header.php'; ?>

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