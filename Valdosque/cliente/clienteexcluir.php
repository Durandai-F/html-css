<?php include "../webservice/conexao.php"; ?> 
<!doctype html>
<html lang="pt-br"> <!-- Configura a idioma da página HTML -->
  <head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>  
      <?php             
        if (isset($_GET['id_cliente'])) {
            $id_cliente  = filter_input(INPUT_GET, 'id_cliente', FILTER_VALIDATE_INT); // Valida o ID para garantir que é um inteiro
            //var_dump($id_chamado); 
            if ($id_cliente !== false) {
              $sql = "DELETE FROM cliente where id_cliente  =  $id_cliente";
               //var_dump($sql);
              //retorna se deu certo a exclusão
              if (mysqli_query($conn, $sql)){                        
                  header('location: clienteconsulta.php');
              }
              else
              {
                echo '<script type="text/javascript">';
                echo 'alert("Erro na exclusão!");'; // Exibe o alerta
                echo 'window.location.href = "clienteconsulta.php";'; // Redireciona para a página PHP
                echo '</script>';
              }     
            } 
            else
              {
                echo '<script type="text/javascript">';
                echo 'alert("Cliente não localilzado!");'; // Exibe o alerta
                echo 'window.location.href = "clienteconsulta.php";'; // Redireciona para a página PHP
                echo '</script>';                
              }            

        } else {
            echo '<script type="text/javascript">';
            echo 'alert("Necessário informar o código do cliente para exclusão!");'; // Exibe o alerta
            echo 'window.location.href = "clienteconsulta.php";'; // Redireciona para a página PHP
            echo '</script>';
        }


        ?> 

        
   



    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>  