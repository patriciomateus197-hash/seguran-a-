<?php

$ligacao = new mysqli("localhost", "root","", "sistema_rodo");

if ($ligacao->connect_error) {
    die("Erro de conexão: " . $ligacao->connect_error);
}

$id = intval($_GET['id']);

$sql1 = "DELETE FROM cadastro WHERE id=$id";
$sql2 = "DELETE FROM registro WHERE id=$id";
$sql3 = "DELETE FROM infracao WHERE id=$id";
$sql4 = "DELETE FROM recuperar WHERE id=$id";
$sql5 = "DELETE FROM alerta WHERE id=$id";
$sql6 = "DELETE FROM administrador WHERE id=$id";

$ligacao->query($sql1);
$ligacao->query($sql2);
$ligacao->query($sql3);
$ligacao->query($sql4);
$ligacao->query($sql5);
$ligacao->query($sql6);



   header("Location: administrador.php"); // volta para lista


?>