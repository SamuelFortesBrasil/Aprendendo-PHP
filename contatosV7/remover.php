<?php
    require 'banco.php';
    require __DIR__ . '/classes/Repositorio.php';
    $repositorio = new Repositorio($pdo);
    $repositorio -> removerContato($_GET['id']);
    header('Location: contatos.php');
    die();
?>