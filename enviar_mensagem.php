<?php
include("conexao.php");
session_start();

// usuário logado (admin)
$remetente = $_SESSION['usuario'];
$destinatario = $_POST['destinatario'];
$mensagem = $_POST['mensagem'];

// Inserir no banco
$sql = "INSERT INTO mensagens (remetente, destinatario, mensagem) 
        VALUES ('$remetente', '$destinatario', '$mensagem')";

if(mysqli_query($con, $sql)){
    echo "Mensagem enviada com sucesso!";
} else {
    echo "Erro ao enviar mensagem";
}
?>