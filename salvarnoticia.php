<?php 


require_once "conexao.php";

$no_titulo=$_POST['no_titulo'];

$txt_resumo=$_POST['txt_resumo'];

$txt_descricao=$_POST['txt_descricao'];

$no_autor=$_POST['no_autor'];

$dt_noticia=$_POST['dt_noticia'];

try{

$sql="INSERT INTO noticia (no_titulo, txt_resumo, txt_descricao, no_autor, dt_noticia) VALUES (:no_titulo, :txt_resumo, :txt_descricao, :no_autor, :dt_noticia)"; 
$stmt = $pdo->prepare($sql);

$stmt->bindParam(':no_titulo', $no_titulo );
$stmt->bindParam(':txt_resumo', $txt_resumo );
$stmt->bindParam(':txt_descricao', $txt_descricao );
$stmt->bindParam(':no_autor', $no_autor );
$stmt->bindParam(':dt_noticia', $dt_noticia );

$stmt->execute();

//echo "<a href='lista.php'>clique para voltar para lista </a>";
echo "
<script>
    alert('Dados Inseridos com Sucesso!');
    window.location.href= 'lista.php';
</script>";

//echo"<script> window.location.href= lista.php </script>"

//header("Location: lista.php");
}
catch (PDOException $e) 
{
    echo "Erro ao inserir: " . $e->getMessange();
}


?>