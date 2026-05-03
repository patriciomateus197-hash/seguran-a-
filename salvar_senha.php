<?php
include("conexao.php");

$id = $_POST['identificacao'];
$senha =$_POST['senha'];

$sql = "UPDATE cadastro SET senha=?, codigo_recuperacao=NULL WHERE identificacao=?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "ss", $senha, $id);
mysqli_stmt_execute($stmt);

echo "Senha alterada com sucesso!";
?>