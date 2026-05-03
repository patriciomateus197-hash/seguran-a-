<?php
include("conexao.php");

$id = $_POST['identificacao'];
$codigo = $_POST['codigo'];

$sql = "SELECT * FROM cadastro WHERE identificacao=? AND codigo_recuperacao=?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "ss", $id, $codigo);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Verificação de Código</title>

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial;
    background: linear-gradient(135deg,#0f172a,#1e293b);
}

.box{
    width:420px;
    padding:35px;
    border-radius:15px;
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(15px);
    box-shadow:0 10px 40px rgba(0,0,0,0.4);
    text-align:center;
    color:#fff;
    border:1px solid rgba(255,255,255,0.1);
    animation: fade 0.5s ease;
}

h2{
    color:#38bdf8;
    margin-bottom:15px;
}

.success{
    color:#22c55e;
    font-weight:bold;
    font-size:18px;
    margin:20px 0;
}

.error{
    color:#ef4444;
    font-weight:bold;
    margin:20px 0;
}

.btn{
    display:inline-block;
    margin-top:15px;
    padding:10px 15px;
    background:#38bdf8;
    color:#000;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.btn:hover{
    transform:scale(1.05);
}

@keyframes fade{
    from{opacity:0; transform:scale(0.8);}
    to{opacity:1; transform:scale(1);}
}
</style>
</head>

<body>

<div class="box">

<?php

if(mysqli_fetch_assoc($result)){

    echo "<h2>Verificação concluída</h2>";
    echo "<p class='success'>✔ Código correto!</p>";
    echo "<p>Pode agora definir uma nova senha.</p>";

    echo "<a class='btn' href='nova_senha.php?id=$id'>Continuar</a>";

} else {

    echo "<h2>Erro</h2>";
    echo "<p class='error'>Código inválido!</p>";

    echo "<a class='btn' href='confirma_codigo.php'>Tentar novamente</a>";
}

?>

</div>

</body>
</html>