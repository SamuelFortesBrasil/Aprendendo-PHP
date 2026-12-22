<?php 
    require "config.php";
    require 'banco.php';
    require __DIR__ . "/classes/RepositorioTarefas.php";
    $repositorioTarefas = new RepositorioTarefas($conexao);
    $repositorioTarefas -> remover($_GET['id']);
    header('Location: tarefas.php');
    die();
?>