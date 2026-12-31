<?php 

    class Tarefa{
        //Adicionando atributos
        private $id = 0;
        private $nome = "";
        private $descricao = "";
        private $prazo = null;
        private $prioridade = 1;
        private $concluida = false;
        private $anexos = [];

        //Adicionando Métodos
        public function setId( int $id){ //As palavras que vem antes do parâmetro dizem qual tipo de dados
            $this-> id = (int) $id; // deve ser colocado no parâmetro, tipo em Java que o tipo de variável é estático.
        }

        public function getId() : int{
            return $this -> id;
        }

        public function setNome( string $nome){
            $this->nome = $nome;
        }

        public function getNome() : string{ //Os retornos também podem receber essa config 
            return $this->nome ;             //Onde já dizem qual o tipo de dado vai voltar
        }

        public function setDescricao( string $descricao){
            $this->descricao = $descricao;
        }

        public function getDescricao() : string{
            return $this->descricao;
        }

        public function setPrazo(string $prazo){
            $this->prazo = $prazo;
        }

        public function getPrazo() : string{
            return $this->prazo ?? '';
        }

        public function setPrioridade( int $prioridade){
            $this->prioridade = $prioridade;
        }

        public function getPrioridade() : int{
            return $this->prioridade;
        }

        public function setConcluida(bool $concluida){
            $this->concluida = $concluida;
        }

        public function getConcluida() : bool{
            return $this->concluida;
        }

        public function setAnexos(array $anexos){
            $this->anexos = [];
            foreach($anexos as $a){
                $this->adicionarAnexo($a);
            }
        }

        public function adicionarAnexo(Anexo $a){
            array_push($this->anexos,$a);
        }

        public function getAnexos() : array{
            return $this->anexos;
        }
    }

?>