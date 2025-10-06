<?php
include 'server.php'; // ou 'conexao.php', conforme o nome do seu arquivo de conexão

if (isset($_POST['N_Registro'])) {
    $registro = $_POST['N_Registro'];
    $sql = mysql_query("DELETE FROM tb_funcionarios WHERE N_Registro = '$registro'");
    if ($sql) {
        echo "Funcionário excluído com sucesso.";
    } else {
        echo "Erro ao excluir funcionário.";
    }
}
header("Location: listagem.php");
exit();
?>