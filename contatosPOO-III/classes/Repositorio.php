<?php 
    class Repositorio{
        private $conexao;

        public function __construct(mysqli $conexao){
            $this -> conexao = $conexao;
        }

        public function buscar(int $idContato = 0){
            if($idContato > 0){
                return $this -> buscarContato($idContato);   
            }else{
                return $this -> buscarContatos();
            }   
        }

        //buscar todos os contatos
        public function buscarContatos() : array{
            $buscar = "SELECT * FROM contatos";
            $resultado = $this -> conexao -> query($buscar);

            $contatos = [];

            while($contato = $resultado -> fetch_object('Contato')){
                $contatos[] = $contato;
            }

            return $contatos;

        }

        //buscar contato
        public function buscarContato($id) : ?Contato{
            $buscar = "SELECT * FROM contatos WHERE id={$id}";
            $resultado = $this -> conexao->query($buscar);
            $contato = $resultado->fetch_object('Contato');
            return $contato;
        }   

        //remover contato
        public function removerContato(int $id){
            $remover = "DELETE FROM contatos WHERE id={$id}";
            $this ->conexao->query($remover);
        }
        //atualizar contato
        public function atualizarContato(Contato $contato){
            $id = $contato -> getId();
            $nome = strip_tags($this->conexao->escape_string($contato->getNome()));
            $telefone = strip_tags($this->conexao->escape_string($contato->getTelefone()));
            $email =strip_tags($this->conexao->escape_string($contato->getEmail()));
            $nascimento = $contato -> getNascimento();
            $favorito = $contato -> getFavorito();

            if(is_object($nascimento)){
                $nascimento = "'{$nascimento->format('Y-m-d')}'";
            }elseif($nascimento == ''){
                $nascimento = 'NULL';
            }else{
                $nascimento = "'{$nascimento}'";
            }

            $editar = "UPDATE contatos SET 
                    nome = '{$nome}',
                    telefone = '{$telefone}',
                    email = '{$email}',
                    nascimento = {$nascimento},
                    favorito = '{$favorito}'
            WHERE id={$id}";

            $this->conexao->query($editar);
        
        }



        //adicionar contato
        public function adicionarContato(Contato $contato){
            $id = $contato -> getId();
            $nome = strip_tags($this->conexao->escape_string($contato->getNome()));
            $telefone = strip_tags($this->conexao->escape_string($contato->getTelefone()));
            $email = strip_tags($this->conexao->escape_string($contato->getEmail()));
            $nascimento = $contato -> getNascimento();
            $favorito = $contato -> getFavorito();

            if(is_object($nascimento)){
                $nascimento = "'{$nascimento->format('Y-m-d')}'";
            }elseif($nascimento == ''){
                $nascimento = 'NULL';
            }else{
                $nascimento = "'{$nascimento}'";
            }

            $adicionar = "INSERT INTO contatos (nome,telefone,email,nascimento,favorito) VALUES (
                '{$nome}',
                '{$telefone}',
                '{$email}',
                {$nascimento},
                '{$favorito}'
            )";

            $this->conexao->query($adicionar);
        }
    }


?>