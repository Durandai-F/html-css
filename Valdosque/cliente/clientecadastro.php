<?php include "../webservice/conexao.php"; ?> 
 <!doctype html>
<html lang="pt-br"> <!-- Configura a idioma da página HTML -->
  <head>
    <meta charset="utf-8"> <!--Garante que o conteúdo seja exibido corretamente em diferentes plataformas --> 
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!--Otimiza a exibição de uma página web em diferentes dispositivos -->   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
         <?php
           //Carrega os campos
           $no_cliente = $_POST['no_cliente'];
           $no_situacao = $_POST['no_situacao'];   
           $no_endereco = $_POST['no_endereco'];           
           $no_bairro = $_POST['no_bairro'];                      
           $no_cidade = $_POST['no_cidade'];
           $no_uf = $_POST['no_uf'];
           $no_email = $_POST['no_email'];
           $nu_dddtel = $_POST['nu_ddd'];
           $nu_telefone = $_POST['nu_telefone'];           
           $dt_cadastro = date('Y-m-d');
           // Validação para não deixar passar o nome vazio
           if (!empty($no_cliente)) 
            {   
              //Grava todo insert em um query
              $sql = "INSERT INTO `cliente`(`no_cliente`,`no_situacao`, `no_endereco`, `no_bairro`,`no_cidade`,`no_uf`,`no_email`,`nu_dddtel`,`nu_telefone`, `dt_cadastro`) VALUES
              ('$no_cliente', '$no_situacao', '$no_endereco', '$no_bairro', '$no_cidade', '$no_uf', '$no_email', '$nu_dddtel', '$nu_telefone', '$dt_cadastro')";
              var_dump($sql);
              //retorna se deu certo a inserção

              if (mysqli_query($conn, $sql)){     //Executa a query de insert                 
                  echo '<script type="text/javascript">';
                  echo 'alert("Cadastro realizado com sucesso");'; // Exibe o alerta
                  echo 'window.location.href = "clientepage.php";'; // Redireciona para a página PHP
                  echo '</script>';                  
              }
              else
              {               
                echo '<script type="text/javascript">';
                echo 'alert("Erro no cadastro!");'; // Exibe o alerta
                echo 'window.location.href = "clientepage.php";'; // Redireciona para a página PHP
                echo '</script>';
                                     
              }              
            }
          else
          {
             echo '<script type="text/javascript">';
             echo 'alert("Informe nome do Cliente!");'; // Exibe o alerta
             echo 'window.location.href = "clientepage.php";'; // Redireciona para a página PHP
             echo '</script>';

          }
           //     header('Location: agendapage.php');
         ?>             
           

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>