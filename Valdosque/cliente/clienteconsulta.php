<?php include "../webservice/conexao.php"; ?> 
<!doctype html>
<html lang="pt-br"> <!-- Configura a idioma da página HTML -->
  <head>
    <meta charset="utf-8"> <!--Garante que o conteúdo seja exibido corretamente em diferentes plataformas --> 
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!--Otimiza a exibição de uma página web em diferentes dispositivos -->
    <title>Chamados</title>  <!-- Titulo da aba do navegador-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!--Confirma exclusão --> 
    <script language="JavaScript" type="text/javascript">
            function checkDelete(){
            return confirm('Confirma exclusão?');
            }
    </script>

  </head>/--+..
/
  <body>  
    <!--  Filtro -->      
    <?php
      //Primeira forma de pesquisa
      if (isset($_POST['no_cliente'])){
        $pesquisar = TRIM($_POST['no_cliente']);
      }
      else{
        $pesquisar = '';
      }     
      $sql = "SELECT id_cliente, no_cliente, no_situacao, nu_dddtel, nu_telefone, dt_cadastro  FROM cliente   WHERE no_cliente like '%$pesquisar%' ORDER BY no_cliente  ASC";
      // Executa o sql
      $dados = mysqli_query($conn, $sql);
      //var_dump($sql);
    ?> 
    <div class="container" > 
        <div  class="row">
            <div class="col">   
                <!-- Card-->                 
                <div class="card w-10 text-align: center" > <!-- Tamanho/alinha  do Card --> 
                      <div class="card-body title text-center" style="background-color:rgb(0, 0, 0);color:white">
                        <h1 class="card-title">Consulta Cliente </h1> <!-- Contante com o TITULO do site--> 
                      </div> 
                        <!-- Campos para consulta" -->  
                      <div class="card-body title text-left" style="background-color:rgb(123, 126, 124);">  
                            <nav class="navbar bg-body-tertiary">
                                <div class="container-fluid">
                                    <form class="form-inline" action="clienteconsulta.php" method="POST">
                                          <div class="container text-center">
                                              <div class="row align-items-start">
                                                  <div class="col col-md-2" style="text-align: left;">
                                                      <label  for="no_cliente" class="form-label"><strong> Nome</strong></label>                                        
                                                  </div>
                                                  <div class="col col-md-12" style="text-align: left;">
                                                      <input type="text" style="border: 2px solid blue; font-weight: bold" class="form-control" size="15"   maxlength="20"   name="no_cliente" id="no_cliente"/> 
                                                  </div>
                                                  <div class="col col-md-6" style="text-align: left;">
                                                      <button class="btn btn-success btn-sm" type="submit">Consultar</button> 
                                                      <a href="clientepage.php" class="btn btn-primary btn-sm">Voltar</a>  
                                                      <a href="../index.php" class="btn btn-dark btn-sm">Home</a> 
                                                  </div>
                                              </div>
                                          </div>  
                                    </form>
                                </div> <!-- div class="container-fluid" -->
                            </nav> <!-- nav class="navCREATE DATABASE IF NOT EXISTS valdosque_bd;

USE valdosque_bd;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 28/10/2025 às 00:17
-- Versão do servidor: 10.4.28-MariaDB
-- Versão do PHP: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `valdosque_bd`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cliente`
--

CREATE TABLE `cliente` (
  `id_cliente` int(11) NOT NULL,
  `no_cliente` varchar(200) NOT NULL,
  `no_situacao` varchar(20) NOT NULL,
  `no_endereco` varchar(200) NOT NULL,
  `no_bairro` varchar(200) NOT NULL,
  `no_cidade` varchar(200) NOT NULL,
  `no_uf` varchar(2) NOT NULL,
  `no_email` varchar(200) NOT NULL,
  `nu_dddtel` varchar(2) NOT NULL,
  `nu_telefone` varchar(9) NOT NULL,
  `dt_cadastro` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cliente`
--

INSERT INTO `cliente` (`id_cliente`, `no_cliente`, `no_situacao`, `no_endereco`, `no_bairro`, `no_cidade`, `no_uf`, `no_email`, `nu_dddtel`, `nu_telefone`, `dt_cadastro`) VALUES
(6, 'Jose', 'Inativo', 'rua do José', 'Bairro do Jose', 'Cidade do Jose', 'no', 'Jose@Jose.com', '76', '443322211', '2025-10-13'),
(7, 'Maria Jose', 'Ativo', 'Endereco Maria Jose', 'Bairro Maria Jose', 'Cidade Maria Jose', 'no', 'MariaJose@MariaJose.com', '98', '656645455', '2025-10-13'),
(8, 'Maria Jose', 'Ativo', 'Endereco Maria Jose', 'Bairro Maria Jose', 'Cidade Maria Jose', 'no', 'MariaJose@MariaJose.com', '98', '656645455', '2025-10-13'),
(9, 'Maria Joseeeeee', 'Ativo', 'Endereco Maria Jose', 'Bairro Maria Jose', 'Cidade Maria Jose', 'no', 'MariaJose@MariaJose.com', '98', '656645455', '2025-10-13'),
(10, 'adasdasd', 'Ativo', 'adasd', 'adasdas', 'adasdasd', 'no', 'adasd@dadas.com', '21', '131231213', '2025-10-21'),
(11, 'aaaaaaaa', 'Inativo', 'asdadasd', 'asdasda', 'asdadas', 'no', 'adada@adasdasdasda.com', '13', '123123123', '2025-10-21'),
(12, 'tttttttttttttttttt', 'Ativo', 'adadasd', 'ttttt', 'ttttt', 'no', 'adasd@dadas.com', '21', '213123123', '2025-10-21'),
(13, 'dddddddd', 'Ativo', 'adadasd', 'ttttt', 'ttttt', 'no', 'adasd@dadas.com', '21', '213123123', '2025-10-21'),
(14, 'aaaaaaaaaaaaaaaaaffffffffffffffffff', 'Ativo', 'asdadad', 'asdasdas', 'aadasdads', 'DF', 'adasd@dasdadasd.com', '12', '13123123', '2025-10-28');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id_cliente`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `cliente`
--
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;bar b -->
                      </div>  <!-- lass="card-body title text-left" -->  
                      
                       <!-- Dados da consulta" -->  
                      <!-- <div class="card-body title text-left" style="background-color:rgb(123, 126, 124);">   -->
                                <div class="container-fluid">
                                    <table class="table table-bordered"> <!-- tabela onde ficara o resultado da consulta -->
                                         <thead class="table-dark">
                                            <tr> 
                                              <th scope="col"  class="text-center" style="height: 10px; font-size: 14px; width:  10px; height: 2px;" ><strong> Código</th>                                               
                                               <th scope="col" class="text-left" style="height: 10px; font-size: 14px;  width: 780px; height: 2px;"> Nome </th>
                                               <th scope="col" class="text-center" style="height: 10px; font-size: 14px;  width: 100px; height: 2px;"> Situção </th>  
                                               <th scope="col" class="text-left" style="height: 10px; font-size: 14px;  width: 180; height: 2px;"> Telefone </th>  
                                               <th scope="col" class="text-left" style="height: 10px; font-size: 14px;  width: 150; height: 2px;"> Dt.Cadastro </th>                                                                                                
                                               <th scope="col" class="text-center" style="text-align: right; font-size: 14px;  width: 20px; height: 16px;"> Operação  </th>  

                                            </tr>
                                        </thead>
                                        <tbody><!-- Coluna de dados da consulta -->
                                            <?php
                                                if($sql === FALSE) {
                                                        // Consulta falhou, parar aqui 
                                                        die(mysqli_error($conn));
                                                    }
                                                    else{            
                                                        while ($linha = mysqli_fetch_assoc($dados) ) { 
                                                            $id_cliente = $linha['id_cliente'];        
                                                            $no_cliente = $linha['no_cliente'];
                                                            $no_situacao = $linha['no_situacao'];                                                            
                                                            $nu_telefone = '('.$linha['nu_dddtel'].') '.$linha['nu_telefone'];
                                                            $dt_cadastro = substr($linha['dt_cadastro'], 8, 2).'/'.substr($linha['dt_cadastro'], 5, 2).'/'.substr($linha['dt_cadastro'], 0, 4);                            
                                                           //$dt_cadastro = $linha['dt_cadastro']; 
                                                            echo"<tr>
                                                                <th scope='row' class='text-center' style='height: 10px; font-size: 14px; border: 1px solid black;' >$id_cliente</th>
                                                                    <td class='text-left' style='height: 10px; font-size: 14px; border: 1px solid black;'>$no_cliente</td> 
                                                                    <td class='text-center'style='height: 10px; font-size: 14px; border: 1px solid black;'>$no_situacao</td> 
                                                                    <td class='text-left'style='height: 25px; font-size: 14px; border: 1px solid black;'>$nu_telefone</td>  
                                                                    <td class='text-center'style='height: 10px; font-size: 14px; border: 1px solid black;'>$dt_cadastro</td>                                                                      
                                                                    <td style='height: 10px; font-size: 14px; border: 1px solid red;'>  <a href='clienteexcluir.php?id_cliente= $id_cliente' class='btn btn-danger  btn-sm' onclick='return checkDelete()'>Delete</a> </td>  
                                                                <th>
                                                            </tr>" ;


                                                        };                                                  
                                                    };
                                            ?>   
                                                                          
                                        </tbody>
                                    </table>                                    
                                                        
                                </div> <!-- div class="container-fluid" -->

                       <!--</div>   lass="card-body title text-left" -->   
                            
                    </div> <!-- div class="card w-50 tex -->
                    
                </div>

            </div>
            
        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
    
  </body>

</html>     
