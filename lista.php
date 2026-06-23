
<html lang="pt-BR">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <h1>Lista De Noticias</h1>
    <div class='text-end'>        
        <p><a href='?pagina=adicionar.php' class="btn btn-primary btn-lg"><i class="bi bi-card-checklist"></i> Adicionar</a></p>
    </div>
     <table class="table table-striped table-striped-columns table-dark table-hover">
     <tr>
        <th>id</th>
        <th class='text text-center'>Titulo</th>
        <th class='text text-center'>Ações</th>
     </tr>
  <?php
 /// require_once "conexao.php";
  $sql = "SELECT id_noticia, no_titulo, no_autor, dt_noticia FROM noticia";
  $stmt = $pdo->query($sql);

  while ($linha = $stmt->fetch(PDO::FETCH_ASSOC))
    {
 ?>        
     <tr>   
        <td class='text text-center'><?php echo $linha['id_noticia']?></td>
        <td class='text text-center'><?php echo $linha['no_titulo']?></td>
        <td class='text text-center'>
            <a href = "?pagina=alterar.php&id_noticia=<?php echo $linha['id_noticia']?>" class='btn btn-warning btn-sm' > <i class="bi bi-pencil-square"></i> Editar</a> 
            <a href = '?pagina=deletar.php&id_noticia=<?= $linha['id_noticia']?>' class='btn btn-danger btn-sm'  onclick="confirm('Você deseja excluir este registro?');" > <i class="bi bi-trash"></i> Excluir</a>  
            <a href = '?pagina=visualizar.php&id_noticia=<?php echo $linha['id_noticia']?>' class='btn btn-primary btn-sm' > <i class="bi bi-shift"></i> Visualizar</a>
        </td>
</td> 

     </tr>
<?php
}   
    
    ?>
</table>




      


