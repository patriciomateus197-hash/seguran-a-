<?php
include("conexao.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$mensagem = "";
$tipo = "";

if(isset($_POST['identificacao']) && isset($_POST['senha'])){

    $id = $_POST['identificacao'];
    $senha = $_POST['senha'];

    $sql = "UPDATE cadastro SET senha=?, codigo_recuperacao=NULL WHERE identificacao=?";
    $stmt = mysqli_prepare($con, $sql);

    if($stmt){
        mysqli_stmt_bind_param($stmt, "ss", $senha, $id);
        $ok = mysqli_stmt_execute($stmt);

        if($ok){
            $mensagem = "Senha alterada com sucesso!";
            $tipo = "sucesso";
        } else {
            $mensagem = "Erro ao atualizar senha.";
            $tipo = "erro";
        }

    } else {
        $mensagem = "Erro na base de dados.";
        $tipo = "erro";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Atualizar Senha</title>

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

.box{
    width:380px;
    padding:30px;
    border-radius:15px;
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(15px);
    box-shadow:0 10px 40px rgba(0,0,0,0.4);
    text-align:center;
    color:#fff;
}

h2{
    color:#38bdf8;
    margin-bottom:15px;
}

.msg{
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
    font-weight:bold;
}

.sucesso{
    background:#22c55e;
    color:#000;
}

.erro{
    background:#ef4444;
}

input{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:8px;
    outline:none;
    background: rgba(255,255,255,0.12);
    color:#fff;
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:#38bdf8;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="box">

<h2>Nova Senha</h2>


<form method="POST">

    <input type="text" name="identificacao" placeholder="ID do agente" required>

    <input type="password" name="senha" placeholder="Nova senha" required>

    <button type="submit">Salvar senha</button>

</form>

<?php if($mensagem != ""){ ?>
    <div class="msg <?php echo $tipo; ?>">
        <?php echo $mensagem; ?>
    </div>
<?php } ?>

</div>

</body>
</html>