
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Gerenciador</title>
</head>
<body>
    <h1>Cadastro de Contatos</h1>
    <?php if(!$exibirFavoritos):?>
    <form action="index.php" method="get">
        <input type="hidden" name="rota" value="<?= $exibirTabela ? 'contatos' : 'editar' ?>">
        <fieldset>
            <legend>Novo Contato</legend>
            <input type="hidden" id="id" name="id" value="<?= $contato -> getId() ?>">
            <label for="nome">nome: </label>
<!--Adicionando Função PHP para o Erro de Nomes-->
            <?php if(array_key_exists('nome',$listaErros)):?>
                <span class="erro"><?= $listaErros['nome']?></span>
            <?php endif;?>
            <input type="text" id="nome" name="nome" value="<?= $contato -> getNome() ?>">
            <label for="tel">telefone: </label>
<!--Adicionando uma função PHP para Inválidar telefones-->
            <?php if(array_key_exists('telefone',$listaErros)):?>
                <span class="erro"><?= $listaErros['telefone']?></span>
            <?php endif;?>
            <input type="text" id="telefone" name='telefone' value="<?= $contato -> getTelefone() ?>" placeholder="(xx) xxxxx-xxxx">
            <label for="email">email:</label>
<!--Adicionando função PHP para validar e-mail-->
            <?php if(array_key_exists('email',$listaErros)):?>
                <span class ="erro"><?= $listaErros['email'] ?></span>
            <?php endif;?>    
            <input type="text" id="email" name="email" value="<?= $contato -> getEmail() ?>" placeholder="exemple@service.com">
            <label for="nasc">Data de Nascimento: </label>
<!--Adicionando função PHP para validar a data de nascimento-->
            <?php if(array_key_exists('nascimento',$listaErros)):?>
                <span class="erro"><?= $listaErros['nascimento'] ?></span>
            <?php endif;?>
            <input type="date" id="nasc" name="nascimento" value="<?= $contato -> getNascimento() ?>" required>
            <label >Favoritar <input type="checkbox" name="favorito" value="0" <?= ($contato -> getFavorito()) == 1 ? 'checked': '' ?>></label>
            <?php if($controleEmail):?>
            <label for="receber">
                Deseja receber um email ?
                <input type="checkbox" name="receber" id="receber" value="1">
            </label>
            <?php endif;?>

            <input type="submit"  id="Cadastrar" value="<?= $exibirTabela ? 'Cadastrar': 'Salvar' ?>">
            <?php if(!$exibirTabela){
                echo '<a href = "index.php?rota=contatos" id= "cancelar" class = "bt-auxiliares">Cancelar</a>';
            }?>
        </fieldset>
    </form>
    <?php endif;?>
    <?php if($exibirTabela):?>
    <table>
        <tr>
            <th>Nome</th>
            <th>Telefone</th>
            <th>email</th>
            <th>Nascimento</th>
            <th>Favorito</th>
            <th>Opções</th>
        </tr>
        <?php foreach ($listaContatos as $contato): ?>
            <tr>
                <td><a href="index.php?rota=contato&id=<?=$contato -> getId()?>"><?php echo $contato -> getNome();?></a></td>
                <td><?php echo $contato -> getTelefone()?? 'Não Informado';?></td> 
                <td><?php echo $contato -> getEmail() ?? 'Não Informado';?></td>
                <td><?php echo dataParaExibir($contato -> getNascimento());?></td>
                <td><?php echo $contato -> getFavorito() ? 'sim' : 'não';?></td>
                <td>
                  <a href="index.php?rota=editar&id=<?=$contato -> getId() ?>"><i class="bi bi-pencil-fill"></i></a>
                  <a href="index.php?rota=remover&id=<?= $contato -> getId() ?>"><i class="bi bi-trash-fill"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <a href="index.php?rota=favoritos" id="bt-favoritos" class="bt-auxiliares">Exibir Favoritos</a>
    <?php endif;?>
    <?php if(!$exibirTabela && $exibirFavoritos):?>
        <table>
           <tr>
            <th>Nome</th>
            <th>Telefone</th>
            <th>email</th>
            <th>Nascimento</th>
            <th>Favorito</th>
         </tr>
        <?php foreach ($listaFavoritos as $favorito): ?>
            <tr>
                <td><?php echo $favorito->getNome();?></td>
                <td><?php echo $favorito->getTelefone() ?? 'Não Informado';?></td>
                <td><?php echo $favorito->getEmail() ?? 'Não Informado';?></td>
                <td><?php echo dataParaExibir($favorito->getNascimento());?></td>
                <td><?php echo $favorito ->getFavorito() ? 'sim':'não';?></td>
            </tr>
        <?php endforeach; ?>
        </table>
        <a href="index.php?rota=contatos" class="bt-auxiliares">Exibir Todos</a>
    <?php endif;?>
</body>
</html>