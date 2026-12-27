<?php
    try{
        $anexo = $repositorioTarefas -> buscarAnexo($_GET['id']);
    }catch(Exception $e){
        http_response_code(404);
        echo "Erro ao buscar anexo </br> {$e->getMessage()}";
        die();
    }
    $repositorioTarefas -> removerAnexo($anexo -> getId());

    //Lembrando, temos a função buscarAnexos, no plural, precisamos da do singular buscarAnexo
        
    unlink(__DIR__ . '/../anexos/' . $anexo -> getArquivo());
    header('Location: index.php?rotas=tarefa&id=' . $anexo -> getidTarefa());

?>