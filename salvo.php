<?php
// Se o botão cancelar foi clicado
if(isset($_POST['cancelar'])){
    header("Location: rela.php"); // ou qualquer página que queira redirecionar
    exit(); // interrompe o resto do código
}

include("conexao.php");
$nome=$_POST['nome'];
$posto=$_POST['posto'];
$descricao=$_POST['descricao'];
var_dump($_POST);
$sql="INSERT INTO registro(nome,posto,descricao) values ('$nome','$posto','$descricao')";

 
  $result=mysqli_query($con,$sql);

  if(!$result){
    die("erro na inserção:   ". mysqli_error($con));
  }

     header("location:rela.php");

?>