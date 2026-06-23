<?php
require_once "conexao.php";

$id_noticia=$_POST['id_noticia'];

$no_titulo=$_POST['no_titulo'];

$txt_resumo=$_POST['txt_resumo'];

$txt_descricao=$_POST['txt_descricao'];

$no_autor=$_POST['no_autor'];

$dt_noticia=$_POST['dt_noticia'];



$dataBr = $dt_noticia;

// Cria o objeto DateTime com base no formato brasileiro
$dateObj = DateTime::createFromFormat('d/m/Y', $dataBr);

// Formata para o padrão americano (YYYY-MM-DD)
$dataBanco = $dateObj->format('Y-m-d');





try{

$sql="UPDATE noticia SET no_titulo = :no_titulo, txt_resumo = :txt_resumo, txt_descricao = :txt_descricao, no_autor = :no_autor, dt_noticia = :dt_noticia WHERE id_noticia = :id_noticia";

$stmt = $pdo->prepare($sql); 


$stmt->execute([
    'id_noticia' => $id_noticia,
    'no_titulo' => $no_titulo,
    'txt_resumo' => $txt_resumo,
    'txt_descricao' => $txt_descricao,
    'no_autor' => $no_autor,
    'dt_noticia' => $dataBanco
]);

echo "
<script>
    alert('Dados alterados com Sucesso!');
    window.location.href= 'lista.php';
</script>";

} catch (\PDOException $e) 
    {
        echo 'erro na conexão ou consulta ' . $e->getmessage();
        
    }

?>