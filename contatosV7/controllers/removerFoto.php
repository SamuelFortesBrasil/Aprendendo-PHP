<?php 
    try{
        $foto = $repositorioFotos -> buscarFoto($_GET['id']);
    }catch(Exception $e){
        http_response_code(404);
        echo ("Arquivo não encontrado! </br> {$e->getMessage()}");
        die();
    }
         $arquivo = $repositorioFotos -> buscarArquivo($_GET['id']);

    $repositorioFotos -> removerFoto($_GET['id']);
    unlink(__DIR__ . '/../fotos/'. $arquivo -> getArquivo());
    header("Location: index.php?rota=contato&id={$foto->getIdContato()}");
    exit();
?>