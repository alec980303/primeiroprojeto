
 <div class='text-end'>
  <p><a href = '?pagina=usuario/lista.php' class="btn btn-primary btn-lg"  >Voltar para lista</a></p>
</div>


<div class="container">

<form action="?pagina=usuario/salvar.php" method="post" enctype="multipart/form-data">

<h3 class="text-center text-primary">Adicionar Usuário</h3>

<div class="mb-3">
<label for="no_nome" class="form-label"> Usuário:</label>
<input type="text" class="form-control" id="no_nome" name="no_nome" value='' placeholder="digite o nome do Usuário" required> </br>
</div>

<div class="mb-3">
<label for="no_email" class="form-label">Email:</label>
<input type="email" id="no_emial" class="form-control" name="no_email" placeholder="digite o nome do usuário" required> </br>
</div>

<div class="mb-3">
<label for="no_senha" class="form-label">Senha:</label>
<input type="text" id="no_senha" class="form-control" name="no_senha" placeholder="digite sua senha" required> </br>
</div>


<div class="mb-3">
<button type="submit" class='btn btn-primary'> <class="bi bi-send-plus"> </i> Enviar</button>
</div>

</form>

</div>

