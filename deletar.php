<?php

require_once "conexao.php";

$id_noticia=$_GET['id_noticia'];

//var_dump($id_noticia);die;



    $sql = "DELETE FROM noticia WHERE id_noticia = :id_noticia";
    $stmt = $pdo->prepare($sql);


    $stmt->bindParam(':id_noticia', $id_noticia, PDO::PARAM_INT);
    $stmt->execute();

    $linhasAfetadas = $stmt->rowCount();

    if ($linhasAfetadas > 0) {
        echo "
        //mensagem
        <script>
            alert('Dados excluidos com Sucesso!');
            window.location.href= 'lista.php';
        </script>";
    } else {
    
        echo "<script>
        alert('Nenhum Resgisto encontrado com esse Id');
        window.location.href= 'lista.php';

    </script>";
    }




?>