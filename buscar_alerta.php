<?php
header('Content-Type: application/json');
$con = new mysqli("localhost","root","","sistema_rodo");
if($con->connect_error){ echo json_encode([]); exit; }

$res = $con->query("SELECT id, mensagem, DATE_FORMAT(criado_em,'%d/%m/%Y %H:%i') as criado_em FROM alerta ORDER BY criado_em DESC");

$alertas = [];
if($res) while($row=$res->fetch_assoc()) $alertas[]=$row;

echo json_encode($alertas);
?>