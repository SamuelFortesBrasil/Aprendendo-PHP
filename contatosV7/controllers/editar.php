<?php
    session_start();
    $contato = new Contato;

    $exibirTabela = false;
    $exibirFavoritos = false;
    $erro = false;
    $listaErros = [];
    $controleEmail = true;

    if (temGet() && !empty($_GET['id'])) {
        $contato = $repositorio->buscar($_GET['id']);
        if (is_null($contato)) {
            echo "<h1>ERRO: </h1>";
            echo "<p>O contato é inexistente!</p>";
            exit();
        }

        // Só atualiza e redireciona quando o formulário for enviado via GET
        if (array_key_exists('nome', $_GET)) {
            $contato->setNome($_GET['nome']);
            $contato->setTelefone($_GET['telefone'] ?? '');
            $contato->setEmail($_GET['email'] ?? '');
            $contato->setNascimento($_GET['nascimento'] ?? '');
            $contato->setFavorito(array_key_exists('favorito', $_GET) ? 1 : 0);

            if (!$erro) {
                $repositorio->atualizarContato($contato);
                header('Location: index.php?rota=contatos');
                die();
            }
        }
    }

    require __DIR__ . '/../views/template.php';
    