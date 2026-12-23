<?php 
    include 'banco.php';
    require __DIR__ . '/classes/Foto.php';
    require __DIR__ . '/classes/RepositorioFotos.php';

   // $repositorio = new RepositorioFotos($conexao);
    $repositorio = new RepositorioFotos($conexao);
    $foto = $repositorio -> buscarFoto($_GET['id']);
    if(is_null($foto)){
        http_response_code(404);
        echo "imagem não encontrada!";
        echo var_dump($foto);
        die();
    }
    $arquivo = $repositorio -> buscarArquivo($_GET['id']);
   // var_dump($repositorio -> buscarArquivo($_GET['id']));
    //var_dump($arquivo -> getArquivo());
    //exit();
    $repositorio -> removerFoto($_GET['id']);
    unlink('fotos/'. $arquivo -> getArquivo());
    header('Location: contato.php?id=' . $_GET['id']);
    exit();
?>