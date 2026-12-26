<?php
    include "banco.php";
    include "ajudantes.php";
    require __DIR__ . "/classes/Repositorio.php";
    require __DIR__ . "/classes/Contato.php";
    require __DIR__ . "/classes/Foto.php";
    require __DIR__ . "/classes/RepositorioFotos.php";

    $repositorio = new Repositorio($pdo);
    $repositorioFotos = new RepositorioFotos($pdo);
    try{
        $contato = $repositorio -> buscar($_GET['id']);
        $buscarFoto = $repositorioFotos -> buscarFoto($contato -> getId());

    }catch(Exception $e){
        http_response_code(404);
        echo "Erro ao realizar a busca </br> {$e->getMessage()}";
        die();
    }

    $erro = false;
    $listaErros = [];


    //Abaixo, um check se o contato existe no data base, caso algum esperto coloque um id
    //Inexistente na url do site.
    if($buscarFoto == NULL && count($_POST) > 0){
            $idContato = $_POST['idContato']; //Esse aqui vem do form do templateContato.php;
            if(tratarFoto($_FILES["foto"])){
                //Files tem esse "foto" a partir do form do templateContato.php
                $nome = $_FILES['foto']['name'];
                $foto = new Foto();
                $foto -> setidContato($_GET['id']);
                $foto -> setNomeFoto($nome);
                $foto -> setArquivo($nome);
                if(!$erro){
                    $repositorioFotos -> gravarFoto($foto);
                    header("Location: contato.php?id={$idContato}");
                    die();
                    //Esse bloco todo é o que vai GRAVAR O CAMINHO DO ARQUIVO no banco de dados, executado SE não houver erros
                }
            } else{
                //Dispara esse erro se clicar no botão submit do form
                $erro = true;
                echo(var_dump($erro));
                $listaErros['foto'] = '*Envie uma foto PNG ou JPG'; 
            }
         }
    

    include "templateContato.php";
?>