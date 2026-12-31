<?php 
    class Repositorio{
        private $pdo;

        public function __construct(PDO $pdo){
            $this -> pdo = $pdo;
        }

        public function buscar(int $idContato = 0) : Contato | array{
            if($idContato > 0){
                return $this -> buscarContato($idContato);   
            }else{
                return $this -> buscarContatos();
            }   
        }

        //buscar todos os contatos
        public function buscarContatos() : array{
            $buscar = "SELECT * FROM contatos";
            $resultado = $this -> pdo -> query(
                $buscar,
                PDO::FETCH_CLASS,
                'Contato'
                );

            $contatos = [];
            
            foreach($resultado as $contato){
                $contatos[] = $contato;
            }

            return $contatos;

        }

        //buscar contato - PDO e erro tratado
        public function buscarContato($id) : ?Contato{
            $buscar = "SELECT * FROM contatos WHERE id= :id";
            $query = $this -> pdo ->prepare($buscar);
            $query -> execute(['id' => $id]);
            $contato = $query->fetchObject('Contato');
            if(!is_object($contato)){
                throw new Exception("O contato com o id {$id} não existe!");
            }
            return $contato;
        }   

        //remover contato
        public function removerContato(int $id){
            $remover = "DELETE FROM contatos WHERE id=:id";
            $query = $this->pdo->prepare($remover);
            $query->execute(['id' => $id]);
        }
        //atualizar contato
        public function atualizarContato(Contato $contato){
            $nascimento = $contato -> getNascimento();

            if(is_object($nascimento)){
                $nascimento = "'{$nascimento->format('Y-m-d')}'";
            }elseif($nascimento == ''){
                $nascimento = 'NULL';
            }else{
                $nascimento = "'{$nascimento}'";
            }

            $editar = "UPDATE contatos SET 
                    nome = :nome,
                    telefone = :telefone,
                    email = :email,
                    nascimento = :nascimento,
                    favorito = :favorito
            WHERE id=:id";

            $query = $this->pdo->prepare($editar);
            $query -> execute([
                'nome' => strip_tags($contato -> getNome()),
                'telefone' => strip_tags($contato -> getTelefone()),
                'email' => strip_tags($contato -> getEmail()),
                'nascimento' => $contato -> getNascimento(),
                'favorito' => ($contato -> getFavorito()) ? 1 : 0,
                'id' => $contato -> getId(),
            ]);
        
        }

        //adicionar contato
        public function adicionarContato(Contato $contato){
            $nascimento = $contato -> getNascimento();
            if(is_object($nascimento)){
                $nascimento = "'{$nascimento->format('Y-m-d')}'";
            }elseif($nascimento == ''){
                $nascimento = 'NULL';
            }else{
                $nascimento = "'{$nascimento}'";
            }

            $adicionar = "INSERT INTO contatos (nome,telefone,email,nascimento,favorito) VALUES (:nome,:telefone,:email,:nascimento,:favorito)";
            
            $query = $this -> pdo ->prepare($adicionar);
            $query->execute([
                'nome' => strip_tags($contato->getNome()),
                'telefone' => strip_tags($contato -> getTelefone()),
                'email' => strip_tags($contato->getEmail()),
                'nascimento' => $contato -> getNascimento(),
                'favorito' => $contato -> getFavorito() ? 1 : 0
            ]);
        }

        public function buscarFavoritos():array{
            $sql = "SELECT * FROM contatos WHERE favorito = 1";
            $resultado = $this->pdo->query(
                $sql,
                PDO::FETCH_CLASS,
                'Contato'
            );
           // echo(var_dump($resultado));
            $favoritos=[];

            foreach($resultado as $favorito){
                $favoritos[] = $favorito;
            }

            return $favoritos;
        }

    }


?>