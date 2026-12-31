<?php
    session_start();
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
            header('Location: index.php?rota=tarefas');
            die();
         }
     }


   $tarefas = $repositorioTarefas->buscar();
   require __DIR__ .'/../views/template.php';
  ?>
