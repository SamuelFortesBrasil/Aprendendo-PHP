<?php
    include "banco.php";
    include "ajudantes.php";
    require __DIR__ . "/classes/Repositorio.php";
    require __DIR__ . "/classes/Contato.php";
    require __DIR__ . "/classes/Foto.php";
    require __DIR__ . "/classes/RepositorioFotos.php";
    //echo var_dump($_GET);
    //exit();

    $repositorio = new Repositorio($conexao);
    $repositorioFotos = new RepositorioFotos($conexao);
    $contato = $repositorio -> buscar($_GET['id']);
    $buscarFoto = $repositorioFotos -> buscarFoto($contato -> getId());
    

  // echo var_dump($buscarFoto);
  // exit();

    $erro = false;
    $listaErros = [];


    //Abaixo, um check se o contato existe no data base, caso algum esperto coloque um id
    //Inexistente na url do site.
    if($buscarFoto == NULL && count($_POST) > 0){
            $idContato = $_POST['idContato']; //Esse aqui vem do form do templateContato.php;
       // if(!array_key_exists('foto',$_FILES)){
       //     $erro = true;
      //      $listaErros['foto'] = '*Você deve selecionar uma foto';
      //  }else{
            if(tratarFoto($_FILES["foto"])){
                //Files tem esse "foto" a partir do form do templateContato.php
                $nome = $_FILES['foto']['name'];
                $foto = new Foto();
                $foto -> setidContato($_GET['id']);
                $foto -> setNomeFoto($nome);
                $foto -> setArquivo($nome);
            }else{
                //Dispara esse erro se clicar no botão submit do form
                $erro = true;
                $listaErros['foto'] = '*Envie uma foto PNG ou JPG'; 
            }
            if(!$erro){
                $repositorioFotos -> gravarFoto($foto);
                header("Location: contato.php?id={$idContato}");
                die();
                //Esse bloco todo é o que vai GRAVAR O CAMINHO DO ARQUIVO no banco de dados, executado SE não houver erros
            }
      //  }
    }


    include "templateContato.php";
?>