<?php 
    class RepositorioTarefas{

        private $pdo;

        public function __construct(PDO $pdo){
            $this->pdo = $pdo;
        }

        public function salvar(Tarefa $tarefa){
            $prazo = $tarefa->getPrazo();

            if($prazo == ''){
                $prazo = 'NULL';
            }else{
                $prazo = "'{$prazo}'";
            }

            $sqlGravar = "INSERT INTO tarefas(nome,descricao,prioridade,prazo,concluida) VALUES(:nome,:descricao,:prioridade,:prazo,:concluida)";
            //preparando a query
            $query = $this->pdo->prepare($sqlGravar);
            //executando a query com parâmetros nomeados
            $query -> execute([
                'nome' => strip_tags($tarefa->getNome()),
                'descricao' =>strip_tags($tarefa->getDescricao()),
                'prioridade' => $tarefa -> getPrioridade(),
                'prazo' => $tarefa -> getPrazo(),
                'concluida' => ($tarefa->getConcluida()) ? 1 : 0,
            ]);
        }

        public function atualizar(Tarefa $tarefa){
            $prazo = $tarefa->getPrazo();

            if($prazo == ''){
                $prazo = 'NULL';
            }else{
                $prazo = "'{$prazo}'";
            }

            $sqlEditar = "UPDATE tarefas SET
                            nome = :nome,
                            descricao = :descricao,
                            prioridade = :prioridade,
                            prazo = :prazo,
                            concluida = :concluida
                            WHERE id = :id
            ";

            $query = $this->pdo->prepare($sqlEditar);
            $query->execute([
                'nome' => strip_tags($tarefa->getNome()),
                'descricao' => strip_tags($tarefa->getDescricao()),
                'prioridade' => $tarefa -> getPrioridade(),
                'prazo' => $tarefa -> getPrazo(),
                'concluida' => ($tarefa ->getConcluida()) ? 1 : 0,
                'id' => $tarefa -> getId(),
            ]);
        }

        public function buscar(int $tarefaId = 0) : Tarefa | array{
                if($tarefaId > 0){
                    return $this->buscarTarefa($tarefaId);
                }else{
                    return $this->buscarTarefas();
                }
        }

        private function buscarTarefas() : array{
            $sqlBusca = "SELECT * FROM tarefas";
            $resultado = $this->pdo->query(
                $sqlBusca,
                PDO::FETCH_CLASS,
                'Tarefa'
            );

            $tarefas = [];

            foreach($resultado as $tarefa){
                $tarefa -> setAnexos($this->buscarAnexos($tarefa->getId()));
                $tarefas[] = $tarefa;
            }

            return $tarefas;
        }

        private function buscarTarefa(int $tarefaId) : Tarefa{
            $sqlBusca = "SELECT * FROM tarefas WHERE id = :tarefaId";
            $query = $this->pdo->prepare($sqlBusca);
            $query->execute([
                'tarefaId' => $tarefaId,
            ]);
            $tarefa = $query->fetchObject('Tarefa');
            if(!is_object($tarefa)){
                throw new Exception("A tarefa com o id {$tarefaId} não existe");
            }
            $tarefa->setAnexos($this->buscarAnexos($tarefa->getId()));

            return $tarefa;
        }

        public function remover(int $tarefaId){
            $sqlRemover = "DELETE FROM tarefas WHERE id = :tarefaId";
            $query = $this->pdo->prepare($sqlRemover);
            $query->execute(['tarefaId'=>$tarefaId]);
        }

        public function buscarAnexos(int $tarefaId) : array{
            $sqlBusca = "SELECT * FROM anexos WHERE idTarefa = :tarefaId";
            $query = $this->pdo->prepare($sqlBusca);
            $query -> execute([
                "tarefaId" => $tarefaId,
            ]);
            $anexos = [];
            while($anexo = $query->fetchObject('Anexo')){
                $anexos[] = $anexo;
            }
            return $anexos;
        }

        public function buscarAnexo(int $anexoId) : Anexo{
            $sqlBusca = "SELECT * FROM anexos WHERE id = :anexoId";
            $query = $this->pdo->prepare($sqlBusca);
            $query->execute(['anexoId' => $anexoId]);
            $anexo = $query->fetchObject('Anexo');
            if(!is_object($anexo)){
                throw new Exception("O anexo com o id {$anexoId} não existe");
            }
            return $anexo;
        }

        public function salvarAnexo(Anexo $anexo){
            $sqlGravar = "INSERT INTO anexos (idTarefa,nome,arquivo) VALUES(:idTarefa,:nome,:arquivo)";
            $query = $this->pdo->prepare($sqlGravar);
            $query->execute([
                'idTarefa' => $anexo->getidTarefa(),
                'nome' => $anexo ->getNome(),
                'arquivo' => $anexo -> getArquivo(),
            ]);
        }

        public function removerAnexo(int $id){
            $sqlRemover = "DELETE FROM anexos WHERE id = :id";
            $query = $this->pdo->prepare($sqlRemover);
            $query -> execute(['id'=> $id]);
        }
    }

?>