<?php
    session_start();
    require 'banco.php';
    require 'ajudantes.php';
    require __DIR__ . "/classes/Contato.php";
    require __DIR__ . "/classes/Repositorio.php";
    require __DIR__ . "/classes/Foto.php";

    $repositorio = new Repositorio($conexao);

    $controleEmail = false;
    $exibirTabela = true;
    $exibirFavoritos = false;

    $listaContatos = $repositorio -> buscarContatos();
    $erro = false; //Variável de Controle
    $listaErros = []; // Lista que vai receber os erros
    //Tentando Validar os campos de Telefone,Nome e Email

    $contato = new Contato();
      if(temGet()){
            if(array_key_exists('nome',$_GET) && $_GET['nome'] != ''){
               $contato -> setNome($_GET['nome']);
            }else{
               $erro = true;
               $listaErros['nome'] = '*É necessário adicionar um nome!';
            }

            if(array_key_exists('telefone',$_GET) && $_GET['telefone'] != ''){
               $contato -> setTelefone($_GET['telefone']);
            }else{
               $erro = true;
               $listaErros['telefone'] = '*É necessário adicionar um telefone!';
            }

            if(array_key_exists('email',$_GET) && $_GET['email'] != ''){
               $contato -> setEmail($_GET['email']);
            }else{
               $erro = true;
               $listaErros['email'] = '*É necessário adicionar um e-mail!';
            }

            if(array_key_exists('nascimento',$_GET)){
               $contato -> setNascimento($_GET['nascimento']);
            }

            if(array_key_exists('favorito',$_GET)){
                     $contato-> setFavorito(1);
            }else{
                     $contato -> setFavorito(0);
            }

            if(!$erro){
               $repositorio -> adicionarContato($contato);
               header('Location: contatos.php');
               die();      
             }
      }
    //Se não houver erros o código abaixo é executado
    $contatos = $repositorio -> buscar();
    require 'template.php';
 ?>