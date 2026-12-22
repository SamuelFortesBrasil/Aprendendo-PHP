<?php
    session_start();
    require "config.php";
    require_once "banco.php";
    require "ajudantes.php";
    require __DIR__ . "/classes/Tarefa.php";
    require __DIR__ . "/classes/Anexo.php";
    require __DIR__ . "/classes/RepositorioTarefas.php";
    
    $repositorioTarefas = new RepositorioTarefas($conexao);

    $exibirTabela = true;
    $temErros = false;
    $listaErros = [];

    $tarefa = new Tarefa();
    $tarefa->setPrioridade(1);


    if(temPost()){
        if(array_key_exists('nome',$_POST) && strlen($_POST['nome']) > 0){
            $tarefa -> setNome($_POST['nome']);
        }else{
            $temErros = true;
            $listaErros['nome'] = '*O nome da tarefa é obrigatório!';
        }

        if(array_key_exists('descricao',$_POST) && strlen($_POST['descricao'] > 0)){
            $tarefa -> setDescricao($_POST['descricao']);
        }else{
            $tarefa -> setDescricao('Nada Informado');
        }

        if(array_key_exists('prazo',$_POST)){
            $tarefa -> setPrazo($_POST['prazo']);
        }else{
            $temErros = true;
            $listaErros['prazo'] = '*O prazo não é uma data válida!';
        }

        $tarefa -> setPrioridade($_POST['prioridade']);

        if(array_key_exists('concluida',$_POST)){
            $tarefa -> setConcluida(true);
        }

        if(!$temErros){
            $repositorioTarefas -> salvar($tarefa);
            if(array_key_exists('receber',$_POST) && $_POST['receber'] == '1'){
                enviarEmail($tarefa);
            } 
            header('Location: tarefas.php');
            die();
         }
     }


   $tarefas = $repositorioTarefas->buscar();
   require 'template.php';
  ?>
