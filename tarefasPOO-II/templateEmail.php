<h1>Tarefa: <?=$tarefa->getNome()?></h1>
<p>
    <strong>Concluída: </strong>
    <?=$tarefa->getConcluida()?'Sim':'Não'?>
</p>
<p>
    <strong>Descrição: </strong>
    <?= nl2br($tarefa->getDescricao())?>
</p>
<p>
    <strong>Prazo: </strong>
    <?=dataParaExibir($tarefa->getPrazo())?>
</p>
<p>
    <strong>Prioridade:</strong>
    <?=traduzirPrioridade($tarefa->getPrioridade())?>
</p>
<!--Template de corpo de email abaixo uma pequena comparação para exibir aviso de anexos-->
<?php if(count($tarefa->getAnexos()) > 0):?>
    <p><strong>Atenção!</strong> Esta tarefa contém anexos!</p>
<?php endif;?>