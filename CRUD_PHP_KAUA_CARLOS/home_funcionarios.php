<html>
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="style/home_funcionarios2.css"> 
  <title>Cadastro de Funcionários</title>
</head>
<body>

  <div class="main">

    <center>
      <hr>
      <h1 style="font-size: 24px; font-family: Arial, sans-serif;">CADASTRO DE FUNCIONÁRIOS</h1>
      <hr>
    
     </center>
     <br>

    <form name="form1" method="post" action="gravar.php"> 
      <fieldset> 
        <legend style="font-size: 10px; font-family: Arial, sans-serif;"><h1>DADOS DO FUNCIONÁRIO</h1></legend>     
        
        <div class="form-group-inline">
          <h1 style="font-size: 18px; font-family: Arial, sans-serif;">Nº REGISTRO</h1>
          <input class="inpute" type="text" name="int_registro" size="15"> 
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr;">

          <div class="form-group-inline">
            <h1 style="font-size: 18px; font-family: Arial, sans-serif;">NOME DO FUNCIONÁRIO</h1>
            <input class="inpute" type="text" name="txt_nome" size="15" style="width: 600px;">
          </div>

          <div class="form-group-inline">
            <h1 style="font-size: 18px; font-family: Arial, sans-serif;">DATA DE ADMISSÃO</h1>
            <input class="inpute" type="date" name="data_admissao" size="15"> 
         </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr;">

        <div class="form-group-inline">
          <h1 style="font-size: 18px; font-family: Arial, sans-serif;">CARGO</h1>
          <select name="sel_cargo">
            <option value="" disabled selected>Adicionar 06 (seis) Cargos</option>
            <option value="Desenvolvedor">Desenvolvedor</option>
            <option value="Designer">Designer</option>
            <option value="Analista de Sistemas">Analista de Sistemas</option>
            <option value="Gerente de Projetos">Gerente de Projetos</option>
            <option value="Assistente Administrativo">Assistente Administrativo</option>
            <option value="Engenheiro de Software">Engenheiro de Software</option>
          </select>
        </div>

        <div class="form-group-inline">
            <h1 style="font-size: 18px; font-family: Arial, sans-serif;">QUANTIDADE DE SALÁRIOS</h1>
            <input type="text" name="qtde_salarios" size="15"> 
        </div>
        </div>

        
      </fieldset>
      <br>

      <center style="gap: 10px ;">
        <input class="cadastro_button" type="submit" name="bt_incluir" value="CADASTRAR">
        <a style="margin-left: 30px;" href="listagem.php">VIZUALIZAR DEMONSTRATIVOS DE PAGAMENTOS</a>
      </center>
      
    </form>
  </div>
</body>
</html>

