 <div class='text-end mt-2'>
     <p><a href = '?pagina=usuario/lista.php' class="btn btn-primary btn-lg"  >Voltar para lista de Usuário</a></p>
 </div>

<?php


 $id_usuario=$_GET['id_usuario'];
 
  $sql = "SELECT id_usuario, no_nome, no_email, no_senha FROM usuario WHERE id_usuario=$id_usuario";

  $stmt = $pdo->query($sql);

  $rs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container">

<form action="alterarusuario.php" method="post" enctype="multipart/form-data">

<h3 class="text-center text-primary">Alterar lista de Usuário</h3>

<input type="hidden" name='id_usuario' value=<?= $rs[0]['id_usuario']?>>

<div class="mb-3">
<label for="no_nome" class="form-label"> Lista de Usuário:</label>
<input type="text" class="form-control" id="no_nome" name="no_nome" value="<?= $rs[0]['no_nome']?>" placeholder="Lista de Usuário" required> </br>
</div>

<div class="mb-3">
<label for="no_email" class="form-label">Email:</label>
<input type="text" id="no_email" class="form-control" name="no_email" value="<?= $rs[0]['no_email']?>" placeholder="digite o email do Usuário" required> </br>
</div>

<div class="mb-3">
<label for="no_senha" class="form-label">senha:</label>
<input type="text" id="no_senha" class="form-control" name="no_senha" value="<?= $rs[0]['no_senha']?>" placeholder="digite a senha do Usuário" required> </br>
</div>

<div class="mb-3">
<button type="submit">Enviar</button>
</div>

</form>

</div>

