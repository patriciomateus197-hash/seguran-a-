<?php
$servidor="localhost";
$user="root";
$password="";
$banco="sistema_rodo";
$con=mysqli_connect($servidor,$user,$password,$banco);

       if(!$con){

                   die("erro de conexao:".mysqli_connect_error());
       }


       
?>