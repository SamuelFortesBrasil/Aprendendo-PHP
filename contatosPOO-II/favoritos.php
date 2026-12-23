<?php
    require 'banco.php';
    require 'ajudantes.php';
    $listaErros = [];
    $exibirTabela = false;
    $controleEmail = false;
    $exibirFavoritos = true;
    $listaFavoritos = buscarFavoritos($conexao);

    $contato = [
        'id'         => 0,
        'nome'       => '',
        'telefone'   => '',
        'email'      => '',
        'nascimento' => '',
        'favorito'   => 0
    ];

    require 'template.php';
?>