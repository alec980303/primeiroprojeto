<?php

$id_usuario=$_GET['id_usuario'];



try{
 $sql = "SELECT id_usuario, no_nome, no_email FROM usuario  WHERE id_usuario = $id_usuario" ;
$stmt = $pdo->query($sql);

$linha = $stmt->fetch(PDO::FETCH_ASSOC);


?>




   

    <h3 class="text-center text-primary">Visualizar Usuário</h3>
    <div class='text-end'>
        <p><a href = '?pagina=usuario/lista.php' class="btn btn-primary btn-lg"  >Voltar para lista de Usuários</a></p>
    </div>
    <hr>

    <p class='text-primary fw-bold'>Código :</p>
    <p> <?php echo $linha['id_usuario']; ?></p>
    <hr>
    <p class='text-info fw-bold'>Nome do Usuário :</p>
    <p><?php echo $linha['no_nome']; ?></p>
    <hr>
    <p class='text-dark fw-bold'>Email do Usuário :</p>
    <p><?php echo $linha['no_email']; ?></p>
    <hr>
    

<?php


} catch (\PDOException $e) 
    {
        echo 'erro na conexão ou consulta ' . $e->getmessage();
        
    }

?>