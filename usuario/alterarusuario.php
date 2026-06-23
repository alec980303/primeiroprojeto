<?php
require_once "conexao.php";

$id_usuario=$_POST['id_usuario'];

$no_nome=$_POST['no_nome'];

$no_email=$_POST['no_email'];

$no_senha=$_POST['no_senha'];

try{

$sql="UPDATE usuario SET no_nome = :no_nome, no_email = :no_email, no_senha = :no_senha WHERE id_usuario = :id_usuario";

$stmt = $pdo->prepare($sql); 


$stmt->execute([
    'id_usuario' => $id_usuario,
    'no_nome' => $no_nome,
    'no_email' => $no_email,
    'no_senha' => $no_senha,
]);

echo "
<script>
    alert('Dados alterados com Sucesso!');
    window.location.href= 'listausuario.php';
</script>";

} catch (\PDOException $e) 
    {
        echo 'erro na conexão ou consulta ' . $e->getmessage();
        
    }

?>