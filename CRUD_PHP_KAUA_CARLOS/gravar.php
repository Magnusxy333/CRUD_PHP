<?php

$salario_minimo = 1412.00;
$limite_imposto = 1550.00;
$aliquota_inss = 0.11; 

include("server.php");

// Corrija os nomes dos campos conforme o HTML
$registro = $_POST['int_registro'];
$nome = $_POST['txt_nome'];
$data_admissao = $_POST['data_admissao'];
$cargo_id = isset($_POST['sel_cargo']) ? $_POST['sel_cargo'] : '';
$qtde_salarios = $_POST['qtde_salarios'];

$salario_bruto = $qtde_salarios * $salario_minimo;

$inss = 0.00;
if ($salario_bruto > $limite_imposto) {
    $inss = $salario_bruto * $aliquota_inss;
}

$salario_liquido = $salario_bruto - $inss;

// Validação dos campos
if (empty($registro) || empty($nome) || empty($data_admissao) || empty($cargo_id) || empty($qtde_salarios)) {
  echo "<center>";
  echo "<hr>";
  echo "Todos os campos devem ser preenchidos!!!";
  echo "<hr>";
  echo "<br>";
} else {
  // Executa o INSERT
  $sql = "INSERT INTO tb_funcionarios (N_Registro, Nome_Funcionario, data_admissao, cargo, qtde_salarios, salario_bruto, inss, salario_liquido) 
    VALUES ('$registro', '$nome', '$data_admissao', '$cargo_id', '$qtde_salarios', '$salario_bruto', '$inss', '$salario_liquido')";
  $result = mysql_query($sql);

  if ($result) {
    echo "<center>";
    echo "<hr>";
    echo "<h2>Funcionario cadastrado com sucesso!</h2>";
    echo "<p>Salario Bruto: <strong>R$ " . number_format($salario_bruto, 2, ',', '.') . "</strong></p>";
    echo "<p>Desconto INSS: <strong>R$ " . number_format($inss, 2, ',', '.') . "</strong></p>";
    echo "<p>Salario Liquido: <strong>R$ " . number_format($salario_liquido, 2, ',', '.') . "</strong></p>";
    echo "<a href='home_funcionarios.php'>VOLTAR</a><br>";
    echo "<hr>";
    echo "</center>";
  } else {
    echo "<center>";
    echo "<hr>";
    echo "Erro ao cadastrar funcionario: " . mysql_error();
    echo "<hr>";
    echo "</center>";
  }
}

mysql_close();
?>


