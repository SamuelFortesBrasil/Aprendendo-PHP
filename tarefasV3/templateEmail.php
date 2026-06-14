<h1>Tarefa: <?=$tarefa['nome']?></h1>
<p>
    <strong>Concluída: </strong>
    <?=$tarefa['concluida']?'Sim':'Não'?>
</p>
<p>
    <strong>Descrição: </strong>
    <?= nl2br($tarefa['descricao'])?>
</p>
<p>
    <strong>Prazo: </strong>
    <?=dataParaExibir($tarefa['prazo'])?>
</p>
<p>
    <strong>Prioridade:</strong>
    <?=traduzirPrioridade($tarefa['prioridade'])?>
</p>
<!--Template de corpo de email abaixo uma pequena comparação para exibir aviso de anexos-->
<?php if(count($anexos) > 0):?>
    <p><strong>Atenção!</strong> Esta tarefa contém anexos!</p>
<?php endif;?>