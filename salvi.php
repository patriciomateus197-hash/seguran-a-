<?php
include("conexao.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_POST['identificacao'])){
    die("Identificação não enviada");
}

$identificacao = $_POST['identificacao'];

/* SQL SEGURA */
$sql = "INSERT INTO recuperar (identificacao) VALUES (?)";

$stmt = mysqli_prepare($con, $sql);

if(!$stmt){
    die("Erro na query: " . mysqli_error($con));
}

mysqli_stmt_bind_param($stmt, "s", $identificacao);

$result = mysqli_stmt_execute($stmt);

if(!$result){
    die("Erro na inserção: " . mysqli_error($con));
}

/* redirecionar */
header("Location: recuperar.php");
exit;
?>