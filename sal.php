<?php
include("conexao.php");
$usuario=$_POST['usuario'];
$senha=$_POST['senha'];
var_dump($_POST);
$sql="INSERT INTO administrador(usuario,senha) values ('$usuario','$senha')";

 
  $result=mysqli_query($con,$sql);

  if(!$result){
    die("erro na inserção:   ". mysqli_error($con));
  }

     header("location:administrador.php ");

?>