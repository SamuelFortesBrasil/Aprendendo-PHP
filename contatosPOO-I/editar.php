<?php 
    session_start();
    require __DIR__ . "/classes/Contato.php";
    require  __DIR__ . '/classes/Repositorio.php';
    require __DIR__ . '/classes/Foto.php';
    require 'ajudantes.php';
    require 'banco.php';

    $repositorio = new Repositorio($conexao);
    $contato = new Contato;
    
    $exibirTabela = false;
    $exibirFavoritos = false;
    $erro = false;
    $listaErros = [];
    $controleEmail = true;
    
    if(temGet()){
        //echo(var_dump($_GET));
        $contato = $repositorio -> buscar($_GET['id']);
        //echo(var_dump($contato));
        if(is_null($contato)){
            echo "<h1>ERRO: </h1>";
            echo "<p>O contato é inexistente!</p>";
            exit();
        }
    }

    if(array_key_exists('nome',$_GET)){
        // var_dump($_GET);
        // exit();
        $contato -> setNome($_GET['nome']);
        $contato -> setTelefone($_GET['telefone']);
        $contato -> setEmail($_GET['email']);
        $contato -> setNascimento($_GET['nascimento']);
        if(array_key_exists('favorito',$_GET)){
            $contato -> setFavorito(1);
        }else{
            $contato -> setFavorito(0);
        }
        $repositorio -> atualizarContato($contato);
        header('Location: contatos.php');
        die();
    }

    
    require 'template.php';

?>