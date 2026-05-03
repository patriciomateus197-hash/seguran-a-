<?php
session_start();
include("conexao.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $usuario_logado = $_SESSION['usuario'];

    // Apaga apenas se o usuário for o destinatário
    $sql = "DELETE FROM mensagens WHERE id=? AND destinatario=?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "is", $id, $usuario_logado);
    mysqli_stmt_execute($stmt);

    header("Location: receber mensagem.php"); // volta para a página de mensagens
    exit();
}
?>