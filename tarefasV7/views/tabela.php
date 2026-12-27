    <table>
        <tr>
            <th>Tarefa</th>
            <th>Descrição</th>
            <th>Prazo</th>
            <th>Prioridade</th>
            <th>Concluída</th>
            <th>Opções</th>
        </tr>
            <?php foreach($tarefas as $tarefa):?>
                <tr>
                    <td><a href="index.php?rota=tarefa&id=<?=$tarefa->getId()?>"><?=$tarefa->getNome()?></a></td>
                    <td><?php echo $tarefa->getDescricao() ?? 'Nenhuma';?></td>
                    <td><?php echo dataParaExibir($tarefa->getPrazo());?></td>
                    <td><?php echo traduzirPrioridade($tarefa->getPrioridade());?></td>
                    <td><?php echo $tarefa->getConcluida() ? 'sim' : 'não';?></td>
                    <td>
                      <a href="index.php?rota=editar&id=<?=$tarefa->getId()?>"><i class="bi bi-pencil-fill"></i></a>
                      <a href="index.php?rota=remover&id=<?= $tarefa->getId()?>"><i class="bi bi-trash-fill"></i></a>
                    </td>
                </tr>
            <?php endforeach;?>
    </table>