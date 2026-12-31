<?php 
    class Anexo{
        private $id = 0;
        private $idTarefa = 0;
        private $nome = '';
        private $arquivo = '';

        public function setId(int $id){
            $this->id = $id;
        }

        public function getId() : int{
            return $this->id;
        }

        public function setidTarefa(int $idTarefa){
            $this->idTarefa = $idTarefa;
        }

        public function getidTarefa() : int{
            return $this->idTarefa;
        }

        public function setNome(string $nome){
            $this->nome = $nome;
        }

        public function getNome() : string{
            return $this->nome;
        }

        public function setArquivo(string $arquivo){
            $this->arquivo = $arquivo;
        }

        public function getArquivo() : string{
            return $this->arquivo;
        }



    }


?>