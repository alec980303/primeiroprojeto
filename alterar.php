<div class='text-end mt-2'>
    <p><a href = '?pagina=lista.php' class="btn btn-primary btn-lg"  >Voltar para lista</a></p>
</div>

<?php

 require_once "conexao.php";

 $id_noticia=$_GET['id_noticia'];
 
  $sql = "SELECT id_noticia, no_titulo, no_autor, dt_noticia, txt_resumo, txt_descricao FROM noticia WHERE id_noticia=$id_noticia";

  $stmt = $pdo->query($sql);

  $rs = $stmt->fetchAll(PDO::FETCH_ASSOC);

  $campo_completo = $rs[0]['dt_noticia'];

// Extrai apenas a data formatada no padrão brasileiro
$apenas_data = date('d/m/Y', strtotime($campo_completo));




?>

<div class="container">

<form action="alterarnoticia.php" method="post" enctype="multipart/form-data">

<h3 class="text-center text-primary">Alterar Noticia</h3>

<input type="hidden" name='id_noticia' value=<?= $rs[0]['id_noticia']?>>

<div class="mb-3">
<label for="no_titulo" class="form-label"> Titulo Noticias:</label>
<input type="text" class="form-control" id="no_titulo" name="no_titulo" value="<?= $rs[0]['no_titulo']?>" placeholder="digite o titulo da noticia" required> </br>
</div>

<div class="mb-3">
<label for="txt_resumo" class="form-label">Resumo:</label>
<textarea id="txt_resumo" class="form-control" name="txt_resumo" rows="4" cols="50" placeholder="escreva um resumo"><?= $rs[0]['txt_resumo']?></textarea></br>
</div>

<div class="mb-3">
<label for="txt_descricao" class="form-label">Descreva a Noticia</label>
<textarea id="txt_descricao" name="txt_descricao" class="form-control" rows="4" cols="50"  placeholder='Descreva a Noticia'><?= $rs[0]['txt_descricao']?></textarea> </br>
</div>

<div class="mb-3">
<label for="no_imagem" class="form-label"> clique para subir a imagem</label>>
<input type="file" class="form-control" id="no_imagem" name="no_imagem" multiple > </br>
</div> 

<div class="mb-3">
<label for="no_autor" class="form-label">Autor:</label>
<input type="text" id="no_autor" class="form-control" name="no_autor" value="<?= $rs[0]['no_autor']?>" placeholder="digite o nome do autor" required> </br>
</div>

<div class="mb-3">
<label for="dt_noticia" class="form-label">Data da Noticia</label>
<input type="text" id="dt_noticia" class="form-control" name="dt_noticia" value="<?=$apenas_data?>" placeholder="digite a data" required> </br>
</div>

<div class="mb-3">
<button type="submit">Enviar</button>
</div>

</form>

</div>



