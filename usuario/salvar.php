<?php 

$no_nome=$_POST['no_nome'];

$no_email=$_POST['no_email'];

$no_senha=$_POST['no_senha'];



try{

$sql="INSERT INTO usuario (no_nome, no_email, no_senha) VALUES (:no_nome, :no_email, :no_senha)"; 
$stmt = $pdo->prepare($sql);

$stmt->bindParam(':no_nome', $no_nome );
$stmt->bindParam(':no_email', $no_email );
$stmt->bindParam(':no_senha', $no_senha );

$stmt->execute();

//echo "<a href='lista.php'>clique para voltar para lista </a>";
echo "
<script>
    alert('Dados Inseridos com Sucesso!');
    window.location.href= '?pagina=usuario/lista.php';
</script>";

//echo"<script> window.location.href= lista.php </script>"

//header("Location: lista.php");
}
catch (PDOException $e) 
{
    echo "Erro ao inserir: " . $e->getMessange();
}


?>