<?php
    require "config.php";
    include "banco.php";
    require __DIR__ . "/classes/Anexo.php";
    require __DIR__ . "/classes/RepositorioTarefas.php";

    $repositorioTarefas = new RepositorioTarefas($conexao);
    $anexo = $repositorioTarefas -> buscarAnexo($_GET['id']);
    $repositorioTarefas -> removerAnexo($anexo -> getId());

    //Lembrando, temos a função buscarAnexos, no plural, precisamos da do singular buscarAnexo
        
    unlink('anexos/' . $anexo -> getArquivo());
    header('Location: tarefa.php?id=' . $anexo -> getidTarefa());

?>