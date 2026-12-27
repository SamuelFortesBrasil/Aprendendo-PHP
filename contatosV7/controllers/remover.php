<?php
    $repositorio -> removerContato($_GET['id']);
    header('Location: index.php?rota=contatos');
    die();
?>