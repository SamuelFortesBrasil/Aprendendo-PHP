<?php
    echo "<p>Iniciando o script</p>";
    try{
        echo "<p>Você vai ler esse parágrafo</p>";
        throw new Exception("Algo deu errado");
        echo "<p>Mais não vai ler esse!</p>";
    }catch(Exception $e){
        echo "Exceção capturada com a seguinte mensagem: " . $e->getMessage();
    }
    echo "<p>Finalizado o script</p>";

?>