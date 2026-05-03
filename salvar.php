<?php
include("conexao.php");
$nome=$_POST['nome'];
$identificacao=$_POST['identificacao'];
$posto=$_POST['posto'];
$sexo=$_POST['sexo'];
$usuario=$_POST['usuario'];
$senha=$_POST['senha'];

$sql= "INSERT INTO cadastro(nome,identificacao,posto,sexo,usuario,senha) values ('$nome','$identificacao','$posto','$sexo','$usuario','$senha')";

 
  $result=mysqli_query($conexao,$sql);

     header("location:cadastro.php");


?>

