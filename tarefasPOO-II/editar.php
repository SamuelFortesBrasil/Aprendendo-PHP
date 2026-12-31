<?php
    session_start();
    require "config.php";
    require 'banco.php';
    require 'ajudantes.php';
    require __DIR__ . "/classes/Tarefa.php";
    require __DIR__ . "/classes/Anexo.php";
    require __DIR__ . "/classes/RepositorioTarefas.php";

    $repositorioTarefas = new RepositorioTarefas($pdo);
    try{
        $tarefa = $repositorioTarefas->buscar($_GET['id']);
    }catch(Exception $e){
        http_response_code(404);
        echo "Erro ao buscar a tarefa</br>{$e->getMessage()}";
        die();
    }

    $exibirTabela = false;
    $temErros = false;
    $listaErros = [];

    if(temPost()){
        if(array_key_exists('nome',$_POST) && strlen($_POST['nome']) > 0){
            $tarefa -> setNome($_POST['nome']);
        }else{
            $temErros = true;
            $listaErros['nome'] = "É obrigatório adicionar um nome a tarefa!";
        }

        if(array_key_exists('descricao',$_POST)){
            $tarefa -> setDescricao($_POST['descricao']);
        }else{
            $tarefa -> setDescricao('');
        }

        if(array_key_exists('prazo',$_POST)){
            $tarefa-> getPrazo(dataParaExibir($_POST['prazo']));
        }else{
            $temErros = true;
            $listaErros['prazo'] = 'A data fornecida é inválida!';
        }

        $tarefa -> getPrioridade($_POST['prioridade']);

        if(array_key_exists('concluida',$_POST)){
                $tarefa->setConcluida(true);
            }else{
                $tarefa->setConcluida(false);
            }

        if(!$temErros){
            $repositorioTarefas -> atualizar($tarefa);
        }  

        header('Location: tarefas.php');
        die();
    }

   // $tarefa -> buscarTarefa($_GET['id']);

    require 'template.php';
?>