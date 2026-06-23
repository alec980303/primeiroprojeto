
    <h1>Lista de Usuário</h1>

    <div class='text-end'>
        <p><a href = '?pagina=usuario/adicionar.php' class="btn btn-primary btn-lg"  > <i class="bi bi-person-add"></i> Adicionar</a></p>
    </div>
    
    
    <table class="table table-striped table-striped-columns table-dark table-hover">
     <tr>
        <th>Código</th>
        <th>Nome</th>
        <th>Email</th>
        <th>ações</th>
     </tr>
  <?php
  //require_once "../conexao.php";
  $sql = "SELECT id_usuario, no_nome, no_email, dt_data FROM usuario";
  $stmt = $pdo->query($sql);

  while ($linha = $stmt->fetch(PDO::FETCH_ASSOC))
    {
 ?>        
     <tr>   
        <td><?php echo $linha['id_usuario']?></td>
        <td><?php echo $linha['no_nome']?></td>
         <td><?php echo $linha['no_email']?></td>
        <td><a href = "?pagina=usuario/alterar.php&id_usuario=<?php echo $linha['id_usuario']?>" class='btn btn-warning btn-sm' > <i class="bi bi-pencil-square"></i> Editar</a> 
         <a href = '?pagina=usuario/deletar.php&id_usuario=<?= $linha['id_usuario']?>' class='btn btn-danger btn-sm'  onclick="confirm('Você deseja excluir este registro?');" > <i class="bi bi-trash"></i> Excluir</a>  
         <a href = '?pagina=usuario/visualizar.php&id_usuario=<?php echo $linha['id_usuario']?>' class='btn btn-primary btn-sm' > <i class="bi bi-shift"></i> Visualizar</a></td>
</td> 

     </tr>
<?php
}   
    
    ?>
</table>




  
   
