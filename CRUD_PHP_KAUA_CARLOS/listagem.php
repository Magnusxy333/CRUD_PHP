<html>

  <head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style/listagem2.css">
    <title>Listagem de Funcionários</title>
  </head>

  <body>
    <center>
      <form name="form1" method="POST" action="listagem.php">
        <label>DIGITE O NOME DO FUNCIONÁRIO:</label>
        <input type="text" name="busca_nome">
        <input class="search-button" type="submit" value="FILTRAR">
      </form>
    </center>
    
    <table border="1" align="center">
            <tr>
              <th colspan="8" bgcolor="Pink">LISTAGEM DE FUNCIONÁRIOS CADASTRADOS</th>
            </tr>
            <tr>
              <th bgcolor="LightYellow">Nº REGISTRO</th>
              <th bgcolor="LightYellow">NOME</th>
              <th bgcolor="LightYellow">DATA DE ADMISSÃO</th>
              <th bgcolor="LightYellow">CARGO</th>
              <th bgcolor="LightYellow">SALÁRIO BRUTO</th>
              <th bgcolor="LightYellow">INSS</th>
              <th bgcolor="LightYellow">SALÁRIO LÍQUIDO</th>
              <th bgcolor="LightYellow">APAGAR</th>
            </tr>
            <?php 
        // 1. CORREÇÃO DE FUSO HORÁRIO: Define o fuso horário para eliminar os Warnings de data/hora
      date_default_timezone_set('America/Sao_Paulo'); 
          
      include 'server.php';
          
      // 2. LÓGICA DE BUSCA: Garante que a busca seja segura e bem definida.
      // **mysql_real_escape_string** é essencial para prevenir injeção SQL.
      $termo_busca = isset($_POST['busca_nome']) ? mysql_real_escape_string($_POST['busca_nome']) : '';
          
      // Define a consulta SQL base
      $sql_query = "SELECT * FROM tb_funcionarios";
          
      // Se houver um termo de busca preenchido, adiciona a cláusula WHERE
      if (!empty($termo_busca)) {
          $sql_query .= " WHERE Nome_Funcionario LIKE '{$termo_busca}%'";
      }
          
      // Finaliza a consulta e a executa
      $sql_query .= " ORDER BY N_Registro ASC";
      $sql = mysql_query($sql_query);
      ?>
            <?php
        if ($sql) {
          while($linha = mysql_fetch_assoc($sql)){
      ?>
            <tr>
              <td bgcolor="white"><center><?php echo $linha['N_Registro']; ?></center></td>
              <td bgcolor="white"><center><?php echo $linha['Nome_Funcionario']; ?></center></td>
              <td bgcolor="white"><center><?php echo date('d/m/Y', strtotime($linha['data_admissao'])); ?></center></td>
              <td bgcolor="white"><center><?php echo $linha['cargo']; ?></center></td>
              <td bgcolor="white"><center>R$ <?php echo number_format($linha['salario_bruto'], 2, ',', '.'); ?></center></td>
              <td bgcolor="white"><center>R$ <?php echo number_format($linha['inss'], 2, ',', '.'); ?></center></td>
              <td bgcolor="white"><center>R$ <?php echo number_format($linha['salario_liquido'], 2, ',', '.'); ?></center></td>
              <td bgcolor="white">
                <form method="POST" action="excluir.php" style="display:inline;">
                  <center>
                    <input type="hidden" name="N_Registro" value="<?php echo $linha['N_Registro']; ?>">
                    <input class="delete-button" type="submit" value="X" onclick="return confirm('Tem certeza que deseja apagar este funcionário?');">
                  </center>        
                </form>
              </td>
            </tr>
      <?php
          }
        } else {
          echo "<tr><td colspan='9'>Nenhum resultado encontrado ou erro na consulta.</td></tr>";
        }
      ?>
    </table>
    <br>
    <center>
      <a href="home_funcionarios.php">RETORNAR AO CADASTRO</a>
    </center>
  </body>
</html>