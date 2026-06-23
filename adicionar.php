
 <div class='text-end mt-2'>
    <p><a href = '?pagina=lista.php' class="btn btn-primary btn-lg"  > <i class="bi bi-arrow-left-circle-fill"></i> Voltar para lista</a></p>
 </div>



<div class="container">

<form action="salvarnoticia.php" method="post" enctype="multipart/form-data">

<h3 class="text-center text-primary">Adicionar Noticia</h3>

<div class="mb-3">
<label for="no_titulo" class="form-label"> Titulo Noticias:</label>
<input type="text" class="form-control" id="no_titulo" name="no_titulo" placeholder="digite o titulo da noticia" required> </br>
</div>

<div class="mb-3">
<label for="txt_resumo" class="form-label">Resumo:</label>
<textarea id="txt_resumo" class="form-control" name="txt_resumo" rows="4" cols="50" placeholder="escreva um resumo"></textarea></br>
</div>

<div class="mb-3">
<label for="txt_descricao" class="form-label">Descreva a Noticia</label>
<textarea id="txt_descricao" name="txt_descricao" class="form-control" rows="4" cols="50"  placeholder='Descreva a Noticia'></textarea> </br>
</div>

<div class="mb-3">
<label for="no_imagem" class="form-label"> clique para subir a imagem</label>>
<input type="file" class="form-control" id="no_imagem" name="no_imagem" multiple > </br>
</div> 

<div class="mb-3">
<label for="no_autor" class="form-label">Autor:</label>
<input type="text" id="no_autor" class="form-control" name="no_autor" placeholder="digite o nome do autor" required> </br>
</div>

<div class="mb-3">
<label for="dt_noticia" class="form-label">Data da Noticia</label>
<input type="date" id="dt_noticia" class="form-control" name="dt_noticia" placeholder="digite a data" required> </br>
</div>

<div class="mb-3">
<button type="submit">Enviar</button>
</div>

</form>

</div>


