<?php

//$servidor = 'localhost';
//$usuario = 'sistematarefas';
//$senha = '!#17YbT8@?';
//$banco = 'tarefas';

try{
    $pdo = new PDO(BD_DSN,BD_USUARIO,BD_SENHA);
}catch(PDOException $e){
    echo "Falha ao se conectar com o banco de dados!" . $e -> getMessage();
    die();
}
