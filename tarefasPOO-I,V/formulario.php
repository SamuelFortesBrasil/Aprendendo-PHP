    <form method="POST" >
        <input type="hidden" name="id" value="<?= $tarefa->getId() ?>">
        <fieldset>
            <legend>Nova Tarefa</legend>
            <label for="nome">Tarefa: 
                <?php if($temErros && array_key_exists('nome',$listaErros)):?>
                    <span class="erros">
                        <?php echo $listaErros['nome']?>
                    </span>
                <?php endif;?>
            </label>
            <input type="text" id="nome" name="nome" value="<?=$tarefa->getNome() ?>">
            <label for="descricao">Descrição (Opicional): </label>
            <textarea name="descricao" id="descricao"><?= $tarefa->getDescricao() ?></textarea>
            <label for="prazo">Prazo:
                  <?php if($temErros && array_key_exists('prazo',$listaErros)):?>
                    <span class="erros">
                        <?php echo $listaErros['prazo']?>
                    </span>
                <?php endif;?>
            </label>
            <input type="date" name="prazo" value="<?= $tarefa->getPrazo() ?>">
            <fieldset>
                <legend>Prioridade: </legend>
                <label>
                    Baixa<input type="radio" name="prioridade" id="baixa" value="1" <?= ($tarefa->getPrioridade() == 1)?'checked': '' ?>>
                    Média<input type="radio" name="prioridade" id="media" value="2" <?= ($tarefa->getPrioridade() == 2)?'checked':'' ?>>
                    Alta<input type="radio" name="prioridade" id="alta" value="3" <?= ($tarefa->getPrioridade() == 3)?'checked':'' ?>>
                </label>
            </fieldset>
            <label for="concluida">Tarefa concluída: 
                <input type="checkbox" name="concluida" id="concluida" value="1" <?= ($tarefa->getConcluida() == 1)?'checked': ''?>>
            </label>
            <label for="receber">Deseja receber um email ?
                <input type="checkbox" name="receber" id="receber" value="1">
            </label>
            <input type="submit" id="Cadastrar" value="<?= ($tarefa->getId() > 0) ? 'Atualizar' : 'Cadastrar' ?>">
        </fieldset>
    </form>