<?php 
    require "config.php";
    include 'banco.php';
    include 'ajudantes.php';
    require __DIR__ . "/classes/Tarefa.php";
    require __DIR__ . "/classes/Anexo.php";
    require __DIR__ . "/classes/RepositorioTarefas.php";

    $repositorioTarefas = new  RepositorioTarefas($pdo);
    try{
        $tarefa = $repositorioTarefas->buscar($_GET['id']);
    }catch(Exception $e){
        http_response_code(404);
        echo "Erro ao buscar a tarefa</br>{$e->getMessage()}";
        die();
    }
  
    $temErros = false;
    $errosValidacao = [];


    if(temPost()){
        //Upload dos arquivos
        $tarefaID = $tarefa -> getId(); //De onde vem esse $_POST ? 
        if(!array_key_exists('anexo',$_FILES)){
            $temErros = true;
            $errosValidacao['anexo'] = 'Você deve selecionar um arquivo para anexar';
        }else{
            $dadoAnexo = $_FILES['anexo'];
    
            if(tratarAnexo($dadoAnexo)){
                $anexo = new Anexo();
                $anexo->setidTarefa($tarefaID);
                $anexo->setNome($dadoAnexo['name']);
                $anexo->setArquivo($dadoAnexo['name']);
                $nome = $_FILES['anexo']['name'];
                if(!$temErros){
                $repositorioTarefas->salvarAnexo($anexo);//O array anexo vem para cá como parâmetro
                header("Location: tarefa.php?id={$tarefaID}");
                die();
            }
            }else{
                $temErros = true;
                $errosValidacao['anexo'] = 'Envie anexos nos formatos PDF ou ZIP';
            }
        }
    }

    $anexos = $repositorioTarefas->buscarAnexos($_GET['id']);//Aqui busca no SQL se há anexos relacionados a tarefa

    include "templateTarefa.php";
?>