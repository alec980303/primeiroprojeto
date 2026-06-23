<?php
require_once "conexao.php";

$id_noticia=$_GET['id_noticia'];



try{
 $sql = "SELECT id_noticia, no_titulo, txt_descricao, no_autor, dt_noticia, txt_resumo FROM noticia  WHERE id_noticia = $id_noticia" ;
  $stmt = $pdo->query($sql);

$linha = $stmt->fetch(PDO::FETCH_ASSOC);

$dataBanco = $linha['dt_noticia'];

// Formata para o padrão americano (YYYY-MM-DD)
$dataBr = date('d/m/Y', strtotime($dataBanco));


?>


    <h3 class="text-center text-primary">Visualizar Noticia</h3>
    <div class='text-end mt-2'>
        <p><a href = '?pagina=lista.php' class="btn btn-primary btn-lg"  >Voltar para lista</a></p>
    </div>    
    <hr>

    <p class='text-primary fw-bold'>Código :</p>
    <p> <?php echo $linha['id_noticia']; ?></p>
    <hr>
    <p class='text-secondary fw-bold'>Descrição :</p>
    <p></p><?php echo $linha['txt_descricao']; ?><p>
    <hr>
    <p class='text-info fw-bold'>Autor :</p>
    <p><?php echo $linha['no_autor']; ?></p>
    <hr>
    <p class='text-dark fw-bold'>Resumo :</p>
    <p><?php echo $linha['txt_resumo']; ?></p>
    <hr>
    <p class='text-primary fw-bold'>Data da Noticia :</p>
    <p><?php echo $dataBr?></p>
    <hr>
    





<?php


} catch (\PDOException $e) 
    {
        echo 'erro na conexão ou consulta ' . $e->getmessage();
        
    }

?>