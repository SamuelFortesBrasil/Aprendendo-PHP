<?php 
class Foto{
    private $id = 0;
    private $idContato = 0;
    private $nomeFoto = '';
    private $arquivo = '';

    public function setId( int $id){
        $this -> id = $id;
    }
    public function getId() : int{
        return $this -> id;
    }

    public function setIdContato(int $idContato){
        $this -> idContato = $idContato;
    }

    public function getIdContato() : int{
        return $this -> idContato;
    }

    public function setNomeFoto(string $nomeFoto){
        $this -> nomeFoto = substr($nomeFoto,0,-4);
    }

    public function getNomeFoto() : string{
        return $this -> nomeFoto;
    }

    public function setArquivo(string $arquivo){
        $this -> arquivo = $arquivo;
    }

    public function getArquivo() : string{
        return $this -> arquivo;
    }


}
?>