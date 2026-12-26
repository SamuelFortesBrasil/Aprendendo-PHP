<?php 
class RepositorioFotos{
    private $conexao;
    public function __construct(mysqli $conexao){
        $this -> conexao = $conexao;
    }

    //buscar foto
    public function buscarFoto($idContato){
        $sql = "SELECT * FROM fotos WHERE idContato={$idContato}";
        $resultado = $this -> conexao -> query($sql);
       // var_dump($resultado);
        $foto = $resultado -> fetch_object('Foto');
      //  var_dump($foto);
        return $foto;
    }
    //buscar arquivo
    public function buscarArquivo($idContato){
        $sql = "SELECT arquivo FROM fotos WHERE idContato={$idContato}";
        $resultado = $this -> conexao -> query($sql);
        $arquivo = $resultado -> fetch_object('Foto');
        return $arquivo;
    }

    //gravar foto
    public function gravarFoto($foto){
        $idContato = $foto -> getIdContato();
        $nomeFoto = strip_tags($this->conexao->escape_string($foto->getNomeFoto()));
        $arquivo = strip_tags($this->conexao->escape_string($foto->getArquivo()));
        $sql = "INSERT INTO fotos(idContato,nomeFoto,arquivo)VALUES (
            '{$idContato}',
            '{$nomeFoto}',
            '{$arquivo}'
        )";
        $this -> conexao -> query($sql);
    }
    //remover foto
    public function removerFoto($id){
        $sql = "DELETE FROM fotos  WHERE idContato={$id}";
        return $this -> conexao -> query($sql);
    }
}


?>