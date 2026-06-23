<?php

require_once "conexao.php";

$no_login=$_POST['login'];
$no_senha=$_POST['senha'];

// arquivo que conecta ao banco de dados

    try {
        //buscar o usuario no banco de dados
        if  ($no_login && $no_senha)  {
            $sql = "SELECT id_usuario, no_senha, no_nome FROM usuario WHERE no_email=:no_login and no_senha=:no_senha";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'no_login'=>$no_login,
                'no_senha'=>$no_senha
            ]);
            $usuario = $stmt->fetchAll(PDO::FETCH_ASSOC);
            // var_dump($usuario);die;
            $total = count($usuario);
           if ($total == 0 || $total==null || $total=='') {

                echo "<a href='login.php'>clique aqui para voltar ao login</a>";               
           
           }else{

                header("Location: lista.php");

           }


        }
        
    } catch (\PDOException $e) 
    {
        echo 'erro na conexão ou consulta ' . $e->getmessage();
        
    }



 

?>