<?php
include("conexao.php");
session_start();

if($_SESSION['tipo'] != "admin"){
    header("Location: login do administrador.php");
    exit();
}

$id = $_GET['id'];

$sql = "UPDATE cadastro SET bloqueado=0 WHERE id=?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: administrador.php");
exit();
?>