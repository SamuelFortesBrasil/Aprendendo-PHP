<?php
   // $usuario = 'sistemaContatos';
   // $senha = '13!#PtwS@';
   // $banco = 'contatos';
    //$endereco = 'localhost';
    require "config.php";
    try{
         $pdo = new PDO(DSN,usuario,senha);
    }catch(PDOException $e){
        echo "Não foi possível se conectar ao banco de dados </br> {$e->getMessage()}";
        die();
    }
?>