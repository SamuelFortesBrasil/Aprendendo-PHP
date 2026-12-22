<?php

//$servidor = 'localhost';
//$usuario = 'sistematarefas';
//$senha = '!#17YbT8@?';
//$banco = 'tarefas';

$conexao = mysqli_connect(BD_SERVIDOR,BD_USUARIO,BD_SENHA,BD_BANCO);                                   


if(!$conexao){
    echo "Problemas ao se conectar ao banco. Erro: ";
    echo mysqli_connect_error();
    die();
    
}
