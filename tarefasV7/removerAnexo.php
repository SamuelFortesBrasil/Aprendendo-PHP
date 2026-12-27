<?php
    require "config.php";
    include "banco.php";
    require __DIR__ . "/classes/Anexo.php";
    require __DIR__ . "/classes/RepositorioTarefas.php";

    $repositorioTarefas = new RepositorioTarefas($pdo);
    try{
        $anexo = $repositorioTarefas -> buscarAnexo($_GET['id']);
    }catch(Exception $e){
        http_response_code(404);
        echo "Erro ao buscar anexo </br> {$e->getMessage()}";
        die();
    }
    $repositorioTarefas -> removerAnexo($anexo -> getId());

    //Lembrando, temos a função buscarAnexos, no plural, precisamos da do singular buscarAnexo
        
    unlink('anexos/' . $anexo -> getArquivo());
    header('Location: tarefa.php?id=' . $anexo -> getidTarefa());

?>