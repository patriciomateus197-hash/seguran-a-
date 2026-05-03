<?php
include("conexao.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$identificacao = $_POST['identificacao'];
$codigo = rand(100000, 999999);

/* VERIFICAR AGENTE */
$sql = "SELECT * FROM cadastro WHERE identificacao=?";
$stmt = mysqli_prepare($con, $sql);

if(!$stmt){
    die("Erro no SELECT: " . mysqli_error($con));
}

mysqli_stmt_bind_param($stmt, "s", $identificacao);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Recuperação de Senha</title>

<style>
body{
  margin:0;
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  font-family:'Poppins', Arial, sans-serif;
  background: url(imagens/night.jpg) no-repeat center center/cover;
}


.card{
    background:#111827;
    padding:30px;
    border-radius:12px;
    width:400px;
    box-shadow:0 0 20px rgba(0,0,0,0.5);
    text-align:center;
    color:white;
}

h2{
    margin-bottom:20px;
    color:#38bdf8;
}

.code{
    font-size:28px;
    font-weight:bold;
    color:#22c55e;
    margin:20px 0;
    letter-spacing:3px;
}

.error{
    color:#ef4444;
    font-weight:bold;
}

.btn{
    margin-top:20px;
    padding:10px 15px;
    border:none;
    background:#38bdf8;
    color:white;
    border-radius:6px;
    cursor:pointer;
    text-decoration:none;
    display:inline-block;
}
</style>
</head>

<body>

<div class="card">

<?php
if($row = mysqli_fetch_assoc($result)){

    /* ATUALIZAR CÓDIGO */
    $sql2 = "UPDATE cadastro SET codigo_recuperacao=? WHERE identificacao=?";
    $stmt2 = mysqli_prepare($con, $sql2);

    if(!$stmt2){
        die("Erro no UPDATE: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param($stmt2, "ss", $codigo, $identificacao);
    mysqli_stmt_execute($stmt2);

    echo "<h2>Recuperação de Senha</h2>";
    echo "<p>Use este código para continuar:</p>";
    echo "<div class='code'>$codigo</div>";
    echo "<p>Guarde este código com segurança</p>";

    echo "<a class='btn' href='confirma_codigo.php'>ir</a>";

} else {
    echo "<h2>Erro</h2>";
    echo "<p class='error'>ID de agente não encontrado!</p>";
    echo "<a class='btn' href='recuperar.php'>Tentar novamente</a>";
}
?>

</div>

</body>
</html>