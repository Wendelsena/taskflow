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