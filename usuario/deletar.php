<?php

require_once "../conexao.php";

$id_usuario=$_GET['id_usuario'];

//var_dump($id_noticia);die;



    $sql = "DELETE FROM usuario WHERE id_usuario = :id_usuario";
    $stmt = $pdo->prepare($sql);


    $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
    $stmt->execute();

    $linhasAfetadas = $stmt->rowCount();

    if ($linhasAfetadas > 0) {
        echo "
        //mensagem
        <script>
            alert('Dados excluidos com Sucesso!');
            window.location.href= '?pagina=usuario/lista.php';
        </script>";
    } else {
    
        echo "<script>
        alert('Nenhum Resgisto encontrado com esse Id');
        window.location.href= '?pagina=usuario/lista.php';

    </script>";
    }




?>