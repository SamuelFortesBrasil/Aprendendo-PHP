<?php 
    class RepositorioTarefas{

        private $pdo;

        public function __construct(PDO $pdo){
            $this->pdo = $pdo;
        }

        public function salvar(Tarefa $tarefa){
            $nome = strip_tags($this->conexao->escape_string($tarefa->getNome()));
            $descricao = strip_tags($this->conexao->escape_string($tarefa->getDescricao()));
            $prioridade = $tarefa->getPrioridade();
            $prazo = $tarefa->getPrazo();
            $concluida = ($tarefa->getConcluida()) ? 1 : 0;

            if($prazo == ''){
                $prazo = 'NULL';
            }else{
                $prazo = "'{$prazo}'";
            }

            $sqlGravar = "INSERT INTO tarefas(nome,descricao,prioridade,prazo,concluida) VALUES
            (
                '{$nome}',
                '{$descricao}',
                '{$prioridade}',
                 {$prazo},
                '{$concluida}'
            )";

            $this->conexao->query($sqlGravar);
        }

        public function atualizar(Tarefa $tarefa){
            $id = $tarefa->getId();
            $nome = strip_tags($this->conexao->escape_string($tarefa->getNome()));
            $descricao = strip_tags($this->conexao->escape_string($tarefa->getDescricao()));
            $prioridade = $tarefa->getPrioridade();
            $prazo = $tarefa->getPrazo();
            $concluida = ($tarefa->getConcluida()) ? 1 : 0;

            if($prazo == ''){
                $prazo = 'NULL';
            }else{
                $prazo = "'{$prazo}'";
            }

            $sqlEditar = "UPDATE tarefas SET
                            nome = '{$nome}',
                            descricao = '{$descricao}',
                            prioridade = '{$prioridade}',
                            prazo = {$prazo},
                            concluida = '{$concluida}'
                            WHERE id = {$id}
            ";

            $this->conexao->query($sqlEditar);
        }

        public function buscar(int $tarefaId = 0){
                if($tarefaId > 0){
                    return $this->buscarTarefa($tarefaId);
                }else{
                    return $this->buscarTarefas();
                }
        }

        private function buscarTarefas(){
            $sqlBusca = "SELECT * FROM tarefas";
            $resultado = $this->pdo->query(
                $sqlBusca,
                PDO::FETCH_CLASS,
                'Tarefa'
            );

            $tarefas = [];

            foreach($resultado as $tarefa){
                $tarefa -> setAnexos($this->buscarAnexos($tarefa->getId()));
            }

            return $tarefas;
        }

        private function buscarTarefa(int $tarefaId) : Tarefa{
            $sqlBusca = "SELECT * FROM tarefas WHERE id = {$tarefaId}";
            $resultado = $this->conexao->query($sqlBusca);

            $tarefa = $resultado->fetch_object('Tarefa');
            $tarefa->setAnexos($this->buscarAnexos($tarefa->getId()));

            return $tarefa;
        }

        public function remover(int $tarefaId){
            $sqlRemover = "DELETE FROM tarefas WHERE id = {$tarefaId}";
            $this->conexao->query($sqlRemover);
        }

        public function buscarAnexos(int $tarefaId) : array{
            $sqlBusca = "SELECT * FROM anexos WHERE idTarefa = :tarefaId";
            $query = $this->pdo->prepare($sqlBusca);
            $query -> execute([
                "tarefaId" => $tarefaId,
            ]);
            $anexos = [];
            while($anexo = $query->fetch_object('Anexo')){
                $anexos[] = $anexo;
            }
            return $anexos;
        }

        public function buscarAnexo(int $anexoId) : Anexo{
            $sqlBusca = "SELECT * FROM anexos WHERE id = {$anexoId}";
            $resultado = $this->conexao->query($sqlBusca);
            return $resultado->fetch_object('Anexo');
        }

        public function salvarAnexo(Anexo $anexo){
            $nome = strip_tags($this->conexao->escape_string($anexo->getNome())); 
            $arquivo = strip_tags($this->conexao->escape_string(($anexo->getArquivo())));
            $sqlGravar = "INSERT INTO anexos (idTarefa,nome,arquivo) VALUES(
                    {$anexo->getIdTarefa()},
                    '{$nome}',
                    '{$arquivo}'
            )";
            $this->conexao->query($sqlGravar);
        }

        public function removerAnexo(int $id){
            $sqlRemover = "DELETE FROM anexos WHERE id = {$id}";
            $this->conexao->query($sqlRemover);
        }
    }

?>