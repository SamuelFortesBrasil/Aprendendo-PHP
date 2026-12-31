<?php
//Incluir configurações,ajudantes e classes
//Criar um objeto da classe Repositório Tarefas
//Varificar qual arquivo (rota) deve ser usado para tratar uma requisição
//Incluir o arquivo que vai  tratar a requisição

require "config.php";
require "helpers/banco.php";
require "helpers/ajudantes.php";
require "models/Tarefa.php";
require "models/Anexo.php";
require "models/RepositorioTarefas.php";

$repositorioTarefas = new RepositorioTarefas($pdo);

$rota = "tarefas";

if(array_key_exists("rota",$_GET)){
    $rota = (string) $_GET["rota"];
}

if(is_file("controllers/{$rota}.php")){
    require "controllers/{$rota}.php";
}else{
    echo "Rota não encontrada!";
}


?>