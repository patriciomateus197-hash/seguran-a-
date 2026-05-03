<?php
// Se o botão cancelar foi clicado
if(isset($_POST['cancelar'])){
    header("Location: infrações.php"); // ou qualquer página que queira redirecionar
    exit(); // interrompe o resto do código
}

include("conexao.php");
$nome=$_POST['nome'];
$posto=$_POST['placa'];
$postor=$_POST['infracao'];
$post=$_POST['descricao'];
$agente=$_POST['agente'];
$sql="INSERT INTO infracao(nome,placa,infracao,descricao,agente) values ('$nome','$posto','$postor','$post','$agente')";

 
  $result=mysqli_query($con,$sql);

  if(!$result){
    die("erro na inserção:   ". mysqli_error($conexao));
  }

     header("location:infrações.php");

?>