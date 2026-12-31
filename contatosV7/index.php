<?php

require "models/Contato.php";
require "models/Foto.php";
require "models/Repositorio.php";
require "models/RepositorioFotos.php";
require "config.php";
require "helpers/banco.php";
require "helpers/ajudantes.php";


$repositorio = new Repositorio($pdo);
$repositorioFotos = new RepositorioFotos($pdo);


$rota = 'contatos';

if(array_key_exists("rota",$_GET)){
    $rota = (string) $_GET['rota'];
}

if(is_file("controllers/{$rota}.php")){
   // echo(var_dump($rota));
    require "controllers/$rota.php";
}else{
    echo "Rota não encontrada! URL inválida!";
}





?>