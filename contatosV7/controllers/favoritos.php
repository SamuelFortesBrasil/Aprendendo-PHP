<?php
    //require 'banco.php';
    //require 'ajudantes.php';
    $listaErros = [];
    $exibirTabela = false;
    $controleEmail = false;
    $exibirFavoritos = true;
    $listaFavoritos = $repositorio->buscarFavoritos();
    //echo(var_dump($listaFavoritos));

    $contato = [
        'id'         => 0,
        'nome'       => '',
        'telefone'   => '',
        'email'      => '',
        'nascimento' => '',
        'favorito'   => 0
    ];

    require __DIR__ .'/../views/template.php';
?>