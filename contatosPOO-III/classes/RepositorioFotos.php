<?php 
class RepositorioFotos{
    private $pdo;
    public function __construct(PDO $pdo){
        $this -> pdo = $pdo;
    }

    //buscar foto - PDO
    public function buscarFoto($idContato){
        $sql = "SELECT * FROM fotos WHERE idContato=:idContato";
        $query = $this->pdo->prepare($sql);
        $query->execute(['idContato'=>$idContato]);
        $foto = $query -> fetchObject('Foto');
      //  var_dump($foto);
        return $foto;
    }
    //buscar arquivo - PDO
    public function buscarArquivo($idContato){
        $sql = "SELECT arquivo FROM fotos WHERE idContato=:idContato";
        $query = $this->pdo->prepare($sql);
        $query->execute(['idContato'=> $idContato]);
        $arquivo = $query-> fetchObject('Foto');
        if(!is_object($arquivo)){
            throw new Exception("O arquivo de foto não existe!");
        }
        return $arquivo;
    }

    //gravar foto
    public function gravarFoto($foto){
        $idContato = $foto -> getIdContato();
        $nomeFoto = strip_tags($this->conexao->escape_string($foto->getNomeFoto()));
        $arquivo = strip_tags($this->conexao->escape_string($foto->getArquivo()));
        $sql = "INSERT INTO fotos(idContato,nomeFoto,arquivo)VALUES (:idContato,:nomeFoto,:arquivo)";

        $query = $this -> pdo -> prepare($sql);
        $query->execute([
            'idContato' => $foto->getIdContato(),
            'nomeFoto' => strip_tags($foto->getNomeFoto()),
            'arquivo' => strip_tags($foto -> getArquivo())
        ]);
    }
    //remover foto
    public function removerFoto($id){
        $sql = "DELETE FROM fotos  WHERE idContato=:id";
        $query = $this->pdo->prepare($sql);
        $query->execute(['id'=>$id]);
    }
}


?>