<?php 
    try{
        $foto = $repositorio -> buscarFoto($_GET['id']);
    }catch(Exception $e){
        http_response_code(404);
        echo ("Arquivo não encontrado! </br> {$e->getMessage()}");
        die();
    }
         $arquivo = $repositorio -> buscarArquivo($_GET['id']);

    $repositorio -> removerFoto($_GET['id']);
    unlink(__DIR__ . '/../fotos/'. $arquivo -> getArquivo());
    header("Location: index.php?rota=contato&id={$foto->getIdContato()}");
    exit();
?>